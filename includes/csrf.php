<?php
// Enhanced CSRF Protection Utility with Environment Integration
// Provides comprehensive CSRF token generation and validation functions

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/session_manager.php';
require_once __DIR__ . '/hostinger_compatibility.php';
require_once __DIR__ . '/asset_helpers.php';

// Note: Session initialization is handled in auth.php to prevent conflicts
// Do not initialize here as it can cause issues with include order

// CSRF token initialization - only generate if not exists
// Do not auto-initialize session here to avoid conflicts with SessionManager

/**
 * Resolve CSRF secret key. Requires CSRF_SECRET in .env; if missing,
 * generate a per-request random secret (tokens remain secure but will
 * rotate every request). Logs a warning so the admin can fix config.
 */
function getCSRFSecret()
{
    static $secret = null;
    if ($secret !== null) {
        return $secret;
    }

    $secret = EnvLoader::get('CSRF_SECRET', '');
    if (empty($secret)) {
        // Fall back to a per-session secret so tokens remain valid across requests
        if (session_status() !== PHP_SESSION_ACTIVE) {
            @session_start();
        }
        if (!isset($_SESSION['csrf_fallback_secret'])) {
            $_SESSION['csrf_fallback_secret'] = bin2hex(random_bytes(32));
            error_log('CSRF_SECRET not configured; using a temporary per-session secret. Set CSRF_SECRET in .env for stable CSRF protection.');
        }
        $secret = $_SESSION['csrf_fallback_secret'];
    }
    return $secret;
}

/**
 * Generate cryptographically secure CSRF token
 * @return string CSRF token
 */
function generateSecureCSRFToken()
{
    $secret = getCSRFSecret();

    $timestamp = time();
    $random = bin2hex(random_bytes(16));
    $token = hash_hmac('sha256', $timestamp . $random, $secret);
    return base64_encode($timestamp . ':' . $random . ':' . $token);
}

/**
 * Generate CSRF token for forms (backward compatibility)
 * @return string CSRF token
 */
function generateCSRFToken()
{
    // Use existing token if available and valid
    if (isset($_SESSION['csrf_token']) && !empty($_SESSION['csrf_token'])) {
        // Validate the existing token to ensure it's still good
        if (validateSecureCSRFToken($_SESSION['csrf_token'])) {
            return $_SESSION['csrf_token'];
        }
    }

    // Generate new token only if needed
    $newToken = generateSecureCSRFToken();
    $_SESSION['csrf_token'] = $newToken;
    return $newToken;
}

/**
 * Enhanced CSRF token validation with timing attack protection
 * @param string $token Token to validate
 * @return bool True if token is valid
 */
function validateCSRFToken($token)
{
    if (empty($token)) {
        error_log('CSRF validation failed: Missing token');
        return false;
    }

    // Check if we have a session token to compare against
    if (!isset($_SESSION['csrf_token']) || empty($_SESSION['csrf_token'])) {
        error_log('CSRF validation failed: No session token available');
        return false;
    }

    // Single validation: timing-safe comparison
    if (hash_equals($_SESSION['csrf_token'], $token)) {
        return true;
    }

    error_log('CSRF validation failed: Token mismatch for IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));

    return false;
}

/**
 * Validate secure CSRF token with expiration
 * @param string $token Token to validate
 * @return bool True if token is valid
 */
function validateSecureCSRFToken($token)
{
    try {
        $decoded = base64_decode($token);
        if (!$decoded) {
            return false;
        }

        $parts = explode(':', $decoded, 3);
        if (count($parts) !== 3) {
            return false;
        }

        list($timestamp, $random, $hash) = $parts;

        // Check if token is expired (1 hour expiry)
        if (time() - $timestamp > 3600) {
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
 * @return string HTML input field with CSRF token
 */
function csrfTokenField()
{
    $token = generateCSRFToken();
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token) . '">';
}

/**
 * Validate CSRF token from POST request and die if invalid
 * This should be called at the beginning of POST handlers
 */
function requireCSRFToken()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Support standard form posts, AJAX headers, and JSON bodies.
        $token = (string) ($_POST['csrf_token'] ?? '');
        if ($token === '' && isset($_SERVER['HTTP_X_CSRF_TOKEN'])) {
            $token = (string) $_SERVER['HTTP_X_CSRF_TOKEN'];
        }
        // Some clients send Authorization-style custom headers inconsistently cased.
        if ($token === '') {
            foreach ($_SERVER as $key => $value) {
                if (strtoupper((string) $key) === 'HTTP_X_CSRF_TOKEN') {
                    $token = (string) $value;
                    break;
                }
            }
        }

        if ($token === '' || !validateCSRFToken($token)) {
            // Log security incident
            error_log('CSRF token validation failed for IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));

            // Send security headers
            header('X-Content-Type-Options: nosniff');
            header('X-Frame-Options: DENY');
            header('X-XSS-Protection: 1; mode=block');

            // Show error page - more robust error handling
            http_response_code(403);
            $errorMessage = 'Security check failed. Please try again.';

            // CRITICAL FIX: Prioritize AJAX/JSON detection
            $isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') ||
                (!empty($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);

            if ($isAjax) {
                // For AJAX requests or JSON requests
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'error' => $errorMessage,
                    'message' => $errorMessage,
                    'code' => 403
                ]);
                exit;
            }

            // Check if we can display HTML
            if (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'text/html') !== false) {
                $assetBasePath = function_exists('getAppBasePath') && getAppBasePath() !== ''
                    ? getAppBasePath()
                    : '/';
                $siteFontsUrl = htmlspecialchars(asset_url('assets/css/site-fonts.css', $assetBasePath), ENT_QUOTES);
                $fontAwesomeUrl = htmlspecialchars(asset_url('assets/vendor/fontawesome/css/all.min.css', $assetBasePath), ENT_QUOTES);
                $tailwindUrl = htmlspecialchars(asset_url('assets/css/tailwind-public.css', $assetBasePath), ENT_QUOTES);
                echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Error</title>
    <link rel="stylesheet" href="' . $siteFontsUrl . '">
    <link rel="stylesheet" href="' . $fontAwesomeUrl . '">
    <link rel="stylesheet" href="' . $tailwindUrl . '">
    <style>body { font-family: "Inter", sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-xl shadow-lg border border-red-100 overflow-hidden transform transition-all">
        <div class="bg-red-600 px-6 py-4 flex items-center">
            <svg class="w-6 h-6 text-white mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <h4 class="text-lg font-bold text-white">Security Error</h4>
        </div>
        <div class="p-6">
            <div class="mb-4 text-red-700 bg-red-50 p-4 rounded-lg border border-red-100 text-sm">
                ' . htmlspecialchars($errorMessage) . '
            </div>
            <p class="text-gray-600 text-sm mb-6">
                The action was blocked due to a security verification failure. This usually happens when:
                <ul class="list-disc ml-5 mt-2 space-y-1 text-gray-500 text-xs">
                    <li>The page has been open for too long</li>
                    <li>Your session has expired</li>
                    <li>The request origin could not be verified</li>
                </ul>
            </p>
            <a href="javascript:history.back()" class="block w-full text-center bg-gray-900 hover:bg-gray-800 text-white font-medium py-2.5 rounded-lg transition duration-200">
                Go Back & Try Again
            </a>
        </div>
    </div>
</body>
</html>';
            } else {
                // Fallback to JSON
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'error' => $errorMessage,
                    'message' => $errorMessage,
                    'code' => 403
                ]);
            }
            exit;
        }
    }
}

/**
 * Regenerate CSRF token (for after login or other sensitive operations)
 */
function regenerateCSRFToken()
{
    // Ensure session is active
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $_SESSION['csrf_token'] = generateSecureCSRFToken();
}

?>
