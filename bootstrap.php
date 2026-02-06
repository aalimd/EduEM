<?php
/**
 * Global application bootstrap
 * Initializes environment, session, auth helpers, and shared DB access
 */

// Always load environment configuration first
require_once __DIR__ . '/config/env.php';
require_once __DIR__ . '/includes/error_handler.php';

// Auto-create required directories for both local and hosting environments
// This ensures the application works without manual directory setup
$requiredDirectories = [
    __DIR__ . '/tmp',
    __DIR__ . '/tmp/sessions',
    __DIR__ . '/logs',
    __DIR__ . '/uploads',
    __DIR__ . '/backups'
];

foreach ($requiredDirectories as $dir) {
    if (!is_dir($dir)) {
        // Attempt to create directory with appropriate permissions
        // @ suppresses warnings if creation fails (e.g., permission issues)
        if (@mkdir($dir, 0755, true)) {
            // Log success only in debug mode
            if (class_exists('EnvLoader') && EnvLoader::isDebug()) {
                error_log("Auto-created directory: $dir");
            }
        } else {
            // Log failure for debugging
            error_log("Failed to auto-create directory: $dir");
        }
    }
}

// Hostinger compatibility helpers (safe for CLI)
require_once __DIR__ . '/includes/hostinger_compatibility.php';

if (php_sapi_name() !== 'cli' && class_exists('EnvLoader') && EnvLoader::isLocal()) {
    $requestUri = $_SERVER['REQUEST_URI'] ?? '';
    $path = parse_url($requestUri, PHP_URL_PATH) ?: '';
    if ($path !== '') {
        $docRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
        $normalized = function_exists('normalizeServerPath') ? normalizeServerPath($path, $docRoot) : $path;
        $appBasePath = function_exists('getAppBasePath') ? getAppBasePath() : '';
        if ($normalized !== '' && ($normalized !== $path || strpos($path, '/Applications/') !== false || strpos($path, '/xamppfiles/') !== false)) {
            $query = parse_url($requestUri, PHP_URL_QUERY);
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $targetPath = $normalized;
            if ($appBasePath !== '' && $appBasePath !== '/' && strpos($normalized, $appBasePath) !== 0) {
                $targetPath = rtrim($appBasePath, '/') . '/' . ltrim($normalized, '/');
            }
            $target = $scheme . '://' . $host . $targetPath . ($query ? '?' . $query : '');
            if ($target !== ($scheme . '://' . $host . $path . ($query ? '?' . $query : ''))) {
                header('Location: ' . $target, true, 302);
                exit;
            }
        }
    }
}

// Session management (idempotent)
require_once __DIR__ . '/includes/session_manager.php';
SessionManager::initialize();

// Core auth helpers (requireLogin, checkRole, etc.)
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';

// Check maintenance mode early (but allow admin access)
// Only check if not in CLI mode and not already on allowed pages
if (php_sapi_name() !== 'cli') {
    // Check maintenance mode but allow admin pages
    if (function_exists('checkMaintenanceMode')) {
        // Don't check if we're already on admin pages (admins can access)
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        if (strpos($scriptName, '/admin/') === false || !SessionManager::isLoggedIn()) {
            checkMaintenanceMode();
        } else {
            // If on admin page, check if user is admin before allowing
            $user = SessionManager::getCurrentUser();
            if ($user && $user['role'] !== 'admin') {
                checkMaintenanceMode(); // Non-admin on admin page should be redirected
            }
        }
    }
}

// Performance monitoring and optimization
require_once __DIR__ . '/includes/performance_monitor.php';
require_once __DIR__ . '/includes/query_optimizer.php';

// Notifications, audit log, validation are common helpers many pages use
require_once __DIR__ . '/includes/notifications.php';
require_once __DIR__ . '/includes/audit_log.php';
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/course_functions.php'; // Added for standardized enrollment
require_once __DIR__ . '/includes/course_url_resolver.php';

// Provide a simple helper to fetch the current user globally
if (!function_exists('current_user')) {
    function current_user()
    {
        return getCurrentUser();
    }
}
