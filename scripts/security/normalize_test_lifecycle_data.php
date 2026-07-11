<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);



if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

require_once __DIR__ . '/../../config/db.php';

function jsonOut(array $payload): void
{
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . PHP_EOL;
}

function getLifecycleRows(PDO $db): array
{
    $expiredPendingRegistrations = $db->query("
        SELECT id, username, email, plan_id, verification_expires_at, created_at
        FROM pending_registrations
        WHERE verification_expires_at < NOW()
        ORDER BY id
    ")->fetchAll(PDO::FETCH_ASSOC);

    $expiredPasswordResets = $db->query("
        SELECT id, user_id, token, expires_at, used, created_at
        FROM password_resets
        WHERE used = 0
          AND expires_at < NOW()
        ORDER BY id
    ")->fetchAll(PDO::FETCH_ASSOC);

    $blankActivationLogs = $db->query("
        SELECT id, user_id, action, performed_by, notes, created_at
        FROM user_activation_logs
        WHERE action IS NULL OR action = ''
        ORDER BY id
    ")->fetchAll(PDO::FETCH_ASSOC);

    $studentsToNormalize = $db->query("
        SELECT
            u.id,
            u.username,
            u.email,
            u.email_verified,
            u.admin_approved,
            u.is_active,
            u.subscription_status,
            u.current_plan_id,
            u.subscription_end_date
        FROM users u
        LEFT JOIN user_subscriptions active_us
            ON active_us.user_id = u.id
           AND active_us.status = 'active'
           AND active_us.end_date >= CURDATE()
        WHERE u.role = 'student'
          AND active_us.id IS NULL
          AND (
                u.admin_approved = 1
                OR u.is_active = 1
                OR u.current_plan_id IS NOT NULL
                OR u.subscription_status <> 'none'
              )
        ORDER BY u.id
    ")->fetchAll(PDO::FETCH_ASSOC);

    $staleCompletedPaymentLinks = $db->query("
        SELECT
            pt.id,
            pt.user_id,
            pt.plan_id,
            pt.subscription_id,
            pt.amount,
            pt.status,
            us.status AS linked_subscription_status
        FROM payment_transactions pt
        LEFT JOIN user_subscriptions us ON us.id = pt.subscription_id
        WHERE pt.status = 'completed'
          AND pt.subscription_id IS NOT NULL
          AND (us.id IS NULL OR us.status <> 'active')
        ORDER BY pt.id
    ")->fetchAll(PDO::FETCH_ASSOC);

    $plansWithBlankLevel = $db->query("
        SELECT id, name, price, level
        FROM subscription_plans
        WHERE level IS NULL OR level = ''
        ORDER BY id
    ")->fetchAll(PDO::FETCH_ASSOC);

    return [
        'expired_pending_registrations' => $expiredPendingRegistrations,
        'expired_unused_password_resets' => $expiredPasswordResets,
        'blank_activation_logs' => $blankActivationLogs,
        'students_to_normalize' => $studentsToNormalize,
        'stale_completed_payment_links' => $staleCompletedPaymentLinks,
        'plans_with_blank_level' => $plansWithBlankLevel,
    ];
}

function inferPlanLevel(array $plan): string
{
    $price = (float) ($plan['price'] ?? 0);
    if ($price <= 0) {
        return 'basic';
    }

    return 'premium';
}

$apply = in_array('--apply', $argv, true);
$db = getDB();
if (!$db instanceof PDO) {
    fwrite(STDERR, "Database connection failed.\n");
    exit(1);
}

$snapshot = getLifecycleRows($db);

if (!$apply) {
    jsonOut([
        'mode' => 'dry-run',
        'snapshot' => $snapshot,
    ]);
    exit(0);
}

try {
    $db->beginTransaction();

    $deletedPendingRegistrations = [];
    if (!empty($snapshot['expired_pending_registrations'])) {
        $stmt = $db->prepare("DELETE FROM pending_registrations WHERE id = ?");
        foreach ($snapshot['expired_pending_registrations'] as $row) {
            $stmt->execute([(int) $row['id']]);
            $deletedPendingRegistrations[] = (int) $row['id'];
        }
    }

    $deletedPasswordResets = [];
    if (!empty($snapshot['expired_unused_password_resets'])) {
        $stmt = $db->prepare("DELETE FROM password_resets WHERE id = ?");
        foreach ($snapshot['expired_unused_password_resets'] as $row) {
            $stmt->execute([(int) $row['id']]);
            $deletedPasswordResets[] = (int) $row['id'];
        }
    }

    $deletedActivationLogs = [];
    if (!empty($snapshot['blank_activation_logs'])) {
        $stmt = $db->prepare("DELETE FROM user_activation_logs WHERE id = ?");
        foreach ($snapshot['blank_activation_logs'] as $row) {
            $stmt->execute([(int) $row['id']]);
            $deletedActivationLogs[] = (int) $row['id'];
        }
    }

    $normalizedStudents = [];
    if (!empty($snapshot['students_to_normalize'])) {
        $stmt = $db->prepare("
            UPDATE users
            SET admin_approved = 0,
                is_active = 0,
                subscription_status = 'none',
                current_plan_id = NULL,
                subscription_end_date = NULL
            WHERE id = ?
        ");
        foreach ($snapshot['students_to_normalize'] as $row) {
            $stmt->execute([(int) $row['id']]);
            $normalizedStudents[] = [
                'id' => (int) $row['id'],
                'username' => (string) ($row['username'] ?? ''),
                'email' => (string) ($row['email'] ?? ''),
            ];
        }
    }

    $nulledPaymentLinks = [];
    if (!empty($snapshot['stale_completed_payment_links'])) {
        $stmt = $db->prepare("UPDATE payment_transactions SET subscription_id = NULL WHERE id = ?");
        foreach ($snapshot['stale_completed_payment_links'] as $row) {
            $stmt->execute([(int) $row['id']]);
            $nulledPaymentLinks[] = [
                'payment_id' => (int) $row['id'],
                'old_subscription_id' => (int) $row['subscription_id'],
            ];
        }
    }

    $updatedPlanLevels = [];
    if (!empty($snapshot['plans_with_blank_level'])) {
        $stmt = $db->prepare("UPDATE subscription_plans SET level = ? WHERE id = ?");
        foreach ($snapshot['plans_with_blank_level'] as $row) {
            $level = inferPlanLevel($row);
            $stmt->execute([$level, (int) $row['id']]);
            $updatedPlanLevels[] = [
                'plan_id' => (int) $row['id'],
                'level' => $level,
            ];
        }
    }

    $db->commit();

    jsonOut([
        'mode' => 'apply',
        'deleted_pending_registrations' => $deletedPendingRegistrations,
        'deleted_password_resets' => $deletedPasswordResets,
        'deleted_blank_activation_logs' => $deletedActivationLogs,
        'normalized_students' => $normalizedStudents,
        'nulled_completed_payment_links' => $nulledPaymentLinks,
        'updated_plan_levels' => $updatedPlanLevels,
    ]);
    exit(0);
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    fwrite(STDERR, "Normalization failed: " . $e->getMessage() . PHP_EOL);
    exit(1);
}
