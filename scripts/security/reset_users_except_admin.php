<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);



if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

require_once __DIR__ . '/../../config/db.php';

function emit(array $payload): void
{
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . PHP_EOL;
}

function fetchCount(PDO $db, string $sql, array $params = []): int
{
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return (int) $stmt->fetchColumn();
}

function fetchAutoIncrement(PDO $db, string $table): ?int
{
    $stmt = $db->prepare("
        SELECT AUTO_INCREMENT
        FROM information_schema.TABLES
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = ?
        LIMIT 1
    ");
    $stmt->execute([$table]);
    $value = $stmt->fetchColumn();
    return $value !== false ? (int) $value : null;
}

function snapshot(PDO $db): array
{
    $nonAdminUsers = $db->query("
        SELECT id, username, email, role
        FROM users
        WHERE id <> 1
        ORDER BY id
    ")->fetchAll(PDO::FETCH_ASSOC);

    $manualTables = [
        'audit_logs_non_admin' => "SELECT COUNT(*) FROM audit_logs WHERE user_id IS NULL OR user_id <> 1",
        'idempotency_keys_non_admin' => "SELECT COUNT(*) FROM idempotency_keys WHERE user_id IS NOT NULL AND user_id <> 1",
        'pending_registrations_all' => "SELECT COUNT(*) FROM pending_registrations",
        'user_acknowledgements_non_admin' => "SELECT COUNT(*) FROM user_acknowledgements WHERE user_id <> 1",
        'user_activation_logs_non_admin' => "SELECT COUNT(*) FROM user_activation_logs WHERE user_id <> 1 OR (performed_by IS NOT NULL AND performed_by <> 1)",
        'user_subscriptions_non_admin' => "SELECT COUNT(*) FROM user_subscriptions WHERE user_id <> 1",
    ];

    $dependentTables = [
        'certificates_issued_non_admin' => "SELECT COUNT(*) FROM certificates_issued WHERE user_id <> 1",
        'course_files_non_admin' => "SELECT COUNT(*) FROM course_files WHERE uploaded_by <> 1",
        'course_permissions_non_admin' => "SELECT COUNT(*) FROM course_permissions WHERE user_id <> 1",
        'courses_non_admin_instructor' => "SELECT COUNT(*) FROM courses WHERE instructor_id IS NOT NULL AND instructor_id <> 1",
        'course_revisions_non_admin' => "SELECT COUNT(*) FROM course_revisions WHERE created_by IS NOT NULL AND created_by <> 1",
        'enrollments_non_admin' => "SELECT COUNT(*) FROM enrollments WHERE student_id <> 1",
        'forum_posts_non_admin' => "SELECT COUNT(*) FROM forum_posts WHERE user_id <> 1",
        'forum_replies_non_admin' => "SELECT COUNT(*) FROM forum_replies WHERE user_id <> 1",
        'gdpr_requests_non_admin_user' => "SELECT COUNT(*) FROM gdpr_requests WHERE user_id <> 1",
        'gdpr_requests_non_admin_processor' => "SELECT COUNT(*) FROM gdpr_requests WHERE processed_by IS NOT NULL AND processed_by <> 1",
        'mentor_assignments_non_admin' => "SELECT COUNT(*) FROM mentor_assignments WHERE mentor_id <> 1 OR student_id <> 1",
        'messages_non_admin' => "SELECT COUNT(*) FROM messages WHERE sender_id <> 1 OR receiver_id <> 1",
        'notifications_non_admin' => "SELECT COUNT(*) FROM notifications WHERE user_id <> 1",
        'password_resets_non_admin' => "SELECT COUNT(*) FROM password_resets WHERE user_id <> 1",
        'payments_non_admin' => "SELECT COUNT(*) FROM payments WHERE user_id <> 1",
        'payment_transactions_non_admin' => "SELECT COUNT(*) FROM payment_transactions WHERE user_id <> 1",
        'progress_non_admin' => "SELECT COUNT(*) FROM progress WHERE student_id IS NOT NULL AND student_id <> 1",
        'sessions_non_admin' => "SELECT COUNT(*) FROM sessions WHERE user_id <> 1",
        'student_assessment_attempts_non_admin' => "SELECT COUNT(*) FROM student_assessment_attempts WHERE user_id <> 1",
    ];

    $counts = [];
    foreach (array_merge($manualTables, $dependentTables) as $label => $sql) {
        $counts[$label] = fetchCount($db, $sql);
    }

    return [
        'admin_user' => $db->query("SELECT id, username, email, role FROM users WHERE id = 1 LIMIT 1")->fetch(PDO::FETCH_ASSOC),
        'non_admin_users' => $nonAdminUsers,
        'counts' => $counts,
        'users_auto_increment' => fetchAutoIncrement($db, 'users'),
    ];
}

$apply = in_array('--apply', $argv, true);
$db = getDB();
if (!$db instanceof PDO) {
    fwrite(STDERR, "Database connection failed.\n");
    exit(1);
}

$admin = $db->query("SELECT id, role FROM users WHERE id = 1 LIMIT 1")->fetch(PDO::FETCH_ASSOC);
if (!$admin || strtolower((string) ($admin['role'] ?? '')) !== 'admin') {
    fwrite(STDERR, "Admin user #1 is missing or is not an admin.\n");
    exit(1);
}

$before = snapshot($db);
if (!$apply) {
    emit([
        'mode' => 'dry-run',
        'before' => $before,
    ]);
    exit(0);
}

try {
    $db->beginTransaction();

    $deleteStatements = [
        "DELETE FROM audit_logs WHERE user_id IS NULL OR user_id <> 1",
        "DELETE FROM idempotency_keys WHERE user_id IS NOT NULL AND user_id <> 1",
        "DELETE FROM pending_registrations",
        "DELETE FROM user_acknowledgements WHERE user_id <> 1",
        "DELETE FROM user_activation_logs WHERE user_id <> 1 OR (performed_by IS NOT NULL AND performed_by <> 1)",
        "DELETE FROM user_subscriptions WHERE user_id <> 1",
        "DELETE FROM users WHERE id <> 1",
    ];

    foreach ($deleteStatements as $sql) {
        $db->exec($sql);
    }

    $db->commit();

    $db->exec("ALTER TABLE users AUTO_INCREMENT = 2");

    emit([
        'mode' => 'apply',
        'before' => $before,
        'after' => snapshot($db),
    ]);
    exit(0);
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    fwrite(STDERR, "Reset failed: " . $e->getMessage() . PHP_EOL);
    exit(1);
}
