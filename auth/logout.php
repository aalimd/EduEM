<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// Enhanced secure logout using session manager with error handling and output buffering

// Start output buffering to prevent header conflicts
ob_start();

try {
    require_once '../bootstrap.php';
    require_once '../includes/auth.php';

    // Use enhanced logout function if available
    if (function_exists('logout')) {
        logout();
    } else {
        // Fallback logout method
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $_SESSION = array();
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }
        session_destroy();
    }

    // Clear any cached headers
    header_remove();

    // Clean output buffer before redirect
    ob_clean();

    // Redirect to login page
    header('Location: login.php?logged_out=1');
    exit;

} catch (Exception $e) {
    error_log("Logout error: " . $e->getMessage());

    // Force redirect even if logout fails
    header_remove();
    ob_clean();
    header('Location: login.php?logout_error=1');
    exit;
}
?>