<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

// Enhanced CSRF Protection — delegates to EduBasic\Security\Csrf when available.

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/session_manager.php';
require_once __DIR__ . '/hostinger_compatibility.php';
require_once __DIR__ . '/asset_helpers.php';

// Ensure Composer autoload for namespaced CSRF implementation.
$__edubasicAutoload = dirname(__DIR__) . '/vendor/autoload.php';
if (is_file($__edubasicAutoload)) {
    require_once $__edubasicAutoload;
}
unset($__edubasicAutoload);

/**
 * Resolve CSRF secret key.
 */
function getCSRFSecret(): string
{
    if (class_exists(\EduBasic\Security\Csrf::class)) {
        return \EduBasic\Security\Csrf::secret();
    }

    static $secret = null;
    if ($secret !== null) {
        return $secret;
    }

    $secret = EnvLoader::get('CSRF_SECRET', '');
    if (empty($secret)) {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            @session_start();
        }
        if (!isset($_SESSION['csrf_fallback_secret'])) {
            $_SESSION['csrf_fallback_secret'] = bin2hex(random_bytes(32));
            error_log('CSRF_SECRET not configured; using a temporary per-session secret. Set CSRF_SECRET in .env for stable CSRF protection.');
        }
        $secret = $_SESSION['csrf_fallback_secret'];
    }
    return (string) $secret;
}

/**
 * Generate cryptographically secure CSRF token
 */
function generateSecureCSRFToken(): string
{
    if (class_exists(\EduBasic\Security\Csrf::class)) {
        return \EduBasic\Security\Csrf::generateSecure();
    }

    $secret = getCSRFSecret();
    $timestamp = time();
    $random = bin2hex(random_bytes(16));
    $token = hash_hmac('sha256', $timestamp . $random, $secret);
    return base64_encode($timestamp . ':' . $random . ':' . $token);
}

/**
 * Generate CSRF token for forms (session-backed)
 */
function generateCSRFToken(): string
{
    if (class_exists(\EduBasic\Security\Csrf::class)) {
        return \EduBasic\Security\Csrf::generate();
    }

    if (isset($_SESSION['csrf_token']) && !empty($_SESSION['csrf_token'])) {
        if (validateSecureCSRFToken($_SESSION['csrf_token'])) {
            return $_SESSION['csrf_token'];
        }
    }

    $newToken = generateSecureCSRFToken();
    $_SESSION['csrf_token'] = $newToken;
    return $newToken;
}

/**
 * Enhanced CSRF token validation with timing attack protection
 */
function validateCSRFToken($token): bool
{
    $token = (string) $token;
    if (class_exists(\EduBasic\Security\Csrf::class)) {
        return \EduBasic\Security\Csrf::validate($token);
    }

    if ($token === '') {
        error_log('CSRF validation failed: Missing token');
        return false;
    }

    if (!isset($_SESSION['csrf_token']) || empty($_SESSION['csrf_token'])) {
        error_log('CSRF validation failed: No session token available');
        return false;
    }

    if (hash_equals($_SESSION['csrf_token'], $token)) {
        return true;
    }

    error_log('CSRF validation failed: Token mismatch for IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
    return false;
}

/**
 * Validate secure CSRF token with expiration
 */
function validateSecureCSRFToken($token): bool
{
    $token = (string) $token;
    if (class_exists(\EduBasic\Security\Csrf::class)) {
        return \EduBasic\Security\Csrf::validateSecure($token);
    }

    try {
        $decoded = base64_decode($token);
        if (!$decoded) {
            return false;
        }

        $parts = explode(':', $decoded, 3);
        if (count($parts) !== 3) {
            return false;
        }

        [$timestamp, $random, $hash] = $parts;

        if (time() - (int) $timestamp > 3600) {
            return false;
        }

        $secret = getCSRFSecret();
        $expectedHash = hash_hmac('sha256', $timestamp . $random, $secret);

        return hash_equals($hash, $expectedHash);
    } catch (Exception $e) {
        error_log('CSRF token validation error: ' . $e->getMessage());
        return false;
    }
}

/**
 * Output CSRF token as hidden input field
 */
function csrfTokenField(): string
{
    if (class_exists(\EduBasic\Security\Csrf::class)) {
        return \EduBasic\Security\Csrf::fieldHtml();
    }

    $token = generateCSRFToken();
    return '<input type="hidden" name="csrf_token" value="' .
        htmlspecialchars($token, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '">';
}

/**
 * Validate CSRF token from POST request and die if invalid
 */
function requireCSRFToken(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        return;
    }

    $token = class_exists(\EduBasic\Security\Csrf::class)
        ? \EduBasic\Security\Csrf::resolveFromRequest()
        : (string) ($_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');

    if ($token === '' || !validateCSRFToken($token)) {
        error_log('CSRF token validation failed for IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));

        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('X-XSS-Protection: 1; mode=block');

        http_response_code(403);
        $errorMessage = 'Security check failed. Please try again.';

        $isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower((string) $_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') ||
            (!empty($_SERVER['HTTP_ACCEPT']) && str_contains((string) $_SERVER['HTTP_ACCEPT'], 'application/json'));

        if ($isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'error' => $errorMessage,
                'message' => $errorMessage,
                'code' => 403,
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            exit;
        }

        if (isset($_SERVER['HTTP_ACCEPT']) && str_contains((string) $_SERVER['HTTP_ACCEPT'], 'text/html')) {
            $assetBasePath = function_exists('getAppBasePath') && getAppBasePath() !== ''
                ? getAppBasePath()
                : '/';
            $siteFontsUrl = htmlspecialchars(asset_url('assets/css/site-fonts.css', $assetBasePath), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $fontAwesomeUrl = htmlspecialchars(asset_url('assets/vendor/fontawesome/css/all.min.css', $assetBasePath), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $tailwindUrl = htmlspecialchars(asset_url('assets/css/tailwind-public.css', $assetBasePath), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $safeMsg = htmlspecialchars($errorMessage, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Error</title>
    <link rel="stylesheet" href="' . $siteFontsUrl . '">
    <link rel="stylesheet" href="' . $fontAwesomeUrl . '">
    <link rel="stylesheet" href="' . $tailwindUrl . '">
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-xl shadow-lg border border-red-100 p-6">
        <h1 class="text-lg font-bold text-red-700 mb-2">Security Error</h1>
        <p class="text-sm text-red-700 mb-4">' . $safeMsg . '</p>
        <a href="javascript:history.back()" class="block w-full text-center bg-gray-900 text-white font-medium py-2.5 rounded-lg">Go Back & Try Again</a>
    </div>
</body>
</html>';
            exit;
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => false,
            'error' => $errorMessage,
            'message' => $errorMessage,
            'code' => 403,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}

/**
 * Regenerate CSRF token (after login or sensitive operations)
 */
function regenerateCSRFToken(): void
{
    if (class_exists(\EduBasic\Security\Csrf::class)) {
        \EduBasic\Security\Csrf::regenerate();
        return;
    }

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $_SESSION['csrf_token'] = generateSecureCSRFToken();
}
