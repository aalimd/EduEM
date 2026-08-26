<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * System Health API
 * RESTful API for system health monitoring and diagnostics
 */

require_once __DIR__ . '/../includes/cors_helper.php';
setSecureCORSHeaders();
require_once __DIR__ . '/../includes/health_auth.php';
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

// Handle preflight before session/maintenance
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/api_response.php';

// Simple authorization guard: allow only logged-in admins or a valid header token
$tokenCheck = validateHealthRequestToken(
    EnvLoader::get('HEALTH_API_TOKEN', ''),
    ['HTTP_X_HEALTH_TOKEN', 'HTTP_X_HEALTH_CHECK_TOKEN']
);
$providedToken = (string) ($tokenCheck['token'] ?? '');
$expectedToken = EnvLoader::get('HEALTH_API_TOKEN', '');
$isTokenValid = (bool) ($tokenCheck['valid'] ?? false);

if (!empty($tokenCheck['query_token_supplied'])) {
    ApiResponse::sendError(
        'Health tokens must be supplied in the Authorization header or X-Health-Token header.',
        'BAD_TOKEN_SOURCE',
        [],
        400
    );
}

$isAdmin = SessionManager::isLoggedIn() && function_exists('isUserAdmin') && isUserAdmin();

if (!$isAdmin && !$isTokenValid) {
    ApiResponse::unauthorized('Unauthorized');
}

// Get action from query parameter
$action = $_GET['action'] ?? 'status';

try {
    $response = ['success' => false, 'message' => 'Invalid action'];

    switch ($action) {
        case 'status':
        case 'full':
            // Comprehensive health check
            $healthData = performHealthCheck($action === 'full');
            $response = [
                'success' => true,
                'health' => $healthData,
                'timestamp' => date('c'),
                'server' => $_SERVER['SERVER_NAME'] ?? 'unknown'
            ];
            break;

        case 'database':
            // Database connectivity check
            $dbHealth = checkDatabaseHealth();
            $response = [
                'success' => true,
                'database' => $dbHealth,
                'timestamp' => date('c')
            ];
            break;

        case 'filesystem':
            // Filesystem check
            $fsHealth = checkFilesystemHealth();
            $response = [
                'success' => true,
                'filesystem' => $fsHealth,
                'timestamp' => date('c')
            ];
            break;

        case 'memory':
            // Memory usage check
            $memoryHealth = checkMemoryHealth();
            $response = [
                'success' => true,
                'memory' => $memoryHealth,
                'timestamp' => date('c')
            ];
            break;

        case 'simple':
            // Authenticated liveness (endpoint is admin/token gated above)
            $response = [
                'success' => true,
                'status' => 'ok',
                'timestamp' => date('c')
            ];
            break;

        default:
            $response = ['success' => false, 'message' => 'Invalid action'];
    }

} catch (Exception $e) {
    error_log("Health API error: " . $e->getMessage());
    $response = [
        'success' => false,
        'message' => 'Health check failed',
        'error' => $e->getMessage(),
        'timestamp' => date('c')
    ];
}

ApiResponse::json($response, !empty($response['success']) ? 200 : 400);

/**
 * Perform comprehensive health check
 */
function performHealthCheck($detailed = false) {
    $health = [
        'status' => 'OK',
        'checks' => []
    ];

    // Database check
    $health['checks']['database'] = checkDatabaseHealth();

    // Filesystem check
    $health['checks']['filesystem'] = checkFilesystemHealth();

    // Memory check
    $health['checks']['memory'] = checkMemoryHealth();

    // PHP version check (PHP 8.4+)
    require_once __DIR__ . '/../includes/php_requirements.php';
    $phpOk = edubasic_php_version_ok();
    $health['checks']['php'] = [
        'status' => $phpOk ? 'OK' : 'FAIL',
        'version' => PHP_VERSION,
        'sapi' => PHP_SAPI,
        'required_version' => EDUBASIC_MIN_PHP,
        'recommended' => EDUBASIC_RECOMMENDED_PHP,
        'app_version' => defined('EDUBASIC_APP_VERSION') ? EDUBASIC_APP_VERSION : null,
        'satisfied' => $phpOk,
        'missing_extensions' => edubasic_missing_extensions(),
    ];
    if (class_exists(\EduBasic\Foundation\Version::class)) {
        $health['checks']['php']['platform'] = \EduBasic\Foundation\Version::summary();
    }
    if (!$phpOk) {
        $health['status'] = 'degraded';
    }

    // Extensions check
    $health['checks']['extensions'] = checkRequiredExtensions();

    if ($detailed) {
        // Session check
        $health['checks']['session'] = [
            'status' => 'OK',
            'session_active' => session_status() === PHP_SESSION_ACTIVE,
            'session_save_path' => session_save_path(),
            'session_save_path_writable' => is_writable(session_save_path())
        ];

        // Configuration check
        $health['checks']['configuration'] = checkConfigurationHealth();

        // Performance metrics
        $health['checks']['performance'] = [
            'status' => 'OK',
            'execution_time' => microtime(true) - ($_SERVER['REQUEST_TIME_FLOAT'] ?? microtime(true)),
            'memory_peak' => memory_get_peak_usage(true),
            'memory_peak_mb' => round(memory_get_peak_usage(true) / 1024 / 1024, 2)
        ];
    }

    // Determine overall status
    foreach ($health['checks'] as $check) {
        if (isset($check['status']) && $check['status'] === 'ERROR') {
            $health['status'] = 'ERROR';
            break;
        } elseif (isset($check['status']) && $check['status'] === 'WARNING') {
            if ($health['status'] !== 'ERROR') {
                $health['status'] = 'WARNING';
            }
        }
    }

    return $health;
}

/**
 * Check database connectivity and health
 */
function checkDatabaseHealth() {
    try {
        $db = getDB();
        $stmt = $db->query("SELECT 1 as test");
        $result = $stmt->fetch();

        if ($result && $result['test'] == 1) {
            // Get database size
            $stmt = $db->query("SELECT
                ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) as size_mb
                FROM information_schema.tables
                WHERE table_schema = DATABASE()");
            $sizeResult = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

            return [
                'status' => 'OK',
                'connected' => true,
                'database_size_mb' => $sizeResult['size_mb'] ?? 0,
                'driver' => $db->getAttribute(PDO::ATTR_DRIVER_NAME)
            ];
        } else {
            return [
                'status' => 'ERROR',
                'connected' => false,
                'error' => 'Database query failed'
            ];
        }
    } catch (Exception $e) {
        return [
            'status' => 'ERROR',
            'connected' => false,
            'error' => $e->getMessage()
        ];
    }
}

/**
 * Check filesystem health
 */
function checkFilesystemHealth() {
    $issues = [];

    // Check critical directories
    $criticalDirs = [
        '../logs' => 'Log directory',
        '../backups' => 'Backup directory',
        '../uploads' => 'Upload directory',
        '../config' => 'Configuration directory'
    ];

    foreach ($criticalDirs as $dir => $description) {
        if (!file_exists($dir)) {
            $issues[] = "$description does not exist: $dir";
        } elseif (!is_readable($dir)) {
            $issues[] = "$description is not readable: $dir";
        } elseif (!is_writable($dir)) {
            $issues[] = "$description is not writable: $dir";
        }
    }

    // Check disk space
    $diskSpace = disk_free_space('/');
    $diskSpaceGB = round($diskSpace / 1024 / 1024 / 1024, 2);

    return [
        'status' => empty($issues) ? 'OK' : 'WARNING',
        'issues' => $issues,
        'free_space_gb' => $diskSpaceGB,
        'minimum_required_gb' => 1.0,
        'sufficient_space' => $diskSpaceGB >= 1.0
    ];
}

/**
 * Check memory health
 */
function checkMemoryHealth() {
    $memoryLimit = ini_get('memory_limit');
    $memoryLimitBytes = convertToBytes($memoryLimit);
    $memoryUsage = memory_get_usage(true);
    $memoryPeak = memory_get_peak_usage(true);

    return [
        'status' => 'OK',
        'limit' => $memoryLimit,
        'limit_bytes' => $memoryLimitBytes,
        'current_usage_bytes' => $memoryUsage,
        'current_usage_mb' => round($memoryUsage / 1024 / 1024, 2),
        'peak_usage_bytes' => $memoryPeak,
        'peak_usage_mb' => round($memoryPeak / 1024 / 1024, 2),
        'usage_percentage' => $memoryLimitBytes > 0 ? round(($memoryUsage / $memoryLimitBytes) * 100, 2) : 0
    ];
}

/**
 * Check required PHP extensions
 */
function checkRequiredExtensions() {
    $required = ['pdo', 'pdo_mysql', 'json', 'session', 'fileinfo', 'mbstring'];
    $missing = [];

    foreach ($required as $ext) {
        if (!extension_loaded($ext)) {
            $missing[] = $ext;
        }
    }

    return [
        'status' => empty($missing) ? 'OK' : 'ERROR',
        'required' => $required,
        'missing' => $missing,
        'loaded_count' => count($required) - count($missing),
        'total_required' => count($required)
    ];
}

/**
 * Check configuration health
 */
function checkConfigurationHealth() {
    $issues = [];

    // Check critical environment variables
    $criticalVars = ['DB_HOST', 'DB_NAME', 'DB_USER'];
    foreach ($criticalVars as $var) {
        if (empty(EnvLoader::get($var))) {
            $issues[] = "Missing critical environment variable: $var";
        }
    }

    // Check file permissions
    $criticalFiles = ['../config/env.php', '../config/db.php'];
    foreach ($criticalFiles as $file) {
        if (!file_exists($file)) {
            $issues[] = "Critical file missing: $file";
        } elseif (!is_readable($file)) {
            $issues[] = "Critical file not readable: $file";
        }
    }

    return [
        'status' => empty($issues) ? 'OK' : 'ERROR',
        'issues' => $issues,
        'critical_vars_set' => count($criticalVars) - count($issues),
        'total_critical_vars' => count($criticalVars)
    ];
}

/**
 * Convert shorthand notation to bytes
 */
function convertToBytes($value) {
    $value = trim($value);
    $last = strtolower($value[strlen($value) - 1]);
    $value = (int)$value;

    switch ($last) {
        case 'g':
            $value *= 1024 * 1024 * 1024;
            break;
        case 'm':
            $value *= 1024 * 1024;
            break;
        case 'k':
            $value *= 1024;
            break;
    }

    return $value;
}
?>
