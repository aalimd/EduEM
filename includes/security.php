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
 * Get client IP address securely
 */
function getClientIP()
{
    $ipHeaders = [
        'HTTP_CF_CONNECTING_IP',
        'HTTP_CLIENT_IP',
        'HTTP_X_FORWARDED_FOR',
        'HTTP_X_FORWARDED',
        'HTTP_X_CLUSTER_CLIENT_IP',
        'HTTP_X_REAL_IP',
        'REMOTE_ADDR'
    ];

    foreach ($ipHeaders as $header) {
        if (!empty($_SERVER[$header])) {
            $ip = $_SERVER[$header];

            // Handle comma-separated IPs (X-Forwarded-For)
            if (strpos($ip, ',') !== false) {
                $ip = trim(explode(',', $ip)[0]);
            }

            // Validate IP
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return $ip;
            }
        }
    }

    return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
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
 * Check if file upload is safe
 */
function isSafeFileUpload($file)
{
    // Check file size (max 10MB)
    if ($file['size'] > 10485760) {
        return false;
    }

    // Check MIME type
    $allowedMimes = [
        'image/jpeg',
        'image/png',
        'image/gif',
        'image/webp',
        'application/pdf',
        'text/plain',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
    ];

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeType, $allowedMimes)) {
        return false;
    }

    // Check file extension matches MIME type
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $mimeToExt = [
        'image/jpeg' => ['jpg', 'jpeg'],
        'image/png' => ['png'],
        'image/gif' => ['gif'],
        'image/webp' => ['webp'],
        'application/pdf' => ['pdf'],
        'text/plain' => ['txt'],
        'application/msword' => ['doc'],
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => ['docx']
    ];

    return isset($mimeToExt[$mimeType]) && in_array($extension, $mimeToExt[$mimeType]);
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
