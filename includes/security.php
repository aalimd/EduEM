<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Security Utilities
 * Additional security functions for the application
 */

require_once __DIR__ . '/../config/env.php';
// env.php already registers EduBasic autoload (Composer + src/ fallback)

/**
 * Check if running in a secure context
 */
function isSecureContext(): bool
{
    if (class_exists(\EduBasic\Security\Http::class)) {
        return \EduBasic\Security\Http::isSecureContext();
    }
    $https = (string) ($_SERVER['HTTPS'] ?? '');
    $port = isset($_SERVER['SERVER_PORT']) ? (int) $_SERVER['SERVER_PORT'] : 0;
    $fwd = strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''));
    return ($https !== '' && $https !== 'off') || $port === 443 || $fwd === 'https';
}

/**
 * Check whether a string is a valid IP address.
 */
function isValidIpAddress($ip): bool
{
    if (class_exists(\EduBasic\Security\Http::class)) {
        return \EduBasic\Security\Http::isValidIpAddress($ip);
    }
    return filter_var((string) $ip, FILTER_VALIDATE_IP) !== false;
}

/**
 * Determine whether proxy headers should be trusted for this request.
 * By default we only trust REMOTE_ADDR unless operators explicitly opt in.
 */
function shouldTrustForwardedHeaders($remoteAddr): bool
{
    $flag = class_exists('EnvLoader') ? EnvLoader::get('TRUST_PROXY_HEADERS', 'false') : getenv('TRUST_PROXY_HEADERS');
    $enabled = in_array(strtolower(trim((string) $flag)), ['1', 'true', 'yes', 'on'], true);
    if (!$enabled || !isValidIpAddress($remoteAddr)) {
        return false;
    }

    $trustedProxyIps = class_exists('EnvLoader') ? EnvLoader::get('TRUSTED_PROXY_IPS', '') : getenv('TRUSTED_PROXY_IPS');
    $trustedProxyList = array_values(array_filter(array_map('trim', explode(',', (string) $trustedProxyIps))));

    if (!empty($trustedProxyList)) {
        return in_array($remoteAddr, $trustedProxyList, true);
    }

    // In local development we allow loopback/private proxies when explicitly enabled.
    if (class_exists('EnvLoader') && EnvLoader::isLocal()) {
        return !filter_var($remoteAddr, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
    }

    return false;
}

/**
 * Get client IP address securely
 */
function getClientIP(): string
{
    $remoteAddr = trim((string) ($_SERVER['REMOTE_ADDR'] ?? ''));
    $trustedProxyRequest = shouldTrustForwardedHeaders($remoteAddr);

    $ipHeaders = [
        'HTTP_CF_CONNECTING_IP',
        'HTTP_CLIENT_IP',
        'HTTP_X_FORWARDED_FOR',
        'HTTP_X_FORWARDED',
        'HTTP_X_CLUSTER_CLIENT_IP',
        'HTTP_X_REAL_IP',
        'REMOTE_ADDR'
    ];

    if ($trustedProxyRequest) {
        foreach ($ipHeaders as $header) {
            if ($header === 'REMOTE_ADDR' || empty($_SERVER[$header])) {
                continue;
            }

            $ip = trim((string) $_SERVER[$header]);
            if (str_contains($ip, ',')) {
                $ip = trim(explode(',', $ip)[0]);
            }

            if (isValidIpAddress($ip)) {
                return $ip;
            }
        }
    }

    return isValidIpAddress($remoteAddr) ? $remoteAddr : '127.0.0.1';
}

/**
 * Check if request is from a local/trusted source
 */
function isLocalRequest(): bool
{
    $clientIP = getClientIP();
    return in_array($clientIP, ['127.0.0.1', '::1', 'localhost'], true) ||
        str_starts_with($clientIP, '192.168.') ||
        str_starts_with($clientIP, '10.') ||
        str_starts_with($clientIP, '172.');
}

/**
 * Generate a secure random string
 */
function generateSecureString($length = 32): string
{
    if (class_exists(\EduBasic\Security\Http::class)) {
        return \EduBasic\Security\Http::generateSecureString((int) $length);
    }
    $length = max(1, (int) $length);
    return bin2hex(random_bytes((int) ceil($length / 2)));
}

/**
 * Hash a password with proper algorithm
 * Uses ARGON2ID if available, falls back to BCRYPT for compatibility
 * @return string|false
 */
function hashPassword($password): string|false
{
    $password = (string) $password;
    // Try ARGON2ID first (best security, PHP 7.2+)
    if (defined('PASSWORD_ARGON2ID')) {
        try {
            $hash = password_hash($password, PASSWORD_ARGON2ID, [
                'memory_cost' => 65536,
                'time_cost' => 4,
                'threads' => 3
            ]);
            if (is_string($hash) && $hash !== '') {
                return $hash;
            }
        } catch (Exception $e) {
            // Fall through to BCRYPT if ARGON2ID fails
            error_log("ARGON2ID password hashing failed, falling back to BCRYPT: " . $e->getMessage());
        }
    } else {
        error_log("ARGON2ID not available, using BCRYPT");
    }

    // Fallback to BCRYPT (widely supported, PHP 5.5+)
    return password_hash($password, PASSWORD_BCRYPT, [
        'cost' => 12 // Higher cost for better security
    ]);
}

/**
 * Whether a stored hash is recognized by PHP password_* (bcrypt, argon2i, argon2id, …).
 */
function isRecognizedPasswordHash(string $hash): bool
{
    $hash = trim($hash);
    if ($hash === '') {
        return false;
    }
    $info = password_get_info($hash);
    $algoName = (string) ($info['algoName'] ?? 'unknown');
    return $algoName !== '' && $algoName !== 'unknown';
}

/**
 * Dummy bcrypt hash used only to keep password_verify timing similar when the
 * account is missing or the stored hash is corrupt (never used as a real password).
 */
function dummyPasswordHashForTiming(): string
{
    return '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';
}

/**
 * Verify password hash (bcrypt, argon2id, and any algo password_verify supports).
 */
function verifyPassword($password, $hash): bool
{
    $password = (string) $password;
    $hash = (string) $hash;
    if ($hash === '' || !isRecognizedPasswordHash($hash)) {
        // Burn roughly the same work as a failed verify without accepting the password.
        password_verify($password, dummyPasswordHashForTiming());
        return false;
    }
    return password_verify($password, $hash);
}

/**
 * Whether a stored hash should be upgraded to the app's current algorithm/params.
 */
function passwordNeedsRehashApp(string $hash): bool
{
    if ($hash === '' || !isRecognizedPasswordHash($hash)) {
        return true;
    }
    if (defined('PASSWORD_ARGON2ID')) {
        return password_needs_rehash($hash, PASSWORD_ARGON2ID, [
            'memory_cost' => 65536,
            'time_cost' => 4,
            'threads' => 3,
        ]);
    }
    return password_needs_rehash($hash, PASSWORD_BCRYPT, ['cost' => 12]);
}

/**
 * Persist a rehashed password after successful verify (algo upgrades).
 */
function upgradePasswordHashIfNeeded(PDO $db, int $userId, string $plainPassword, string $currentHash): void
{
    if ($userId <= 0 || $plainPassword === '' || !passwordNeedsRehashApp($currentHash)) {
        return;
    }
    $newHash = hashPassword($plainPassword);
    if (!is_string($newHash) || $newHash === '') {
        return;
    }
    try {
        $stmt = $db->prepare('UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?');
        $stmt->execute([$newHash, $userId]);
    } catch (Throwable $e) {
        error_log('Password rehash upgrade failed for user ' . $userId);
    }
}

/**
 * Sanitize filename for secure file operations
 */
function sanitizeFilename($filename): string
{
    if (class_exists(\EduBasic\Security\Http::class)) {
        return \EduBasic\Security\Http::sanitizeFilename($filename);
    }
    $filename = basename((string) $filename);
    $filename = preg_replace('/[^a-zA-Z0-9\.\-_]/', '', $filename) ?? '';
    $filename = preg_replace('/\.+/', '.', $filename) ?? '';
    return trim($filename, '.');
}

/**
 * Check if file upload is safe for course materials / general document uploads.
 * Enforces size, extension allowlist, MIME match, and rejects multi-extension tricks.
 *
 * @param array $file $_FILES[...] entry
 */
function isSafeFileUpload($file): bool
{
    if (!is_array($file)) {
        return false;
    }
    if (class_exists(\EduBasic\Security\Uploads::class)) {
        return \EduBasic\Security\Uploads::isSafe($file);
    }
    return false;
}

/**
 * Sanitize a Content-Type value before sending it as a response header.
 */
function sanitizeContentTypeHeader($contentType, $fallback = 'application/octet-stream'): string
{
    if (class_exists(\EduBasic\Security\Http::class)) {
        return \EduBasic\Security\Http::sanitizeContentTypeHeader($contentType, (string) $fallback);
    }
    $contentType = trim((string) $contentType);
    if ($contentType === '' || !preg_match('/^[a-zA-Z0-9][a-zA-Z0-9!#$&\-\^_+.]*\/[a-zA-Z0-9][a-zA-Z0-9!#$&\-\^_+.]*$/', $contentType)) {
        return (string) $fallback;
    }
    return $contentType;
}

/**
 * Safely update allowlisted keys in the project .env file.
 * Prevents key injection, newline injection, and path traversal.
 *
 * @param array $updates Map of KEY => value (value without surrounding quotes unless needed)
 * @param string|null $envPath Absolute path; defaults to project .env
 * @return bool
 */
function updateEnvFileValues(array $updates, $envPath = null)
{
    $projectRoot = realpath(dirname(__DIR__));
    if ($projectRoot === false) {
        return false;
    }

    $envPath = $envPath ?: ($projectRoot . DIRECTORY_SEPARATOR . '.env');
    $envReal = realpath($envPath);
    // File must exist and remain under project root (do not create/replace arbitrary paths).
    if ($envReal === false || !is_file($envReal) || !is_writable($envReal)) {
        return false;
    }
    $projectNorm = rtrim(str_replace('\\', '/', $projectRoot), '/');
    $envNorm = str_replace('\\', '/', $envReal);
    if ($envNorm !== $projectNorm . '/.env' && strpos($envNorm, $projectNorm . '/') !== 0) {
        return false;
    }
    if (basename($envReal) !== '.env') {
        return false;
    }

    $allowedKeys = [
        'APP_NAME',
        'APP_URL',
        'APP_ENV',
        'APP_DEBUG',
        'SUBSCRIPTION_SYSTEM_ENABLED',
        'SUBSCRIPTION_REQUIRED_FOR_REGISTRATION',
        'SUBSCRIPTION_ACTIVATION_REQUIRED',
        'DEFAULT_SUBSCRIPTION_PLAN',
        'MAIL_HOST',
        'MAIL_PORT',
        'MAIL_USERNAME',
        'MAIL_PASSWORD',
        'MAIL_ENCRYPTION',
        'MAIL_FROM_ADDRESS',
        'MAIL_FROM_NAME',
        'MAIL_MAILER',
        'MAIL_DEBUG',
        'MAIL_BACKUP_MAILER',
        'MAIL_BACKUP_HOST',
        'MAIL_BACKUP_PORT',
        'MAIL_BACKUP_USERNAME',
        'MAIL_BACKUP_PASSWORD',
        'MAIL_BACKUP_ENCRYPTION',
        'SNDR_API_KEY',
        'SNDR_API_BASE',
        'ZEPTOMAIL_API_KEY',
    ];
    $allowedLookup = array_fill_keys($allowedKeys, true);

    $content = file_get_contents($envReal);
    if ($content === false) {
        return false;
    }

    foreach ($updates as $key => $val) {
        $key = (string) $key;
        if (!isset($allowedLookup[$key]) || !preg_match('/^[A-Z][A-Z0-9_]*$/', $key)) {
            error_log('updateEnvFileValues: blocked non-allowlisted key ' . $key);
            continue;
        }

        if ($key === 'MAIL_PASSWORD' && (string) $val === '********') {
            continue;
        }

        // Normalize value: strip CR/LF/NUL and dangerous control chars.
        $safeVal = str_replace(["\r", "\n", "\0"], '', (string) $val);
        $safeVal = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $safeVal) ?? $safeVal;

        // Per-key light validation
        if ($key === 'MAIL_PORT' && $safeVal !== '' && !preg_match('/^\d{1,5}$/', $safeVal)) {
            continue;
        }
        if ($key === 'MAIL_ENCRYPTION') {
            $enc = strtolower(trim($safeVal, " \t\"'"));
            if (!in_array($enc, ['tls', 'ssl', 'none', 'starttls', ''], true)) {
                continue;
            }
            $safeVal = $enc;
        }
        if (in_array($key, ['MAIL_FROM_ADDRESS', 'admin_email'], true) || $key === 'MAIL_FROM_ADDRESS') {
            $email = trim($safeVal, " \t\"'");
            if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                continue;
            }
        }
        if (in_array($key, ['SUBSCRIPTION_SYSTEM_ENABLED', 'SUBSCRIPTION_REQUIRED_FOR_REGISTRATION', 'SUBSCRIPTION_ACTIVATION_REQUIRED', 'APP_DEBUG', 'MAIL_DEBUG'], true)) {
            $boolish = strtolower(trim($safeVal, " \t\"'"));
            if (!in_array($boolish, ['true', 'false', '1', '0', 'yes', 'no', 'on', 'off'], true)) {
                continue;
            }
        }
        if ($key === 'MAIL_HOST') {
            $host = trim($safeVal, " \t\"'");
            if ($host !== '' && !preg_match('/^[A-Za-z0-9._:-]+$/', $host)) {
                continue;
            }
            $safeVal = $host;
        }

        // Quote values that contain spaces or special shell-ish characters.
        if ($safeVal !== '' && !preg_match('/^".*"$/', $safeVal) && preg_match('/[\s#\'\\\\]/', $safeVal)) {
            $safeVal = '"' . str_replace(['\\', '"'], ['\\\\', '\\"'], $safeVal) . '"';
        }

        $pattern = '/^' . preg_quote($key, '/') . '=.*$/m';
        if (preg_match($pattern, $content)) {
            $content = preg_replace($pattern, $key . '=' . $safeVal, $content, 1);
        } else {
            $content = rtrim($content) . "\n" . $key . '=' . $safeVal . "\n";
        }
    }

    $tmp = $envReal . '.tmp.' . bin2hex(random_bytes(4));
    if (file_put_contents($tmp, $content, LOCK_EX) === false) {
        return false;
    }
    @chmod($tmp, 0600);
    if (!@rename($tmp, $envReal)) {
        @unlink($tmp);
        return false;
    }
    @chmod($envReal, 0600);
    return true;
}

/**
 * Rate limiting check
 */
// Determine a writable cache directory for rate limiting
function getRateLimitCacheDir(): ?string
{
    if (class_exists(\EduBasic\Security\RateLimit::class)) {
        return \EduBasic\Security\RateLimit::cacheDir();
    }
    return null;
}

function checkRateLimit($key, $maxRequests = 10, $timeWindow = 60): bool
{
    if (class_exists(\EduBasic\Security\RateLimit::class)) {
        return \EduBasic\Security\RateLimit::check((string) $key, (int) $maxRequests, (int) $timeWindow);
    }
    // Fail open if rate-limit backend unavailable (do not 500 the request).
    return true;
}

/**
 * Reset rate limit for a specific key
 * Useful after successful login or when clearing blocked IPs
 */
function resetRateLimit($key): void
{
    if (class_exists(\EduBasic\Security\RateLimit::class)) {
        \EduBasic\Security\RateLimit::reset((string) $key);
    }
}

/**
 * Get remaining attempts for rate limit
 */
function getRateLimitRemaining($key, $maxRequests = 10, $timeWindow = 60): int
{
    if (class_exists(\EduBasic\Security\RateLimit::class)) {
        return \EduBasic\Security\RateLimit::remaining((string) $key, (int) $maxRequests, (int) $timeWindow);
    }
    return max(0, (int) $maxRequests);
}

/**
 * Cleanup old rate limit cache files
 */
function cleanupRateLimitCache(): void
{
    if (class_exists(\EduBasic\Security\RateLimit::class)) {
        \EduBasic\Security\RateLimit::cleanup();
    }
}

/**
 * Validate a course directory slug (prevents path traversal when building paths).
 */
function isSafeCourseDirectoryName($directoryName): bool
{
    if (class_exists(\EduBasic\Security\Http::class)) {
        return \EduBasic\Security\Http::isSafeCourseDirectoryName($directoryName);
    }
    $directoryName = (string) $directoryName;
    return $directoryName !== '' && strlen($directoryName) <= 120 && (bool) preg_match('/^[A-Za-z0-9_-]+$/', $directoryName);
}

/**
 * Resolve a path under the courses/ tree if directory_name is safe.
 *
 * @return string|null Absolute path or null if unsafe/missing root
 */
function resolveSafeCourseFilePath($directoryName, $relativeFile = 'index.php'): ?string
{
    if (class_exists(\EduBasic\Security\Http::class)) {
        return \EduBasic\Security\Http::resolveSafeCourseFilePath($directoryName, (string) $relativeFile);
    }
    return null;
}

/**
 * Sanitize a CSS color value for safe embedding in style attributes.
 * Allows #hex, rgb()/rgba(), and a small set of named colors.
 */
function sanitizeCssColor($color, $fallback = '#1e40af'): string
{
    if (class_exists(\EduBasic\Security\Http::class)) {
        return \EduBasic\Security\Http::sanitizeCssColor($color, (string) $fallback);
    }
    return (string) $fallback;
}

/**
 * Set a cookie with secure defaults (HttpOnly, SameSite=Lax, Secure when HTTPS).
 *
 * @param string $name
 * @param string $value
 * @param int $expires Unix timestamp
 * @param string $path
 * @param bool $httpOnly
 */
function setSecureCookie($name, $value, $expires = 0, $path = '/', $httpOnly = true): void
{
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
        || (!empty($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

    setcookie((string) $name, (string) $value, [
        'expires' => (int) $expires,
        'path' => (string) $path,
        'secure' => $isHttps,
        'httponly' => (bool) $httpOnly,
        'samesite' => 'Lax',
    ]);
}

/**
 * Build a safe Content-Disposition attachment header value.
 * Prevents header injection and cross-site download tricks via crafted filenames.
 *
 * @return string Full header value (without the "Content-Disposition: " prefix)
 */
function buildSafeContentDisposition($filename): string
{
    if (class_exists(\EduBasic\Security\Http::class)) {
        return \EduBasic\Security\Http::buildSafeContentDisposition($filename);
    }
    $safe = preg_replace('/[^\w.\-]+/', '_', basename((string) $filename)) ?: 'download';
    return 'attachment; filename="' . $safe . '"';
}

/**
 * Validate an outbound redirect URL used for external resource links.
 * Only https is allowed; blocks javascript: and other schemes.
 *
 * @return string|null Sanitized URL or null if invalid
 */
function sanitizeOutboundHttpsUrl($url): ?string
{
    if (class_exists(\EduBasic\Security\Http::class)) {
        return \EduBasic\Security\Http::sanitizeOutboundHttpsUrl($url);
    }
    $url = trim((string) $url);
    if ($url === '' || !filter_var($url, FILTER_VALIDATE_URL)) {
        return null;
    }
    $scheme = strtolower((string) (parse_url($url, PHP_URL_SCHEME) ?? ''));
    return $scheme === 'https' ? $url : null;
}

/**
 * Shared CLI-only gate for ops scripts (defense in depth beyond .htaccess).
 */
if (!function_exists('requireCliOnly')) {
    function requireCliOnly($message = "403 Forbidden: This script is CLI-only.\n"): void
    {
        if (PHP_SAPI === 'cli' || defined('CLI_ACCESS')) {
            return;
        }
        http_response_code(403);
        header('Content-Type: text/plain; charset=utf-8');
        header('X-Robots-Tag: noindex, nofollow');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('X-Content-Type-Options: nosniff');
        exit((string) $message);
    }
}

/**
 * Log security event
 */
function logSecurityEvent($event, $details = []): void
{
    $logEntry = [
        'timestamp' => date('Y-m-d H:i:s'),
        'event' => (string) $event,
        'ip' => getClientIP(),
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
        'details' => $details,
    ];

    $payload = 'SECURITY: ' . json_encode($logEntry, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $logDir = __DIR__ . '/../logs';
    $logFile = $logDir . '/security.log';

    if (is_dir($logDir) && is_writable($logDir)) {
        @error_log($payload, 3, $logFile);
        return;
    }

    error_log($payload);
}

/**
 * Validate and sanitize user input for database
 * @param mixed $input
 * @return mixed
 */
function sanitizeForDatabase($input): mixed
{
    if (class_exists(\EduBasic\Security\Http::class)) {
        return \EduBasic\Security\Http::sanitizeForDatabase($input);
    }
    if (is_array($input)) {
        $out = [];
        foreach ($input as $k => $v) {
            $out[$k] = sanitizeForDatabase($v);
        }
        return $out;
    }
    return is_string($input) ? trim($input) : $input;
}
