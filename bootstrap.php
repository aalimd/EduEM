<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Global application bootstrap
 * Initializes environment, session, auth helpers, and shared DB access
 */

// PHP 8.4+ gate (before any other includes)
require_once __DIR__ . '/includes/php_requirements.php';
edubasic_enforce_php_version();

// Composer + PSR-4 fallback for EduBasic\* (shared helper; safe without vendor/)
require_once __DIR__ . '/includes/edubasic_autoload.php';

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

// Always load environment configuration first.
// Fail loudly if the tracked loader is missing (incomplete deploy) instead of a
// blank HTTP 500. config/env.php is code; secrets stay in the untracked .env.
if (!is_file(__DIR__ . '/config/env.php')) {
    $__edubasicEnvMsg = 'Bootstrap loader missing: ' . __DIR__ . '/config/env.php'
        . ' (config/env.php must be deployed; secrets live in .env).';
    if (function_exists('error_log')) {
        error_log($__edubasicEnvMsg);
    }
    $__edubasicLogDir = __DIR__ . '/logs';
    if (is_dir($__edubasicLogDir) && is_writable($__edubasicLogDir)) {
        @file_put_contents(
            $__edubasicLogDir . '/php_errors.log',
            '[' . date('Y-m-d H:i:s') . '] ' . $__edubasicEnvMsg . PHP_EOL,
            FILE_APPEND
        );
    }
    unset($__edubasicEnvMsg, $__edubasicLogDir);
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, 'FATAL: config/env.php is missing; deployment incomplete.' . PHP_EOL);
        exit(1);
    }
    http_response_code(500);
    header('Content-Type: text/html; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    exit('<!doctype html><html lang="en"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<title>Configuration Error</title></head><body>'
        . '<h1>Configuration Error</h1>'
        . '<p>The application bootstrap file <code>config/env.php</code> is missing. '
        . 'This is a deployment problem, not a user error. Please contact the administrator.</p>'
        . '</body></html>');
}

require_once __DIR__ . '/config/env.php';
require_once __DIR__ . '/includes/error_handler.php';

// Global CSP nonce helpers (available app-wide; the header is emitted by the
// page header/shell renderers once the migration is switched on).
require_once __DIR__ . '/includes/csp.php';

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
        // For release/ and similar, create dir lazily so deny rule always exists when dir appears
        if (str_ends_with($guardPath, 'release/.htaccess')) {
            @mkdir($guardDir, 0755, true);
            if (!is_dir($guardDir)) {
                continue;
            }
        } else {
            continue;
        }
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

// Check maintenance mode early (but allow admin + exempt probes)
// Exempt: health/version/deploy/manifest/sw/offline stay reachable during maintenance.
if (PHP_SAPI !== 'cli') {
    if (function_exists('checkMaintenanceMode')) {
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $requestUri = $_SERVER['REQUEST_URI'] ?? '';
        $maintenanceExempt = false;
        if (class_exists(\EduBasic\Foundation\Maintenance::class)) {
            $maintenanceExempt = \EduBasic\Foundation\Maintenance::isAllowedRequest($requestUri, $scriptName);
        } else {
            $exemptMarkers = ['/api/health', '/api/version', '/api/auto_deploy', '/health_check', 'manifest.webmanifest', 'sw.js', 'offline.html'];
            foreach ($exemptMarkers as $marker) {
                if (str_contains($scriptName, $marker) || str_contains($requestUri, $marker)) {
                    $maintenanceExempt = true;
                    break;
                }
            }
        }
        if (!$maintenanceExempt) {
            if (!str_contains($scriptName, '/admin/') || !SessionManager::isLoggedIn()) {
                checkMaintenanceMode();
            } else {
                $user = SessionManager::getCurrentUser();
                if ($user && $user['role'] !== 'admin') {
                    checkMaintenanceMode();
                }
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
require_once __DIR__ . '/includes/cache_functions.php';
require_once __DIR__ . '/includes/course_functions.php'; // Added for standardized enrollment
require_once __DIR__ . '/includes/course_url_resolver.php';

// Provide a simple helper to fetch the current user globally
if (!function_exists('current_user')) {
    function current_user()
    {
        return getCurrentUser();
    }
}
