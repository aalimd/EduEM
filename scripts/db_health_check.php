<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.
");
}

/**
 * Database Health Check Script
 * Run this to check database integrity and performance
 * 
 * Usage: php scripts/db_health_check.php
 */

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../config/db.php';

echo "===========================================\n";
echo "DATABASE HEALTH CHECK\n";
echo "===========================================\n\n";

try {
    $db = getDB();

    // 1. Connection Test
    echo "✓ Database connection: OK\n";

    // 2. Check required tables exist
    echo "\n--- Checking Required Tables ---\n";
    $requiredTables = [
        'users',
        'courses',
        'enrollments',
        'progress',
        'notifications',
        'audit_logs',
        'certificates_issued',
        'subscription_plans',
        'user_subscriptions',
        'system_settings'
    ];

    $stmt = $db->query("SHOW TABLES");
    $existingTables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    foreach ($requiredTables as $table) {
        if (in_array($table, $existingTables)) {
            echo "✓ Table '$table' exists\n";
        } else {
            echo "✗ Table '$table' MISSING!\n";
        }
    }

    // 3. Check for orphaned records
    echo "\n--- Checking for Orphaned Records ---\n";

    // Orphaned enrollments
    $stmt = $db->query("
        SELECT COUNT(*) as count 
        FROM enrollments e
        LEFT JOIN courses c ON e.course_id = c.id
        WHERE c.id IS NULL
    ");
    $orphanedEnrollments = (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['count'] ?? null);
    echo ($orphanedEnrollments == 0 ? "✓" : "✗") . " Orphaned enrollments: $orphanedEnrollments\n";

    // Orphaned progress
    $stmt = $db->query("
        SELECT COUNT(*) as count 
        FROM progress p
        LEFT JOIN enrollments e ON p.enrollment_id = e.id
        WHERE e.id IS NULL AND p.enrollment_id IS NOT NULL
    ");
    $orphanedProgress = (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['count'] ?? null);
    echo ($orphanedProgress == 0 ? "✓" : "✗") . " Orphaned progress records: $orphanedProgress\n";

    // 4. Check index coverage
    echo "\n--- Checking Index Coverage ---\n";

    $criticalIndexes = [
        ['table' => 'enrollments', 'column' => 'student_id'],
        ['table' => 'enrollments', 'column' => 'course_id'],
        ['table' => 'notifications', 'column' => 'user_id'],
        ['table' => 'audit_logs', 'column' => 'user_id'],
        ['table' => 'progress', 'column' => 'enrollment_id'],
    ];

    foreach ($criticalIndexes as $index) {
        $stmt = $db->prepare("
            SELECT COUNT(*) as count
            FROM INFORMATION_SCHEMA.STATISTICS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = ?
              AND COLUMN_NAME = ?
        ");
        $stmt->execute([$index['table'], $index['column']]);
        $hasIndex = (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['count'] ?? null) > 0;

        echo ($hasIndex ? "✓" : "✗") . " Index on {$index['table']}.{$index['column']}\n";
    }

    // 5. Check data statistics
    echo "\n--- Data Statistics ---\n";

    $stats = [
        'Total Users' => "SELECT COUNT(*) FROM users",
        'Active Students' => "SELECT COUNT(*) FROM users WHERE role = 'student' AND is_active = 1",
        'Total Courses' => "SELECT COUNT(*) FROM courses",
        'Active Courses' => "SELECT COUNT(*) FROM courses WHERE is_active = 1",
        'Total Enrollments' => "SELECT COUNT(*) FROM enrollments",
        'Completed Courses' => "SELECT COUNT(*) FROM enrollments WHERE completion_status = 'completed'",
        'Certificates Issued' => "SELECT COUNT(*) FROM certificates_issued",
        'Unread Notifications' => "SELECT COUNT(*) FROM notifications WHERE is_read = 0",
    ];

    foreach ($stats as $label => $query) {
        $stmt = $db->query($query);
        $count = $stmt->fetchColumn();
        echo "  $label: " . number_format($count) . "\n";
    }

    // 6. Check table sizes
    echo "\n--- Table Sizes ---\n";

    $stmt = $db->query("
        SELECT 
            TABLE_NAME,
            ROUND(((DATA_LENGTH + INDEX_LENGTH) / 1024 / 1024), 2) AS 'Size_MB',
            TABLE_ROWS
        FROM INFORMATION_SCHEMA.TABLES
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_TYPE = 'BASE TABLE'
        ORDER BY (DATA_LENGTH + INDEX_LENGTH) DESC
        LIMIT 10
    ");

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        printf(
            "  %-30s %8.2f MB  %10s rows\n",
            $row['TABLE_NAME'],
            $row['Size_MB'],
            number_format($row['TABLE_ROWS'])
        );
    }

    // 7. Check for potential issues
    echo "\n--- Potential Issues ---\n";

    // Duplicate enrollments
    $stmt = $db->query("
        SELECT COUNT(*) as count
        FROM (
            SELECT student_id, course_id, COUNT(*) as dup_count
            FROM enrollments
            GROUP BY student_id, course_id
            HAVING dup_count > 1
        ) as duplicates
    ");
    $duplicateEnrollments = (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['count'] ?? null);
    echo ($duplicateEnrollments == 0 ? "✓" : "⚠") . " Duplicate enrollments: $duplicateEnrollments\n";

    // Expired notifications not cleaned
    $stmt = $db->query("
        SELECT COUNT(*) as count
        FROM notifications
        WHERE expires_at IS NOT NULL AND expires_at < NOW()
    ");
    $expiredNotifications = (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['count'] ?? null);
    echo ($expiredNotifications == 0 ? "✓" : "⚠") . " Expired notifications: $expiredNotifications\n";

    // Old audit logs
    $stmt = $db->query("
        SELECT COUNT(*) as count
        FROM audit_logs
        WHERE created_at < DATE_SUB(NOW(), INTERVAL 90 DAY)
    ");
    $oldAuditLogs = (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['count'] ?? null);
    echo ($oldAuditLogs == 0 ? "✓" : "⚠") . " Old audit logs (>90 days): $oldAuditLogs\n";

    // 8. Performance recommendations
    echo "\n--- Recommendations ---\n";

    if ($orphanedEnrollments > 0) {
        echo "⚠ Clean up orphaned enrollments\n";
    }
    if ($orphanedProgress > 0) {
        echo "⚠ Clean up orphaned progress records\n";
    }
    if ($duplicateEnrollments > 0) {
        echo "⚠ Remove duplicate enrollments\n";
    }
    if ($expiredNotifications > 0) {
        echo "⚠ Run notification cleanup\n";
    }
    if ($oldAuditLogs > 100) {
        echo "⚠ Archive or delete old audit logs\n";
    }

    echo "\n===========================================\n";
    echo "HEALTH CHECK COMPLETE\n";
    echo "===========================================\n";

} catch (Exception $e) {
    echo "\n✗ ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
