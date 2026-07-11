<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Subscription;

/**
 * Subscription marketing content + platform statistics helpers.
 */
final class Content
{
    public static function features()
    {
        try {
            $db = self::pdo();
            if ($db === null) {
                return [];
            }
            $stmt = $db->prepare("SELECT * FROM subscription_features WHERE is_active = 1 ORDER BY sort_order");
            $stmt->execute();
            $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            return is_array($rows) ? array_values($rows) : [];
        } catch (\Throwable $e) {
            error_log("Error getting subscription features: " . $e->getMessage());
            return [];
        }
    }

    public static function faqs()
    {
        try {
            $db = self::pdo();
            if ($db === null) {
                return [];
            }
            $stmt = $db->prepare("SELECT * FROM subscription_faqs ORDER BY sort_order");
            $stmt->execute();
            $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            return is_array($rows) ? array_values($rows) : [];
        } catch (\Throwable $e) {
            error_log("Error getting subscription FAQs: " . $e->getMessage());
            return [];
        }
    }

    public static function activeCourses()
    {
        try {
            $db = self::pdo();
            if ($db === null) {
                error_log('Database connection failed in getAllCourses');
                return [];
            }

            $stmt = $db->prepare("
                SELECT id, title, description, category, level, duration_hours,
                       directory_name, is_active, created_at, updated_at
                FROM courses
                WHERE is_active = 1
                ORDER BY category, title
            ");
            $stmt->execute();
            $courses = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            if (!is_array($courses)) {
                return [];
            }

            // Add default values for subscription system compatibility
            foreach ($courses as &$course) {
                $course['has_access'] = true; // All courses accessible
                $course['enrolled'] = false; // Will be set by calling code
                $course['completed'] = false; // Will be set by calling code
            }
            unset($course);

            return array_values($courses);

        } catch (\Throwable $e) {
            error_log("Error getting all courses: " . $e->getMessage());
            return [];
        }
    }

    public static function statistics(): array
    {
        try {
            $db = self::pdo();
            if ($db === null) {
                return [
                    'total_subscriptions' => 0,
                    'active_subscriptions' => 0,
                    'total_active' => 0,
                    'total_revenue' => 0,
                    'plans' => []
                ];
            }

            // Total subscriptions
            $stmt = $db->query("SELECT COUNT(*) as total FROM user_subscriptions");
            $row = $stmt ? $stmt->fetch(\PDO::FETCH_ASSOC) : false;
            $totalSubscriptions = (int) (is_array($row) ? ($row['total'] ?? 0) : 0);

            // Active subscriptions
            $stmt = $db->query("SELECT COUNT(*) as active FROM user_subscriptions WHERE status = 'active' AND end_date >= CURDATE()");
            $row = $stmt ? $stmt->fetch(\PDO::FETCH_ASSOC) : false;
            $activeSubscriptions = (int) (is_array($row) ? ($row['active'] ?? 0) : 0);

            // Total revenue should come from completed payment transactions, not subscription metadata.
            $totalRevenue = 0;
            try {
                $stmt = $db->query("SELECT COALESCE(SUM(amount), 0) as revenue FROM payment_transactions WHERE status = 'completed'");
                $row = $stmt ? $stmt->fetch(\PDO::FETCH_ASSOC) : false;
                $totalRevenue = (float) (is_array($row) ? ($row['revenue'] ?? 0) : 0);
            } catch (PDOException $ignored) {
                $totalRevenue = 0;
            }

            // Plans statistics with keys expected by admin UI
            $stmt = $db->query("
                SELECT
                    sp.id,
                    sp.name,
                    sp.price,
                    sp.currency,
                    COALESCE(active_counts.active_users, 0) as active_users,
                    COALESCE(revenue_counts.revenue, 0) as revenue
                FROM subscription_plans sp
                LEFT JOIN (
                    SELECT plan_id, COUNT(*) as active_users
                    FROM user_subscriptions
                    WHERE status = 'active' AND end_date >= CURDATE()
                    GROUP BY plan_id
                ) active_counts ON active_counts.plan_id = sp.id
                LEFT JOIN (
                    SELECT plan_id, SUM(amount) as revenue
                    FROM payment_transactions
                    WHERE status = 'completed' AND plan_id IS NOT NULL
                    GROUP BY plan_id
                ) revenue_counts ON revenue_counts.plan_id = sp.id
                ORDER BY active_users DESC, sp.id ASC
            ");
            $plans = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            $plans = is_array($plans) ? array_values($plans) : [];

            return [
                'total_subscriptions' => $totalSubscriptions,
                'active_subscriptions' => $activeSubscriptions,
                'total_active' => $activeSubscriptions,  // Alias for admin UI compatibility
                'total_revenue' => $totalRevenue,
                'plans' => $plans
            ];

        } catch (\Throwable $e) {
            error_log("Error getting subscription statistics: " . $e->getMessage());
            return [
                'total_subscriptions' => 0,
                'active_subscriptions' => 0,
                'total_active' => 0,
                'total_revenue' => 0,
                'plans' => []
            ];
        }
    }

    /**
     * @param array<string, mixed> $plan
     * @return list<string>
     */
    public static function planFeatures(array $plan): array
    {
        try {
            $db = self::pdo();
            if ($db === null) {
                return [];
            }
            $planId = (int) ($plan['id'] ?? 0);
            if ($planId <= 0) {
                return [];
            }

            // Get plan-specific features from plan_features table
            $stmt = $db->prepare("
                SELECT sf.title, sf.description, sf.icon
                FROM plan_features pf
                JOIN subscription_features sf ON pf.feature_id = sf.id
                WHERE pf.plan_id = ? AND sf.is_active = 1
                ORDER BY pf.sort_order
            ");
            $stmt->execute([$planId]);
            $specificFeatures = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            if (!empty($specificFeatures)) {
                return array_column($specificFeatures, 'title');
            }

            // Fallback: return default features based on plan level or price
            $features = [];

            if ($plan['price'] == 0) {
                $features = [
                    'Access to basic courses',
                    'Progress tracking',
                    'Certificate of completion'
                ];
            } elseif ($plan['price'] < 20) {
                $features = [
                    'Access to all courses',
                    'Progress tracking',
                    'Certificate of completion',
                    'Priority support'
                ];
            } else {
                $features = [
                    'Access to all courses',
                    'Advanced content',
                    'Progress tracking',
                    'Certificate of completion',
                    'Priority support',
                    'Downloadable materials',
                    'Offline access'
                ];
            }

            // Add duration-based feature
            if ($plan['duration_days'] > 0) {
                $features[] = $plan['duration_days'] . ' days access';
            }

            return $features;

        } catch (\Throwable $e) {
            error_log("Error getting plan features: " . $e->getMessage());
            // Return basic fallback features
            return [
                'Access to courses',
                'Progress tracking',
                'Certificate of completion'
            ];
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
