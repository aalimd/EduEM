<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);



if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

require_once __DIR__ . '/../../config/db.php';

function planDateWindowSql(string $alias = ''): string
{
    $prefix = $alias !== '' ? $alias . '.' : '';
    return " AND ({$prefix}start_date IS NULL OR {$prefix}start_date = '0000-00-00' OR {$prefix}start_date <= CURDATE())
             AND ({$prefix}end_date IS NULL OR {$prefix}end_date = '0000-00-00' OR {$prefix}end_date >= CURDATE())";
}

function getPaidSubscriptionStatus(PDO $db): string
{
    $stmt = $db->query("SHOW COLUMNS FROM user_subscriptions LIKE 'payment_status'");
    $column = $stmt ? ($stmt->fetch(PDO::FETCH_ASSOC) ?: []) : [];
    $type = (string) ($column['Type'] ?? '');

    if ($type !== '' && preg_match_all("/'([^']+)'/", $type, $matches) && !empty($matches[1])) {
        foreach (['completed', 'paid'] as $preferred) {
            if (in_array($preferred, $matches[1], true)) {
                return $preferred;
            }
        }
        return (string) $matches[1][0];
    }

    return 'completed';
}

function findActiveFreeFallbackPlan(PDO $db): ?array
{
    $stmt = $db->query("
        SELECT id, name, duration_days, price, currency
        FROM subscription_plans
        WHERE is_active = 1
          AND price <= 0
          " . planDateWindowSql() . "
        ORDER BY sort_order ASC, id ASC
        LIMIT 1
    ");

    $row = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : false;
    return $row ?: null;
}

function findCurrentDefaultPlan(PDO $db): array
{
    $defaultPlanId = (int) $db->query("
        SELECT CAST(setting_value AS UNSIGNED)
        FROM system_settings
        WHERE setting_key = 'default_subscription_plan'
        LIMIT 1
    ")->fetchColumn();

    $stmt = $db->prepare("
        SELECT id, name, duration_days, price, currency, is_active, start_date, end_date
        FROM subscription_plans
        WHERE id = ?
        LIMIT 1
    ");
    $stmt->execute([$defaultPlanId]);
    $plan = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;

    $isValid = false;
    if ($plan) {
        $activeStmt = $db->prepare("
            SELECT id
            FROM subscription_plans
            WHERE id = ?
              AND is_active = 1
              " . planDateWindowSql() . "
            LIMIT 1
        ");
        $activeStmt->execute([$defaultPlanId]);
        $isValid = (bool) $activeStmt->fetchColumn();
    }

    return [
        'plan_id' => $defaultPlanId,
        'plan' => $plan,
        'is_valid' => $isValid,
    ];
}

function findAffectedFreeSubscriptions(PDO $db, int $targetPlanId): array
{
    $stmt = $db->prepare("
        SELECT
            us.id AS subscription_id,
            us.user_id,
            us.plan_id AS source_plan_id,
            us.start_date,
            us.end_date,
            u.username,
            u.email,
            u.current_plan_id,
            sp.name AS source_plan_name,
            sp.price AS source_plan_price,
            sp.is_active AS source_plan_active,
            sp.end_date AS source_plan_end_date
        FROM user_subscriptions us
        JOIN users u ON u.id = us.user_id
        JOIN subscription_plans sp ON sp.id = us.plan_id
        LEFT JOIN payment_transactions pt ON pt.subscription_id = us.id
        WHERE us.status = 'active'
          AND us.end_date >= CURDATE()
          AND u.current_plan_id = us.plan_id
          AND COALESCE(sp.price, 0) <= 0
          AND pt.id IS NULL
          AND (
                sp.is_active = 0
                OR (sp.end_date IS NOT NULL AND sp.end_date <> '0000-00-00' AND sp.end_date < CURDATE())
              )
          AND NOT EXISTS (
                SELECT 1
                FROM user_subscriptions active_target
                WHERE active_target.user_id = us.user_id
                  AND active_target.plan_id = ?
                  AND active_target.status = 'active'
                  AND active_target.end_date >= CURDATE()
          )
        ORDER BY us.user_id, us.id
    ");
    $stmt->execute([$targetPlanId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function formatSummary(array $data): string
{
    return json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . PHP_EOL;
}

$apply = in_array('--apply', $argv, true);
$db = getDB();
if (!$db instanceof PDO) {
    fwrite(STDERR, "Database connection failed.\n");
    exit(1);
}

$fallbackPlan = findActiveFreeFallbackPlan($db);
if (!$fallbackPlan) {
    fwrite(STDERR, "No active free fallback plan is available.\n");
    exit(1);
}

$defaultPlan = findCurrentDefaultPlan($db);
$affected = findAffectedFreeSubscriptions($db, (int) $fallbackPlan['id']);
$paidStatus = getPaidSubscriptionStatus($db);

$summary = [
    'mode' => $apply ? 'apply' : 'dry-run',
    'fallback_plan' => $fallbackPlan,
    'default_plan' => $defaultPlan,
    'affected_active_free_subscriptions' => $affected,
    'paid_status_value' => $paidStatus,
];

if (!$apply) {
    echo formatSummary($summary);
    exit(0);
}

try {
    $db->beginTransaction();

    if (!($defaultPlan['is_valid'] ?? false)) {
        $stmt = $db->prepare("
            UPDATE system_settings
            SET setting_value = ?
            WHERE setting_key = 'default_subscription_plan'
        ");
        $stmt->execute([(string) ($fallbackPlan['id'] ?? 0)]);
    }

    $durationDays = (int) ($fallbackPlan['duration_days'] ?? 0);
    if ($durationDays <= 0) {
        $durationDays = 30;
    }
    $startDate = date('Y-m-d');
    $endDate = date('Y-m-d', strtotime($startDate . ' + ' . $durationDays . ' days'));

    $expireStmt = $db->prepare("
        UPDATE user_subscriptions
        SET status = 'expired',
            end_date = CASE
                WHEN end_date > CURDATE() THEN CURDATE()
                ELSE end_date
            END,
            updated_at = NOW()
        WHERE id = ?
    ");
    $insertStmt = $db->prepare("
        INSERT INTO user_subscriptions (user_id, plan_id, start_date, end_date, status, payment_status, created_at, updated_at)
        VALUES (?, ?, ?, ?, 'active', ?, NOW(), NOW())
    ");
    $updateUserStmt = $db->prepare("
        UPDATE users
        SET current_plan_id = ?,
            subscription_status = 'active',
            subscription_end_date = ?
        WHERE id = ?
    ");

    $migrated = [];
    foreach ($affected as $row) {
        $expireStmt->execute([(int) $row['subscription_id']]);
        $insertStmt->execute([
            (int) $row['user_id'],
            (int) $fallbackPlan['id'],
            $startDate,
            $endDate,
            $paidStatus,
        ]);
        $updateUserStmt->execute([
            (int) $fallbackPlan['id'],
            $endDate,
            (int) $row['user_id'],
        ]);

        $migrated[] = [
            'user_id' => (int) $row['user_id'],
            'from_subscription_id' => (int) $row['subscription_id'],
            'to_plan_id' => (int) $fallbackPlan['id'],
            'new_end_date' => $endDate,
        ];
    }

    $db->commit();

    echo formatSummary([
        'mode' => 'apply',
        'default_plan_updated_to' => (int) ($fallbackPlan['id'] ?? 0),
        'migrated_subscriptions' => $migrated,
    ]);
    exit(0);
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    fwrite(STDERR, "Repair failed: " . $e->getMessage() . PHP_EOL);
    exit(1);
}
