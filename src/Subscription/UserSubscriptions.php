<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Subscription;

/**
 * User subscription CRUD + reads.
 * Owns create/assign/cancel/current/history/stats + payment method probe.
 */
final class UserSubscriptions
{
    public static function current(int $userId): ?array
    {
        $userId = (int) $userId;
        if ($userId <= 0) {
            return null;
        }

        try {
            $db = self::pdo();
            if ($db === null) {
                return null;
            }
            $dateSql = Schema::planDateWindowSql($db, 'sp');
            $stmt = $db->prepare("
                SELECT us.*, sp.name as plan_name, sp.level
                FROM user_subscriptions us
                JOIN subscription_plans sp ON us.plan_id = sp.id
                WHERE us.user_id = ? AND us.status = 'active' AND us.end_date >= CURDATE()
                AND sp.is_active = 1
                {$dateSql}
                ORDER BY us.end_date DESC LIMIT 1
            ");
            $stmt->execute([$userId]);
            $subscription = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
            if ($subscription) {
                return is_array($subscription) ? $subscription : null;
            }

            $dateSql = Schema::planDateWindowSql($db, 'sp');
            // Second pass: find active subscriptions that may need date repair (never initialized)
            $stmt = $db->prepare("
                SELECT us.*, sp.name as plan_name, sp.level, sp.duration_days
                FROM user_subscriptions us
                JOIN subscription_plans sp ON us.plan_id = sp.id
                WHERE us.user_id = ? AND us.status = 'active'
                AND sp.is_active = 1
                {$dateSql}
                ORDER BY COALESCE(us.end_date, '0000-00-00') DESC, us.created_at DESC, us.id DESC
                LIMIT 1
            ");
            $stmt->execute([$userId]);
            $subscription = $stmt->fetch(\PDO::FETCH_ASSOC);
            if ($subscription) {
                $today = date('Y-m-d');
                $endDate = $subscription['end_date'] ?? null;

                // If end_date exists and is in the past, this subscription is genuinely expired — mark it so
                if (!empty($endDate) && $endDate !== '0000-00-00' && strtotime($endDate) < strtotime($today)) {
                    $stmt = $db->prepare("UPDATE user_subscriptions SET status = 'expired', updated_at = NOW() WHERE id = ?");
                    $stmt->execute([$subscription['id']]);
                    // Fall through to check users table below
                } else {
                    // Only repair if end_date was never set (NULL or 0000-00-00)
                    $needsDateRepair = empty($endDate) || $endDate === '0000-00-00';

                    if ($needsDateRepair) {
                        $startDate = $subscription['start_date'] ?? null;
                        $createdAt = $subscription['created_at'] ?? null;
                        $durationDays = (int) ($subscription['duration_days'] ?? 0);

                        if (empty($startDate) || $startDate === '0000-00-00') {
                            $startDate = $createdAt ? date('Y-m-d', strtotime($createdAt)) : $today;
                        }

                        if ($durationDays <= 0) {
                            $durationDays = 30;
                        }

                        $endDate = date('Y-m-d', strtotime($startDate . ' + ' . $durationDays . ' days'));

                        try {
                            $db->beginTransaction();

                            $stmt = $db->prepare("UPDATE user_subscriptions SET start_date = ?, end_date = ?, status = 'active', updated_at = NOW() WHERE id = ?");
                            $stmt->execute([$startDate, $endDate, $subscription['id']]);

                            // Expire any other active subscriptions for this user
                            $stmt = $db->prepare("UPDATE user_subscriptions SET status = 'expired', updated_at = NOW() WHERE user_id = ? AND status = 'active' AND id <> ?");
                            $stmt->execute([$userId, $subscription['id']]);

                            $stmt = $db->prepare("UPDATE users SET subscription_status = 'active', current_plan_id = ?, subscription_end_date = ? WHERE id = ?");
                            $stmt->execute([(int) $subscription['plan_id'], $endDate, $userId]);

                            $db->commit();
                        } catch (\Throwable $e) {
                            if ($db->inTransaction()) {
                                $db->rollBack();
                            }
                            throw $e;
                        }

                        $dateSql = Schema::planDateWindowSql($db, 'sp');
                        $stmt = $db->prepare("
                        SELECT us.*, sp.name as plan_name, sp.level
                        FROM user_subscriptions us
                        JOIN subscription_plans sp ON us.plan_id = sp.id
                        WHERE us.id = ?
                        AND sp.is_active = 1
                        {$dateSql}
                        LIMIT 1
                    ");
                        $stmt->execute([$subscription['id']]);
                        return (($__row = $stmt->fetch(\PDO::FETCH_ASSOC)) && is_array($__row)) ? $__row : null;
                    } // end needsDateRepair

                    // Dates are set and valid, return the subscription directly
                    return is_array($subscription) ? $subscription : null;
                } // end else (not expired)
            } // end if subscription found

            $stmt = $db->prepare("SELECT subscription_status, current_plan_id FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $userRow = $stmt->fetch(\PDO::FETCH_ASSOC);
            if (!$userRow || ($userRow['subscription_status'] ?? '') !== 'active') {
                return null;
            }

            $planId = (int) ($userRow['current_plan_id'] ?? 0);
            if ($planId <= 0) {
                return null;
            }

            $dateSql = Schema::planDateWindowSql($db);
            $stmt = $db->prepare("
                SELECT id, name, price, duration_days, is_active
                FROM subscription_plans
                WHERE id = ?
                AND is_active = 1
                {$dateSql}
            ");
            $stmt->execute([$planId]);
            $plan = $stmt->fetch(\PDO::FETCH_ASSOC);
            if (!$plan) {
                return null;
            }

            $planPrice = (float) ($plan['price'] ?? 0);
            if ($planPrice <= 0) {
                // Check if user already has an active subscription for this plan to prevent duplicates
                $stmt = $db->prepare("SELECT id FROM user_subscriptions WHERE user_id = ? AND plan_id = ? AND status = 'active' AND end_date >= CURDATE() LIMIT 1");
                $stmt->execute([$userId, $planId]);
                if ($stmt->fetch()) {
                    // Already has an active subscription for this plan
                    $stmt = $db->prepare("
                        SELECT us.*, sp.name as plan_name, sp.level
                        FROM user_subscriptions us
                        JOIN subscription_plans sp ON us.plan_id = sp.id
                        WHERE us.user_id = ? AND us.plan_id = ? AND us.status = 'active' AND us.end_date >= CURDATE()
                        ORDER BY us.end_date DESC LIMIT 1
                    ");
                    $stmt->execute([$userId, $planId]);
                    return (($__row = $stmt->fetch(\PDO::FETCH_ASSOC)) && is_array($__row)) ? $__row : null;
                }

                if (self::create($userId, $planId, PaymentStatus::paidValueForDb($db))) {
                    $stmt = $db->prepare("
                        SELECT us.*, sp.name as plan_name, sp.level
                        FROM user_subscriptions us
                        JOIN subscription_plans sp ON us.plan_id = sp.id
                        WHERE us.user_id = ? AND us.status = 'active' AND us.end_date >= CURDATE()
                        ORDER BY us.end_date DESC LIMIT 1
                    ");
                    $stmt->execute([$userId]);
                    return (($__row = $stmt->fetch(\PDO::FETCH_ASSOC)) && is_array($__row)) ? $__row : null;
                }
                return null;
            }

            $stmt = $db->prepare("
                SELECT id
                FROM payment_transactions
                WHERE user_id = ? AND status = 'completed'
                AND (subscription_id IS NOT NULL OR description LIKE ?)
                AND amount >= ?
                ORDER BY created_at DESC
                LIMIT 1
            ");
            $stmt->execute([$userId, '%' . ($plan['name'] ?? '') . '%', $planPrice]);
            $transactionId = $stmt->fetchColumn();

            if ($transactionId && self::create($userId, $planId, PaymentStatus::paidValueForDb($db))) {
                $stmt = $db->prepare("
                    SELECT us.*, sp.name as plan_name, sp.level
                    FROM user_subscriptions us
                    JOIN subscription_plans sp ON us.plan_id = sp.id
                    WHERE us.user_id = ? AND us.status = 'active' AND us.end_date >= CURDATE()
                    ORDER BY us.end_date DESC LIMIT 1
                ");
                $stmt->execute([$userId]);
                $subscription = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
                if ($subscription) {
                    $stmt = $db->prepare("UPDATE payment_transactions SET subscription_id = ? WHERE id = ? AND subscription_id IS NULL");
                    $stmt->execute([$subscription['id'], $transactionId]);
                }
                return is_array($subscription) ? $subscription : null;
            }

            return null;
        } catch (\Throwable $e) {
            error_log("Error getting user subscription: " . $e->getMessage());
            return null;
        }
    }

    public static function create(int $userId, int $planId, string $paymentStatus = 'pending'): bool
    {
        try {
            $db = self::pdo();
            if ($db === null) {
                return false;
            }

            $userId = (int) $userId;
            $planId = (int) $planId;
            $paymentStatus = (string) $paymentStatus;
            if ($userId <= 0 || $planId <= 0) {
                return false;
            }

            $dateSql = Schema::planDateWindowSql($db);
            $stmt = $db->prepare("
                SELECT * FROM subscription_plans
                WHERE id = ?
                AND is_active = 1
                {$dateSql}
            ");
            $stmt->execute([$planId]);
            $plan = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;

            if (!$plan) {
                return false;
            }

            $normalizedStatus = PaymentStatus::normalizeForDb($db, $paymentStatus);

            $planPrice = (float) ($plan['price'] ?? 0);
            $paidValue = PaymentStatus::paidValueForDb($db);
            if ($planPrice > 0 && $normalizedStatus !== $paidValue) {
                return false;
            }

            $startDate = date('Y-m-d');
            $durationDays = (int) ($plan['duration_days'] ?? 0);
            if ($durationDays <= 0) {
                $durationDays = 30;
            }
            $endDate = date('Y-m-d', strtotime($startDate . ' + ' . $durationDays . ' days'));

            $stmt = $db->prepare("
                INSERT INTO user_subscriptions (user_id, plan_id, start_date, end_date, status, payment_status, created_at, updated_at)
                VALUES (?, ?, ?, ?, 'active', ?, NOW(), NOW())
            ");
            $stmt->execute([$userId, $planId, $startDate, $endDate, $normalizedStatus]);

            $stmt = $db->prepare("
                UPDATE users SET subscription_status = 'active', current_plan_id = ?, subscription_end_date = ?
                WHERE id = ?
            ");
            $stmt->execute([$planId, $endDate, $userId]);

            return true;
        } catch (\Throwable $e) {
            error_log("Error creating user subscription: " . $e->getMessage());
            return false;
        }
    }

    public static function assign(int $userId, int $planId, string $source = 'admin'): bool
    {
        try {
            $db = self::pdo();
            if ($db === null) {
                return false;
            }

            $userId = (int) $userId;
            $planId = (int) $planId;
            $source = (string) $source;
            if ($userId <= 0 || $planId <= 0) {
                return false;
            }

            $plan = Plans::find($planId, true);
            if (!$plan) {
                return false;
            }

            $planPrice = (float) ($plan['price'] ?? 0);
            if ($planPrice > 0) {
                error_log("Refusing to assign paid subscription plan {$planId} from source {$source} without payment confirmation.");
                return false;
            }

            $stmt = $db->prepare("
                SELECT id
                FROM user_subscriptions
                WHERE user_id = ?
                  AND plan_id = ?
                  AND status = 'active'
                  AND end_date >= CURDATE()
                LIMIT 1
            ");
            $stmt->execute([$userId, $planId]);
            if ($stmt->fetchColumn()) {
                return true;
            }

            $paidStatus = PaymentStatus::paidValueForDb($db);
            return self::create($userId, $planId, $paidStatus);

        } catch (\Throwable $e) {
            error_log("Error assigning user subscription: " . $e->getMessage());
            return false;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function cancel(int $subscriptionId, ?int $userId = null): bool
    {
        try {
            $db = self::pdo();
            if ($db === null) {
                return false;
            }

            $subscriptionId = (int) $subscriptionId;
            if ($subscriptionId <= 0) {
                return false;
            }

            // Get the user_id from the subscription if not provided
            $actualUserId = $userId;
            if (!$actualUserId) {
                $stmt = $db->prepare("SELECT user_id FROM user_subscriptions WHERE id = ?");
                $stmt->execute([$subscriptionId]);
                $row = $stmt->fetch(\PDO::FETCH_ASSOC);
                $actualUserId = $row ? (int) $row['user_id'] : null;
            }

            // Cancel the subscription
            if ($userId) {
                $stmt = $db->prepare("UPDATE user_subscriptions SET status = 'cancelled', updated_at = NOW() WHERE id = ? AND user_id = ?");
                $stmt->execute([$subscriptionId, $userId]);
            } else {
                $stmt = $db->prepare("UPDATE user_subscriptions SET status = 'cancelled', updated_at = NOW() WHERE id = ?");
                $stmt->execute([$subscriptionId]);
            }

            $cancelled = $stmt->rowCount() > 0;

            // Also update the users table so the user loses access immediately
            if ($cancelled && $actualUserId) {
                // Only reset users table if the user has no other active subscriptions
                $stmt = $db->prepare("SELECT COUNT(*) as cnt FROM user_subscriptions WHERE user_id = ? AND status = 'active' AND end_date >= CURDATE() AND id <> ?");
                $stmt->execute([$actualUserId, $subscriptionId]);
                $otherRow = $stmt->fetch(\PDO::FETCH_ASSOC);
                $otherActive = (int) (is_array($otherRow) ? ($otherRow['cnt'] ?? 0) : 0);

                if ($otherActive === 0) {
                    $stmt = $db->prepare("UPDATE users SET subscription_status = 'cancelled', current_plan_id = NULL, subscription_end_date = NULL WHERE id = ?");
                    $stmt->execute([$actualUserId]);
                }
            }

            return $cancelled;

        } catch (\Throwable $e) {
            error_log("Error cancelling subscription: " . $e->getMessage());
            return false;
        }
    }

    public static function history(int $userId): array
    {
        try {
            $db = self::pdo();
            if ($db === null) {
                return [];
            }

            $userId = (int) $userId;
            if ($userId <= 0) {
                return [];
            }

            $stmt = $db->prepare("
                SELECT us.*, sp.name, sp.level, sp.price, sp.currency
                FROM user_subscriptions us
                JOIN subscription_plans sp ON us.plan_id = sp.id
                WHERE us.user_id = ?
                ORDER BY us.created_at DESC
            ");
            $stmt->execute([$userId]);
            $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            return is_array($rows) ? array_values($rows) : [];

        } catch (\Throwable $e) {
            error_log("Error getting user subscription history: " . $e->getMessage());
            return [];
        }
    }

    public static function stats(int $userId): array
    {
        try {
            $db = self::pdo();
            if ($db === null) {
                return [
                    'total_subscriptions' => 0,
                    'active_subscription' => null,
                    'total_spent' => 0,
                    'last_subscription_date' => null
                ];
            }

            $userId = (int) $userId;
            if ($userId <= 0) {
                return [
                    'total_subscriptions' => 0,
                    'active_subscription' => null,
                    'total_spent' => 0,
                    'last_subscription_date' => null
                ];
            }

            // Total subscriptions count
            $stmt = $db->prepare("SELECT COUNT(*) as total FROM user_subscriptions WHERE user_id = ?");
            $stmt->execute([$userId]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            $totalSubscriptions = (int) (is_array($row) ? ($row['total'] ?? 0) : 0);

            // Active subscription
            $activeSubscription = self::current($userId);

            // Total spent should come from completed payment transactions when available.
            $totalSpent = 0;
            try {
                $stmt = $db->prepare("SELECT COALESCE(SUM(amount), 0) as total FROM payment_transactions WHERE user_id = ? AND status = 'completed'");
                $stmt->execute([$userId]);
                $row = $stmt->fetch(\PDO::FETCH_ASSOC);
                $totalSpent = (float) (is_array($row) ? ($row['total'] ?? 0) : 0);
            } catch (\Throwable $ignored) {
                $totalSpent = 0;
            }

            // Last subscription date
            $stmt = $db->prepare("SELECT MAX(created_at) as last_date FROM user_subscriptions WHERE user_id = ?");
            $stmt->execute([$userId]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            $lastDate = is_array($row) ? ($row['last_date'] ?? null) : null;

            return [
                'total_subscriptions' => $totalSubscriptions,
                'active_subscription' => $activeSubscription,
                'total_spent' => $totalSpent,
                'last_subscription_date' => $lastDate
            ];

        } catch (\Throwable $e) {
            error_log("Error getting user subscription stats: " . $e->getMessage());
            return [
                'total_subscriptions' => 0,
                'active_subscription' => null,
                'total_spent' => 0,
                'last_subscription_date' => null
            ];
        }
    }

    public static function hasActivePaymentMethods(): bool
    {
        try {
            $db = self::pdo();
            if ($db === null) {
                return false;
            }
            $stmt = $db->prepare("SELECT COUNT(*) as count FROM payment_methods WHERE is_active = 1");
            $stmt->execute();
            $result = $stmt->fetch(\PDO::FETCH_ASSOC) ?: [];
            return (int) ($result['count'] ?? 0) > 0;
        } catch (\Throwable $e) {
            error_log("Error checking active payment methods: " . $e->getMessage());
            return false;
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

    /** Empty stats shape used on errors / invalid user. */
    public static function emptyStats(): array
    {
        return [
            'total_subscriptions' => 0,
            'active_subscription' => null,
            'total_spent' => 0,
            'last_subscription_date' => null,
        ];
    }
}
