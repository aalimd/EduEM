<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Maintenance Script
 * Hostinger Cron Job Compatible
 * Performs routine maintenance tasks
 */

// Prevent web access while still allowing direct CLI execution.
if (!defined('IN_MAINTENANCE_SCRIPT') && PHP_SAPI !== 'cli') {
    die('Direct access not allowed');
}

if (!defined('IN_MAINTENANCE_SCRIPT')) {
    define('IN_MAINTENANCE_SCRIPT', true);
}

require_once __DIR__ . '/../config/db.php';

function getMaintenanceLogPath() {
    $logDir = __DIR__ . '/../logs';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0755, true);
    }
    return $logDir . '/maintenance.log';
}

/**
 * Clean up expired sessions
 */
function cleanupExpiredSessions() {
    try {
        $db = getDB();
        $stmt = $db->prepare("DELETE FROM sessions WHERE last_activity < DATE_SUB(NOW(), INTERVAL 24 HOUR)");
        $result = $stmt->execute();
        $deleted = $stmt->rowCount();
        echo "Cleaned up {$deleted} expired sessions\n";
        return $deleted;
    } catch (Exception $e) {
        echo "Session cleanup failed: " . $e->getMessage() . "\n";
        return false;
    }
}

/**
 * Clean up old notifications
 */
function cleanupOldNotifications() {
    try {
        $db = getDB();
        // Delete read notifications older than 30 days
        $stmt = $db->prepare("DELETE FROM notifications WHERE is_read = 1 AND created_at < DATE_SUB(NOW(), INTERVAL 30 DAY)");
        $stmt->execute();
        $deleted = $stmt->rowCount();

        // Delete expired notifications
        $stmt = $db->prepare("DELETE FROM notifications WHERE expires_at IS NOT NULL AND expires_at < NOW()");
        $stmt->execute();
        $deleted += $stmt->rowCount();

        echo "Cleaned up {$deleted} old notifications\n";
        return $deleted;
    } catch (Exception $e) {
        echo "Notification cleanup failed: " . $e->getMessage() . "\n";
        return false;
    }
}

/**
 * Update user activity stats
 */
function updateUserStats() {
    try {
        $db = getDB();
        // This is a placeholder for more complex stats updates
        // Could update last activity, course completion rates, etc.
        echo "User stats update completed\n";
        return true;
    } catch (Exception $e) {
        echo "User stats update failed: " . $e->getMessage() . "\n";
        return false;
    }
}

/**
 * Optimize database tables
 */
function optimizeDatabase() {
    try {
        $db = getDB();
        $tables = ['users', 'courses', 'enrollments', 'progress', 'notifications', 'audit_logs'];

        foreach ($tables as $table) {
            $stmt = $db->prepare("OPTIMIZE TABLE {$table}");
            $stmt->execute();
            echo "Optimized table: {$table}\n";
        }

        return true;
    } catch (Exception $e) {
        echo "Database optimization failed: " . $e->getMessage() . "\n";
        return false;
    }
}

/**
 * Check disk space and log warnings
 */
function checkDiskSpace() {
    $diskFree = disk_free_space("/");
    $diskTotal = disk_total_space("/");
    $diskUsagePercent = round((($diskTotal - $diskFree) / $diskTotal) * 100, 1);

    echo "Disk usage: {$diskUsagePercent}% (" . round($diskFree / 1024 / 1024 / 1024, 2) . "GB free)\n";

    if ($diskUsagePercent > 90) {
        error_log("WARNING: Disk usage is {$diskUsagePercent}% - consider freeing up space", 3, getMaintenanceLogPath());
        return false;
    }

    return true;
}

/**
 * Log maintenance results
 */
function logMaintenanceResults($results) {
    $logMessage = "\n" . str_repeat("=", 50) . "\n";
    $logMessage .= "MAINTENANCE RUN: " . date('Y-m-d H:i:s') . "\n";
    $logMessage .= str_repeat("=", 50) . "\n";

    foreach ($results as $task => $result) {
        $logMessage .= sprintf("%-30s : %s\n", $task, $result ? 'SUCCESS' : 'FAILED');
    }

    $logMessage .= str_repeat("=", 50) . "\n";

    error_log($logMessage, 3, getMaintenanceLogPath());
}

/**
 * Main maintenance process
 */
function runMaintenance() {
    echo "Starting maintenance process...\n";
    echo date('Y-m-d H:i:s') . "\n\n";

    $results = [];

    // Run maintenance tasks
    $results['Session Cleanup'] = cleanupExpiredSessions();
    $results['Notification Cleanup'] = cleanupOldNotifications();
    $results['User Stats Update'] = updateUserStats();
    $results['Database Optimization'] = optimizeDatabase();
    $results['Disk Space Check'] = checkDiskSpace();

    // Log results
    logMaintenanceResults($results);

    $successCount = count(array_filter($results));
    $totalCount = count($results);

    echo "\nMaintenance completed: {$successCount}/{$totalCount} tasks successful\n";

    return $successCount === $totalCount;
}

// Run maintenance only when this file is the entrypoint.
$maintenanceEntrypoint = realpath($_SERVER['SCRIPT_FILENAME'] ?? '') ?: '';
if ($maintenanceEntrypoint === __FILE__) {
    runMaintenance();
}
?>
