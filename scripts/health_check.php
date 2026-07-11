<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.
");
}

/**
 * System Health Check - Accessible via Hostinger File Manager
 * Provides self-checks for common failures as required by rules
 */

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../includes/session_manager.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/health_auth.php';

SessionManager::initialize();
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('X-Robots-Tag: noindex, nofollow');

// Restrict access: only admins or requests with a valid token can view health details
$tokenCheck = validateHealthRequestToken(
    EnvLoader::get('HEALTH_PAGE_TOKEN', EnvLoader::get('HEALTH_API_TOKEN', '')),
    ['HTTP_X_HEALTH_TOKEN', 'HTTP_X_HEALTH_CHECK_TOKEN']
);
$providedToken = (string) ($tokenCheck['token'] ?? '');
$expectedToken = EnvLoader::get('HEALTH_PAGE_TOKEN', EnvLoader::get('HEALTH_API_TOKEN', ''));
$isTokenValid = (bool) ($tokenCheck['valid'] ?? false);
$isAdmin = SessionManager::isLoggedIn() && function_exists('isUserAdmin') && isUserAdmin();

if (!empty($tokenCheck['query_token_supplied'])) {
    http_response_code(400);
    echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bad Request</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8f9fa; margin: 0; padding: 40px; }
        .card { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); padding: 24px; }
        h1 { color: #b45309; font-size: 24px; margin-bottom: 12px; }
        p { color: #374151; line-height: 1.5; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Bad Request</h1>
        <p>Health tokens must be supplied in headers, not the query string.</p>
    </div>
</body>
</html>';
    exit;
}

if (!$isAdmin && !$isTokenValid) {
    http_response_code(403);
    echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8f9fa; margin: 0; padding: 40px; }
        .card { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); padding: 24px; }
        h1 { color: #b91c1c; font-size: 24px; margin-bottom: 12px; }
        p { color: #374151; line-height: 1.5; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Access Denied</h1>
        <p>This health report is restricted to administrators. Please sign in with an admin account or provide a valid health token.</p>
    </div>
</body>
</html>';
    exit;
}

// Enable error reporting for debugging
error_reporting(E_ALL);
// Hide errors from users in production/Hostinger
if (!EnvLoader::isDebug()) {
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
}
// Error reporting handled by error_handler.php

$checks = [];
$overall_status = 'healthy';

// Check 1: Database Connection
try {
    require_once __DIR__ . '/../config/db.php';
    $db = getDB();
    if ($db) {
        $stmt = $db->query("SELECT 1");
        $checks[] = ['Database Connection', '✅ PASS', 'Database connection successful'];
    } else {
        $checks[] = ['Database Connection', '❌ FAIL', 'Database connection failed'];
        $overall_status = 'unhealthy';
    }
} catch (Exception $e) {
    $checks[] = ['Database Connection', '❌ FAIL', 'Error: ' . $e->getMessage()];
    $overall_status = 'unhealthy';
}

// Check 2: Required Files
$required_files = [
    __DIR__ . '/../includes/auth.php',
    __DIR__ . '/../includes/session_manager.php',
    __DIR__ . '/../includes/csrf.php',
    __DIR__ . '/../includes/audit_log.php'
];

foreach ($required_files as $file) {
    if (file_exists($file)) {
        $checks[] = [$file, '✅ PASS', 'File exists'];
    } else {
        $checks[] = [$file, '❌ FAIL', 'File missing'];
        $overall_status = 'unhealthy';
    }
}

// Check 3: Required Tables
$required_tables = ['users', 'courses', 'enrollments', 'notifications', 'audit_logs'];
try {
    $db = getDB();
    $stmt = $db->query("SHOW TABLES");
    $existing_tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    foreach ($required_tables as $table) {
        if (in_array($table, $existing_tables)) {
            $checks[] = ["Table: $table", '✅ PASS', 'Table exists'];
        } else {
            $checks[] = ["Table: $table", '❌ FAIL', 'Table missing'];
            $overall_status = 'unhealthy';
        }
    }
} catch (Exception $e) {
    $checks[] = ['Database Tables', '❌ FAIL', 'Error checking tables: ' . $e->getMessage()];
    $overall_status = 'unhealthy';
}

// Check 4: Disk Space (for Hostinger compatibility)
$disk_free = disk_free_space("/");
$disk_total = disk_total_space("/");
$disk_usage_percent = round((($disk_total - $disk_free) / $disk_total) * 100, 1);

if ($disk_free > 100 * 1024 * 1024) { // 100MB free
    $checks[] = ['Disk Space', '✅ PASS', "Free: " . round($disk_free / (1024 * 1024), 1) . "MB (" . $disk_usage_percent . "% used)"];
} else {
    $checks[] = ['Disk Space', '⚠️ WARN', "Low disk space: " . round($disk_free / (1024 * 1024), 1) . "MB free"];
}

// Check 5: PHP Version (require 8.4+)
require_once __DIR__ . '/../includes/php_requirements.php';
$php_version = PHP_VERSION;
$php_ok = edubasic_php_version_ok($php_version);
if ($php_ok) {
    $checks[] = ['PHP Version', '✅ PASS', "PHP $php_version (≥ " . EDUBASIC_MIN_PHP . ")"];
} else {
    $checks[] = ['PHP Version', '❌ FAIL', "PHP $php_version (requires " . EDUBASIC_MIN_PHP . "+; see docs/PHP_8.4_UPGRADE.md)"];
}

// Check 6: Recent Errors
$recent_errors = 0;
if (file_exists(__DIR__ . '/../logs/error.log')) {
    $log_content = file_get_contents(__DIR__ . '/../logs/error.log');
    $lines = explode("\n", $log_content);
    $recent_lines = array_slice($lines, -50); // Check last 50 lines

    foreach ($recent_lines as $line) {
        if (str_contains($line, 'Warning') || str_contains($line, 'Error') || str_contains($line, 'Fatal')) {
            if (!str_contains($line, 'completion_date')) { // Ignore the known completion_date warnings
                $recent_errors++;
            }
        }
    }
}

if ($recent_errors === 0) {
    $checks[] = ['Recent Errors', '✅ PASS', 'No recent errors found'];
} else {
    $checks[] = ['Recent Errors', '⚠️ WARN', "$recent_errors recent errors found (check logs/error.log)"];
}

// Output results
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EM Edu System Health Check</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: #f8f9fa;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .status-healthy {
            background: #d4edda;
            color: #155724;
        }

        .status-unhealthy {
            background: #f8d7da;
            color: #721c24;
        }

        .status-warning {
            background: #fff3cd;
            color: #856404;
        }

        h1,
        h2 {
            color: #333;
        }

        .check-item {
            margin: 10px 0;
            padding: 10px;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
        }

        .check-name {
            font-weight: bold;
        }

        .check-status {
            font-weight: bold;
        }

        .check-details {
            font-size: 0.9em;
            color: #666;
            margin-top: 5px;
        }

        .overall-status {
            text-align: center;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
            font-size: 1.2em;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>EM Edu System Health Check</h1>
        <p><strong>Last checked:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>

        <div class="overall-status status-<?php echo $overall_status; ?>">
            Overall System Status: <?php echo strtoupper($overall_status); ?>
        </div>

        <h2>System Checks</h2>
        <?php foreach ($checks as $check): ?>
            <div class="check-item">
                <div class="check-name"><?php echo htmlspecialchars($check[0], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></div>
                <div class="check-status"><?php echo $check[1]; ?></div>
                <div class="check-details"><?php echo htmlspecialchars($check[2], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></div>
            </div>
        <?php endforeach; ?>

        <h2>Quick Actions</h2>
        <ul>
            <li><strong>Clear Cache:</strong> Delete browser cache or use Ctrl+F5</li>
            <li><strong>Check Logs:</strong> View <code>logs/error.log</code> for detailed errors</li>
            <li><strong>Database:</strong> Run <code>setup_basic_data.php</code> if tables are missing</li>
            <li><strong>Permissions:</strong> Ensure web server can write to <code>logs/</code> and
                <code>uploads/</code> directories</li>
        </ul>

        <p><em>This health check runs automatically and can be accessed at any time to monitor system status.</em></p>
    </div>
</body>

</html>
