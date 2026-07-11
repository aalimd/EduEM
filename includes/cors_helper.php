<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * CORS Helper Function
 * Provides secure CORS headers for API endpoints
 */

function setSecureCORSHeaders() {
    header('Content-Type: application/json');

    require_once __DIR__ . '/../config/env.php';

    // Build allowlist from APP_URL and optional comma-separated CORS_ALLOWED_ORIGINS
    $allowlist = [];
    $appUrl = EnvLoader::get('APP_URL', '');
    if (!empty($appUrl)) {
        $allowlist[] = rtrim($appUrl, '/');
    }
    $extra = EnvLoader::get('CORS_ALLOWED_ORIGINS', '');
    if (!empty($extra)) {
        $parts = array_map('trim', explode(',', $extra));
        foreach ($parts as $origin) {
            if (!empty($origin)) {
                $allowlist[] = rtrim($origin, '/');
            }
        }
    }

    // Always allow same-origin (derived from current host) as a fallback
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $sameOrigin = $protocol . $host;
    $allowlist[] = rtrim($sameOrigin, '/');

    // Deduplicate allowlist
    $allowlist = array_values(array_unique($allowlist));

    $requestOrigin = $_SERVER['HTTP_ORIGIN'] ?? '';
    $allowedOrigin = $sameOrigin;

    if (!empty($requestOrigin)) {
        // Strict match against full origin (scheme + host + optional port)
        foreach ($allowlist as $origin) {
            if (strcasecmp($origin, rtrim($requestOrigin, '/')) === 0) {
                $allowedOrigin = $origin;
                break;
            }
        }
    }

    header('Access-Control-Allow-Origin: ' . $allowedOrigin);

    // Only allow credentials when the origin is explicitly allowed and matches exactly
    $allowCredentials = EnvLoader::get('CORS_ALLOW_CREDENTIALS', 'false') === 'true';
    if ($allowCredentials && !empty($requestOrigin) && strcasecmp($allowedOrigin, rtrim($requestOrigin, '/')) === 0) {
        header('Access-Control-Allow-Credentials: true');
    } else {
        header('Access-Control-Allow-Credentials: false');
    }

    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-CSRF-Token');
    header('Access-Control-Max-Age: 86400'); // 24 hours
}
?>
