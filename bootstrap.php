<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Global application bootstrap
 * Initializes environment, session, auth helpers, and shared DB access
 */

// PHP 8.4+ gate (before any other includes)
require_once __DIR__ . '/includes/php_requirements.php';
edubasic_enforce_php_version();

// Optional Composer autoload (modernization foundation; no-op if vendor/ missing)
$composerAutoload = __DIR__ . '/vendor/autoload.php';
if (is_file($composerAutoload)) {
    require_once $composerAutoload;
}

// Fallback PSR-4 autoload for EduBasic\* when vendor/ was not deployed
// (common on Hostinger if composer install was skipped). Prevents fatal
// "Class EduBasic\Foundation\Maintenance not found" on login/register.
if (!class_exists(\EduBasic\Foundation\Maintenance::class, false)) {
    spl_autoload_register(static function (string $class): void {
        $prefix = 'EduBasic\\';
        if (!str_starts_with($class, $prefix)) {
            return;
        }
        $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
        $file = __DIR__ . '/src/' . $relative . '.php';
        if (is_file($file)) {
            require_once $file;
        }
    });
}

// Prevent direct web hits of bootstrap.php (include-only entry).
if (PHP_SAPI !== 'cli') {
    $bootstrapScript = str_replace('\\', '/', (string) (__FILE__ ?? ''));
    $requestScript = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_FILENAME'] ?? ''));
    if ($bootstrapScript !== '' && $requestScript !== '' && realpath($bootstrapScript) === realpath($requestScript)) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=utf-8');
        header('X-Robots-Tag: noindex, nofollow');
        exit("403 Forbidden\n");
    }
}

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

// Re-create deny rules for runtime directories that may be excluded from deployment archives
// and then auto-created at runtime. This keeps temp/log/backup paths non-public by default.
$runtimeGuards = [
    __DIR__ . '/tmp/.htaccess' => "Options -Indexes -MultiViews\nRequire all denied\n",
    __DIR__ . '/logs/.htaccess' => "Options -Indexes -MultiViews\nRequire all denied\n",
    __DIR__ . '/backups/.htaccess' => "Options -Indexes -MultiViews\nRequire all denied\n",
    __DIR__ . '/includes/.htaccess' => "Options -Indexes -MultiViews\nRequire all denied\n",
    __DIR__ . '/migrations/.htaccess' => "Options -Indexes -MultiViews\nRequire all denied\n",
    __DIR__ . '/reports/.htaccess' => "Options -Indexes -MultiViews\nRequire all denied\n",
    __DIR__ . '/release/.htaccess' => "Options -Indexes -MultiViews\nRequire all denied\n",
    __DIR__ . '/config/.htaccess' => "<RequireAll>\n    Require all denied\n</RequireAll>\n",
    __DIR__ . '/scripts/.htaccess' => "<RequireAll>\n    Require all denied\n</RequireAll>\n",
];

foreach ($runtimeGuards as $guardPath => $contents) {
    $guardDir = dirname($guardPath);
    if (!is_dir($guardDir)) {
        continue;
    }

    if (!file_exists($guardPath)) {
        @file_put_contents($guardPath, $contents, LOCK_EX);
    }
}

// Hostinger compatibility helpers (safe for CLI)
require_once __DIR__ . '/includes/hostinger_compatibility.php';

if (PHP_SAPI !== 'cli' && class_exists('EnvLoader') && EnvLoader::isLocal()) {
    $requestUri = $_SERVER['REQUEST_URI'] ?? '';
    $path = parse_url($requestUri, PHP_URL_PATH) ?: '';
    if ($path !== '') {
        $docRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
        $normalized = function_exists('normalizeServerPath') ? normalizeServerPath($path, $docRoot) : $path;
        $appBasePath = function_exists('getAppBasePath') ? getAppBasePath() : '';
        if ($normalized !== '' && ($normalized !== $path || str_contains($path, '/Applications/') || str_contains($path, '/xamppfiles/'))) {
            $query = parse_url($requestUri, PHP_URL_QUERY);
            $targetPath = $normalized;
            if ($appBasePath !== '' && $appBasePath !== '/' && strpos($normalized, $appBasePath) !== 0) {
                $targetPath = rtrim($appBasePath, '/') . '/' . ltrim($normalized, '/');
            }
            $target = $targetPath . ($query ? '?' . $query : '');
            if ($target !== ($path . ($query ? '?' . $query : ''))) {
                header('Location: ' . $target, true, 302);
                exit;
            }
        }
    }
}

// Session management (idempotent)
require_once __DIR__ . '/includes/session_manager.php';
SessionManager::initialize();

// Defense-in-depth security headers for PHP SAPIs that may not apply .htaccess
// (e.g. some reverse proxies / php built-in server). Apache also sets these.
if (PHP_SAPI !== 'cli' && !headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=(), payment=(), usb=()');
    header('Cross-Origin-Opener-Policy: same-origin');
    // Do not force COEP/CORP here — course assets and same-origin API need careful tuning.
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
    if ($isHttps) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

// Core auth helpers (requireLogin, checkRole, etc.)
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/asset_helpers.php';

// Check maintenance mode early (but allow admin access)
// Only check if not in CLI mode and not already on allowed pages
if (PHP_SAPI !== 'cli') {
    // Check maintenance mode but allow admin pages
    if (function_exists('checkMaintenanceMode')) {
        // Don't check if we're already on admin pages (admins can access)
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        if (!str_contains($scriptName, '/admin/') || !SessionManager::isLoggedIn()) {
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

$envFlagEnabled = static function (string $key, bool $default = false): bool {
    $fallback = $default ? 'true' : 'false';
    $rawValue = class_exists('EnvLoader') ? EnvLoader::get($key, $fallback) : $fallback;

    if (is_bool($rawValue)) {
        return $rawValue;
    }

    $normalized = filter_var($rawValue, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
    return $normalized === null ? $default : $normalized;
};

// Performance instrumentation and experimental query helpers stay opt-in so
// normal traffic does not pay for logging or request-local "caching" overhead.
if ($envFlagEnabled('PERFORMANCE_MONITOR_ENABLED', false)) {
    require_once __DIR__ . '/includes/performance_monitor.php';
}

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
