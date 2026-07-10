<?php
/**
 * Security Utilities
 * Additional security functions for the application
 */

require_once __DIR__ . '/../config/env.php';

/**
 * Check if running in a secure context
 */
function isSecureContext()
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
        (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443) ||
        (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
}

/**
 * Check whether a string is a valid IP address.
 */
function isValidIpAddress($ip)
{
    return filter_var($ip, FILTER_VALIDATE_IP) !== false;
}

/**
 * Determine whether proxy headers should be trusted for this request.
 * By default we only trust REMOTE_ADDR unless operators explicitly opt in.
 */
function shouldTrustForwardedHeaders($remoteAddr)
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
function getClientIP()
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
            if (strpos($ip, ',') !== false) {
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
function isLocalRequest()
{
    $clientIP = getClientIP();
    return in_array($clientIP, ['127.0.0.1', '::1', 'localhost']) ||
        str_starts_with($clientIP, '192.168.') ||
        str_starts_with($clientIP, '10.') ||
        str_starts_with($clientIP, '172.');
}

/**
 * Generate a secure random string
 */
function generateSecureString($length = 32)
{
    return bin2hex(random_bytes($length / 2));
}

/**
 * Hash a password with proper algorithm
 * Uses ARGON2ID if available, falls back to BCRYPT for compatibility
 */
function hashPassword($password)
{
    // Try ARGON2ID first (best security, PHP 7.2+)
    if (defined('PASSWORD_ARGON2ID')) {
        try {
            $hash = password_hash($password, PASSWORD_ARGON2ID, [
                'memory_cost' => 65536,
                'time_cost' => 4,
                'threads' => 3
            ]);
            if ($hash) {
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
 * Verify password hash
 */
function verifyPassword($password, $hash)
{
    return password_verify($password, $hash);
}

/**
 * Sanitize filename for secure file operations
 */
function sanitizeFilename($filename)
{
    // Remove any path components
    $filename = basename($filename);

    // Remove dangerous characters
    $filename = preg_replace('/[^a-zA-Z0-9\.\-_]/', '', $filename);

    // Remove multiple dots
    $filename = preg_replace('/\.+/', '.', $filename);

    // Ensure it doesn't start or end with dot
    $filename = trim($filename, '.');

    return $filename;
}

/**
 * Check if file upload is safe for course materials / general document uploads.
 * Enforces size, extension allowlist, MIME match, and rejects multi-extension tricks.
 *
 * @param array $file $_FILES[...] entry
 * @return bool
 */
function isSafeFileUpload($file)
{
    if (!is_array($file) || empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return false;
    }

    // Check file size (max 10MB)
    if (($file['size'] ?? 0) > 10485760 || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return false;
    }

    $originalName = (string) ($file['name'] ?? '');
    if ($originalName === '' || strpos($originalName, "\0") !== false || strlen($originalName) > 255) {
        return false;
    }

    // Reject double / chained dangerous extensions (e.g. shell.php.pdf, file.phtml.zip)
    $lowerName = strtolower($originalName);
    if (preg_match('/\.(php\d*|phtml|phar|cgi|pl|asp|aspx|jsp|htaccess|htpasswd)(\.|$)/i', $lowerName)) {
        return false;
    }

    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowedExtensions = [
        'pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx',
        'txt', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'zip',
    ];
    if ($extension === '' || !in_array($extension, $allowedExtensions, true)) {
        return false;
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    if ($finfo === false) {
        return false;
    }
    $mimeType = (string) finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    // Map of extensions to allowed MIME types (browser/OS variance included)
    $allowedMimesByExt = [
        'pdf' => ['application/pdf'],
        'doc' => ['application/msword', 'application/octet-stream'],
        'docx' => [
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/zip',
            'application/octet-stream',
        ],
        'ppt' => ['application/vnd.ms-powerpoint', 'application/octet-stream'],
        'pptx' => [
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'application/zip',
            'application/octet-stream',
        ],
        'xls' => ['application/vnd.ms-excel', 'application/octet-stream'],
        'xlsx' => [
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/zip',
            'application/octet-stream',
        ],
        'txt' => ['text/plain'],
        'jpg' => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png' => ['image/png'],
        'gif' => ['image/gif'],
        'webp' => ['image/webp'],
        'zip' => ['application/zip', 'application/x-zip-compressed', 'application/octet-stream'],
    ];

    $allowedForExt = $allowedMimesByExt[$extension] ?? [];
    if ($allowedForExt === [] || !in_array($mimeType, $allowedForExt, true)) {
        return false;
    }

    // Extra guard for text uploads: block PHP open tags
    if ($extension === 'txt') {
        $sample = (string) @file_get_contents($file['tmp_name'], false, null, 0, 4096);
        if ($sample !== '' && preg_match('/<\?(php|=)|<script/i', $sample)) {
            return false;
        }
    }

    return true;
}

/**
 * Sanitize a Content-Type value before sending it as a response header.
 */
function sanitizeContentTypeHeader($contentType, $fallback = 'application/octet-stream')
{
    $contentType = trim((string) $contentType);
    if ($contentType === '' || !preg_match('#^[a-z0-9.+/-]+$#i', $contentType)) {
        return $fallback;
    }
    return strtolower($contentType);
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
function getRateLimitCacheDir()
{
    $dirsToTry = [
        __DIR__ . '/../logs/rate_limit',
        __DIR__ . '/../tmp/rate_limit',
        '/tmp/edubasic_rate_limit',
        sys_get_temp_dir()
    ];

    foreach ($dirsToTry as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        if (is_dir($dir) && is_writable($dir)) {
            return rtrim($dir, '/');
        }
    }

    return null;
}

function checkRateLimit($key, $maxRequests = 10, $timeWindow = 60)
{
    $cacheKey = "rate_limit_{$key}";
    $now = time();

    // Cleanup old cache files (5% chance per request - increased for better cleanup)
    if (rand(1, 20) === 1) {
        cleanupRateLimitCache();
    }

    // Simple file-based rate limiting (for shared hosting)
    $cacheDir = getRateLimitCacheDir();
    if (!$cacheDir) {
        return true;
    }
    $cacheFile = $cacheDir . '/rate_limit_' . md5($cacheKey) . '.cache';

    $data = [];
    if (file_exists($cacheFile)) {
        $data = json_decode(file_get_contents($cacheFile), true) ?: [];
    }

    // Clean old entries
    $data = array_filter($data, function ($timestamp) use ($now, $timeWindow) {
        return ($now - $timestamp) < $timeWindow;
    });

    // Check if under limit
    if (count($data) >= $maxRequests) {
        return false;
    }

    // Add current request
    $data[] = $now;

    // Save to cache (suppress warning and log if needed)
    @file_put_contents($cacheFile, json_encode($data));

    return true;
}

/**
 * Reset rate limit for a specific key
 * Useful after successful login or when clearing blocked IPs
 */
function resetRateLimit($key)
{
    $cacheKey = "rate_limit_{$key}";
    $cacheDir = getRateLimitCacheDir();
    if (!$cacheDir) {
        return;
    }
    $cacheFile = $cacheDir . '/rate_limit_' . md5($cacheKey) . '.cache';

    if (file_exists($cacheFile)) {
        @unlink($cacheFile);
    }
}

/**
 * Get remaining attempts for rate limit
 */
function getRateLimitRemaining($key, $maxRequests = 10, $timeWindow = 60)
{
    $cacheKey = "rate_limit_{$key}";
    $now = time();

    $cacheDir = getRateLimitCacheDir();
    if (!$cacheDir) {
        return $maxRequests;
    }
    $cacheFile = $cacheDir . '/rate_limit_' . md5($cacheKey) . '.cache';

    if (!file_exists($cacheFile)) {
        return $maxRequests;
    }

    $data = json_decode(file_get_contents($cacheFile), true) ?: [];

    // Clean old entries
    $data = array_filter($data, function ($timestamp) use ($now, $timeWindow) {
        return ($now - $timestamp) < $timeWindow;
    });

    return max(0, $maxRequests - count($data));
}

/**
 * Cleanup old rate limit cache files
 */
function cleanupRateLimitCache()
{
    $cacheDir = getRateLimitCacheDir();
    if (!$cacheDir) {
        return;
    }
    $files = glob($cacheDir . '/rate_limit_*.cache');
    $now = time();

    foreach ($files as $file) {
        if (is_file($file) && ($now - filemtime($file)) > 3600) { // Delete files older than 1 hour
            @unlink($file);
        }
    }
}

/**
 * Validate a course directory slug (prevents path traversal when building paths).
 *
 * @param string $directoryName
 * @return bool
 */
function isSafeCourseDirectoryName($directoryName)
{
    $directoryName = (string) $directoryName;
    if ($directoryName === '' || strlen($directoryName) > 120) {
        return false;
    }
    // Letters, numbers, underscore, hyphen only — no slashes, dots, or spaces.
    return (bool) preg_match('/^[A-Za-z0-9_-]+$/', $directoryName);
}

/**
 * Resolve a path under the courses/ tree if directory_name is safe.
 *
 * @param string $directoryName
 * @param string $relativeFile e.g. 'index.php'
 * @return string|null Absolute path or null if unsafe/missing root
 */
function resolveSafeCourseFilePath($directoryName, $relativeFile = 'index.php')
{
    if (!isSafeCourseDirectoryName($directoryName)) {
        return null;
    }
    $relativeFile = ltrim(str_replace(['\\', "\0"], '', (string) $relativeFile), '/');
    if ($relativeFile === '' || strpos($relativeFile, '..') !== false) {
        return null;
    }
    $coursesRoot = realpath(__DIR__ . '/../courses');
    if ($coursesRoot === false) {
        return null;
    }
    $candidate = $coursesRoot . DIRECTORY_SEPARATOR . $directoryName . DIRECTORY_SEPARATOR . $relativeFile;
    // File may not exist yet; still ensure the resolved directory stays under courses root.
    $parent = realpath(dirname($candidate));
    if ($parent === false) {
        // Parent may not exist; verify by string prefix after normalizing.
        $normalized = $coursesRoot . DIRECTORY_SEPARATOR . $directoryName;
        if (strpos($normalized, $coursesRoot . DIRECTORY_SEPARATOR) !== 0) {
            return null;
        }
        return $candidate;
    }
    if (strpos($parent, $coursesRoot) !== 0) {
        return null;
    }
    return $candidate;
}

/**
 * Sanitize a CSS color value for safe embedding in style attributes.
 * Allows #hex, rgb()/rgba(), and a small set of named colors.
 *
 * @param string $color
 * @param string $fallback
 * @return string
 */
function sanitizeCssColor($color, $fallback = '#1e40af')
{
    $color = trim((string) $color);
    if ($color === '') {
        return $fallback;
    }
    if (preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $color)) {
        return $color;
    }
    if (preg_match('/^rgba?\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}(?:\s*,\s*(?:0|1|0?\.\d+))?\s*\)$/', $color)) {
        return $color;
    }
    $allowed = ['transparent', 'white', 'black', 'red', 'blue', 'green', 'gray', 'grey', 'navy', 'orange', 'purple'];
    if (in_array(strtolower($color), $allowed, true)) {
        return strtolower($color);
    }
    return $fallback;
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
function setSecureCookie($name, $value, $expires = 0, $path = '/', $httpOnly = true)
{
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
        || (!empty($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

    if (PHP_VERSION_ID >= 70300) {
        setcookie((string) $name, (string) $value, [
            'expires' => (int) $expires,
            'path' => (string) $path,
            'secure' => $isHttps,
            'httponly' => (bool) $httpOnly,
            'samesite' => 'Lax',
        ]);
        return;
    }

    // PHP < 7.3 fallback (no native SameSite param)
    setcookie((string) $name, (string) $value, (int) $expires, (string) $path . '; samesite=Lax', '', $isHttps, (bool) $httpOnly);
}

/**
 * Build a safe Content-Disposition attachment header value.
 * Prevents header injection and cross-site download tricks via crafted filenames.
 *
 * @param string $filename Original/download filename
 * @return string Full header value (without the "Content-Disposition: " prefix)
 */
function buildSafeContentDisposition($filename)
{
    $name = basename(str_replace(["\r", "\n", "\0"], '', (string) $filename));
    $name = trim($name);
    if ($name === '' || $name === '.' || $name === '..') {
        $name = 'download.bin';
    }

    // ASCII fallback for older clients
    $ascii = preg_replace('/[^\x20-\x7E]/', '_', $name);
    $ascii = str_replace(['"', '\\', ';'], '_', (string) $ascii);
    if ($ascii === '') {
        $ascii = 'download.bin';
    }

    $utf8 = rawurlencode($name);
    return 'attachment; filename="' . $ascii . '"; filename*=UTF-8\'\'' . $utf8;
}

/**
 * Validate an outbound redirect URL used for external resource links.
 * Only https is allowed; blocks javascript: and other schemes.
 *
 * @param string $url
 * @return string|null Sanitized URL or null if invalid
 */
function sanitizeOutboundHttpsUrl($url)
{
    $url = trim((string) $url);
    if ($url === '' || strlen($url) > 2048) {
        return null;
    }
    if (preg_match('/[\x00-\x1F\x7F]/', $url)) {
        return null;
    }
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        return null;
    }
    $parts = parse_url($url);
    if (!$parts || empty($parts['host'])) {
        return null;
    }
    $scheme = strtolower((string) ($parts['scheme'] ?? ''));
    if ($scheme !== 'https') {
        return null;
    }
    // Block credentials in URL (user:pass@host)
    if (isset($parts['user']) || isset($parts['pass'])) {
        return null;
    }
    return $url;
}

/**
 * Shared CLI-only gate for ops scripts (defense in depth beyond .htaccess).
 */
if (!function_exists('requireCliOnly')) {
    function requireCliOnly($message = "403 Forbidden: This script is CLI-only.\n")
    {
        if (PHP_SAPI === 'cli' || defined('CLI_ACCESS')) {
            return;
        }
        http_response_code(403);
        header('Content-Type: text/plain; charset=utf-8');
        header('X-Robots-Tag: noindex, nofollow');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('X-Content-Type-Options: nosniff');
        exit($message);
    }
}

/**
 * Log security event
 */
function logSecurityEvent($event, $details = [])
{
    $logEntry = [
        'timestamp' => date('Y-m-d H:i:s'),
        'event' => $event,
        'ip' => getClientIP(),
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
        'details' => $details
    ];

    $payload = "SECURITY: " . json_encode($logEntry);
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
 */
function sanitizeForDatabase($input)
{
    if (is_array($input)) {
        return array_map('sanitizeForDatabase', $input);
    }

    if (is_string($input)) {
        // Remove null bytes
        $input = str_replace("\0", "", $input);

        // Convert special characters to HTML entities
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    }

    return $input;
}
?>
