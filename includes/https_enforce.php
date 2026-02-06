<?php
/**
 * HTTPS Enforcement for Security
 * Redirects HTTP requests to HTTPS as required by security rules
 */

if (isset($_SERVER['HTTP_HOST']) && $_SERVER['REQUEST_METHOD'] !== 'HEAD') {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
        (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') ||
        (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);

    if (!$isHttps) {
        $isProduction = (
            strpos($_SERVER['HTTP_HOST'], 'hostinger') !== false ||
            getenv('APP_ENV') === 'production'
        );

        if ($isProduction) {
            $https_url = 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            header('HTTP/1.1 301 Moved Permanently');
            header('Location: ' . $https_url);
            exit();
        }
    }
}

// Add security headers
header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');
?>
