<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * HTTPS enforcement + baseline security headers.
 * Loaded from header.php for HTML pages.
 * Uses EnvLoader when available so local XAMPP is not force-redirected.
 */

if (PHP_SAPI === 'cli' || headers_sent()) {
    return;
}

$httpHost = (string) ($_SERVER['HTTP_HOST'] ?? '');
$requestUri = (string) ($_SERVER['REQUEST_URI'] ?? '/');

// Detect HTTPS. Prefer direct indicators; only trust X-Forwarded-Proto when
// TRUST_PROXY_HEADERS is enabled (via getClientIP/shouldTrustForwardedHeaders helpers).
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

if (!$isHttps && function_exists('shouldTrustForwardedHeaders') && function_exists('isValidIpAddress')) {
    $remote = trim((string) ($_SERVER['REMOTE_ADDR'] ?? ''));
    if (shouldTrustForwardedHeaders($remote)) {
        $fwd = strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''));
        if ($fwd === 'https') {
            $isHttps = true;
        }
    }
} elseif (!$isHttps) {
    // Fallback without helper: never trust proxy headers by default.
    $isHttps = false;
}

$isLocal = false;
if (class_exists('EnvLoader')) {
    $isLocal = EnvLoader::isLocal();
} else {
    $hostLower = strtolower($httpHost);
    $isLocal = in_array($hostLower, ['localhost', '127.0.0.1', '::1'], true)
        || strpos($hostLower, 'localhost:') === 0
        || strpos($hostLower, '127.0.0.1:') === 0;
}

$forceHttps = false;
if (class_exists('EnvLoader')) {
    $forceHttps = EnvLoader::isProduction()
        || strtolower((string) EnvLoader::get('FORCE_HTTPS', 'false')) === 'true';
} else {
    $forceHttps = (getenv('APP_ENV') === 'production')
        || (str_contains($httpHost, 'hostinger'));
}

// Redirect to HTTPS only outside local development.
if (!$isHttps && $forceHttps && !$isLocal && $httpHost !== '' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') {
    // Prevent open-redirect: rebuild from known host + request URI only.
    $httpsUrl = 'https://' . $httpHost . $requestUri;
    header('HTTP/1.1 301 Moved Permanently');
    header('Location: ' . $httpsUrl);
    exit;
}

// Security headers (safe to re-send; Apache may also set these).
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

// HSTS only over real HTTPS (never on plain HTTP local).
if ($isHttps) {
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}
