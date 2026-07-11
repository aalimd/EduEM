<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Subscription;

/**
 * Subscription plan catalog reads.
 * Owns getSubscriptionPlans / getSubscriptionPlan logic.
 */
final class Plans
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function list(bool $activeOnly = true, bool $includeUpcoming = false): array
    {
        try {
            $db = self::pdo();
            if ($db === null) {
                return [];
            }
            $dateSql = Schema::planDateWindowSql($db, '', $includeUpcoming);
            if ($activeOnly) {
                $stmt = $db->prepare("
                    SELECT * FROM subscription_plans
                    WHERE is_active = 1
                    {$dateSql}
                    ORDER BY sort_order, price
                ");
                $stmt->execute();
            } else {
                $stmt = $db->prepare('SELECT * FROM subscription_plans ORDER BY sort_order, price');
                $stmt->execute();
            }
            $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            return is_array($rows) ? array_values($rows) : [];
        } catch (\Throwable $e) {
            error_log('Error getting subscription plans: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function find(int $planId, bool $activeOnly = true): ?array
    {
        try {
            $db = self::pdo();
            if ($db === null || $planId <= 0) {
                return null;
            }
            if ($activeOnly) {
                $dateSql = Schema::planDateWindowSql($db);
                $stmt = $db->prepare("
                    SELECT * FROM subscription_plans
                    WHERE id = ?
                    AND is_active = 1
                    {$dateSql}
                ");
                $stmt->execute([$planId]);
            } else {
                $stmt = $db->prepare('SELECT * FROM subscription_plans WHERE id = ?');
                $stmt->execute([$planId]);
            }
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            return is_array($row) ? $row : null;
        } catch (\Throwable $e) {
            error_log('Error getting subscription plan: ' . $e->getMessage());
            return null;
        }
    }

    private static function pdo(): ?\PDO
    {
        if (!function_exists('getDB')) {
            $path = dirname(__DIR__, 2) . '/config/db.php';
            if (is_file($path)) {
                require_once $path;
            }
        }
        if (!function_exists('getDB')) {
            return null;
        }
        $db = getDB();
        return $db instanceof \PDO ? $db : null;
    }
}
