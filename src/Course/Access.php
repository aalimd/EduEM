<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Course;

use EduBasic\Subscription\Levels;
use EduBasic\Subscription\Schema;
use EduBasic\Subscription\System;

/**
 * Course access checks based on subscription entitlements.
 * Owns logic formerly in hasAccessToCourse() (subscription_functions.php).
 */
final class Access
{
    /** @var array<int, array<string, mixed>|null> */
    private static array $userStatusCache = [];

    /**
     * Whether the subscription system is enforcing plan gates for course access.
     * Note: hasAccess historically defaulted the setting to 'true' when missing
     * (System::isEnabled defaults to 'false' for feature flags).
     */
    public static function subscriptionSystemEnabled(): bool
    {
        if (function_exists('getSystemSetting')) {
            return getSystemSetting('subscription_system_enabled', 'true') === 'true';
        }
        return System::isEnabled();
    }

    /**
     * @param array<string, mixed> $course Row with is_free / subscription_level
     */
    public static function isExplicitlyFreeCourse(array $course): bool
    {
        return (int) ($course['is_free'] ?? 0) === 1
            || strtolower((string) ($course['subscription_level'] ?? '')) === 'free';
    }

    /**
     * @param array<string, mixed> $userStatus users-table activation fields
     */
    public static function isActivatedStudent(array $userStatus): bool
    {
        $role = strtolower((string) ($userStatus['role'] ?? ''));
        if ($role !== 'student') {
            return false;
        }
        return (int) ($userStatus['is_active'] ?? 0) === 1
            && (int) ($userStatus['email_verified'] ?? 0) === 1
            && (int) ($userStatus['admin_approved'] ?? 0) === 1;
    }

    /**
     * Pure level comparison (plan level >= course level), with "all" paid-catalog rule.
     *
     * @return bool|null null if levels unknown / not comparable
     */
    public static function planLevelCoversCourse(
        string $planLevelKey,
        string $courseLevelKey,
        float $planPrice
    ): ?bool {
        $planLevelKey = strtolower(trim($planLevelKey));
        $courseLevelKey = strtolower(trim($courseLevelKey));
        if ($courseLevelKey === '') {
            return false;
        }
        if ($courseLevelKey === 'all') {
            // "all" = paid catalog; free plans need explicit allow rules elsewhere
            return $planPrice > 0;
        }

        $hierarchy = Levels::accessHierarchy();
        if (!array_key_exists($courseLevelKey, $hierarchy) || !array_key_exists($planLevelKey, $hierarchy)) {
            return null;
        }
        return $hierarchy[$planLevelKey] >= $hierarchy[$courseLevelKey];
    }

    public static function hasAccess(int $userId, int $courseId): bool
    {
        try {
            $db = self::pdo();
            if ($db === null) {
                return false;
            }

            if ($courseId <= 0) {
                return false;
            }

            $stmt = $db->prepare('SELECT subscription_level, is_free, is_active FROM courses WHERE id = ?');
            $stmt->execute([$courseId]);
            $course = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;

            if (!is_array($course) || (int) ($course['is_active'] ?? 0) !== 1) {
                return false;
            }

            if (!self::subscriptionSystemEnabled()) {
                // When subscriptions are disabled, all active courses are accessible.
                return true;
            }

            // Anonymous: free courses only
            if ($userId <= 0) {
                return self::isExplicitlyFreeCourse($course);
            }

            $userStatus = self::loadUserStatus($db, $userId);
            if ($userStatus === null) {
                return false;
            }

            $role = strtolower((string) ($userStatus['role'] ?? ''));
            if ($role === 'admin') {
                return true;
            }
            if ($role !== 'student') {
                return false;
            }
            if (!self::isActivatedStudent($userStatus)) {
                return false;
            }

            if (self::isExplicitlyFreeCourse($course)) {
                return true;
            }

            $subscription = self::resolveActiveSubscription($db, $userId, $userStatus);
            if ($subscription === null) {
                return false;
            }

            $subscriptionPlanId = (int) ($subscription['plan_id'] ?? 0);
            if ($subscriptionPlanId <= 0) {
                return false;
            }

            $stmt = $db->prepare(
                'SELECT access_type FROM course_subscription_permissions WHERE course_id = ? AND plan_id = ? LIMIT 1'
            );
            $stmt->execute([$courseId, $subscriptionPlanId]);
            $planAccess = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;

            if (is_array($planAccess) && ($planAccess['access_type'] ?? '') === 'deny') {
                return false;
            }
            if (is_array($planAccess) && ($planAccess['access_type'] ?? '') === 'allow') {
                return true;
            }

            $stmt = $db->prepare(
                "SELECT COUNT(*) FROM course_subscription_permissions WHERE course_id = ? AND access_type IN ('allow','deny')"
            );
            $stmt->execute([$courseId]);
            if ((int) $stmt->fetchColumn() > 0) {
                return false;
            }

            $planPrice = (float) ($subscription['price'] ?? 0);
            $planLevelKey = strtolower((string) ($subscription['level'] ?? ''));
            $courseLevelKey = strtolower((string) ($course['subscription_level'] ?? ''));

            if ($courseLevelKey === 'all') {
                if ($planPrice <= 0 && $subscriptionPlanId > 0) {
                    $stmt = $db->prepare('SELECT price FROM subscription_plans WHERE id = ?');
                    $stmt->execute([$subscriptionPlanId]);
                    $planPrice = (float) $stmt->fetchColumn();
                }
                return $planPrice > 0;
            }

            if ($planLevelKey === '' && $subscriptionPlanId > 0) {
                $stmt = $db->prepare('SELECT level FROM subscription_plans WHERE id = ?');
                $stmt->execute([$subscriptionPlanId]);
                $planRow = $stmt->fetch(\PDO::FETCH_ASSOC) ?: [];
                $planLevelKey = strtolower((string) ($planRow['level'] ?? ''));
            }

            $covers = self::planLevelCoversCourse($planLevelKey, $courseLevelKey, $planPrice);
            return $covers === true;
        } catch (\Throwable $e) {
            error_log('Error checking course access: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * @param array<string, mixed> $userStatus
     * @return array<string, mixed>|null
     */
    private static function resolveActiveSubscription(\PDO $db, int $userId, array $userStatus): ?array
    {
        $dateSql = Schema::planDateWindowSql($db, 'sp');
        $stmt = $db->prepare("
            SELECT us.id, us.plan_id, us.end_date, us.status, sp.level, sp.price
            FROM user_subscriptions us
            JOIN subscription_plans sp ON us.plan_id = sp.id
            WHERE us.user_id = ?
            AND us.status = 'active'
            AND us.end_date >= CURDATE()
            AND sp.is_active = 1
            {$dateSql}
            ORDER BY us.end_date DESC, us.id DESC
            LIMIT 1
        ");
        $stmt->execute([$userId]);
        $subscription = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
        if (is_array($subscription)) {
            return $subscription;
        }

        // Legacy fallback: trust users table only when it has a non-expired end date.
        $legacyStatus = strtolower((string) ($userStatus['subscription_status'] ?? ''));
        $legacyPlanId = (int) ($userStatus['current_plan_id'] ?? 0);
        $legacyEndRaw = (string) ($userStatus['subscription_end_date'] ?? '');
        $legacyEndTs = $legacyEndRaw !== '' ? strtotime($legacyEndRaw) : false;
        $todayStartTs = strtotime(date('Y-m-d 00:00:00'));

        if (
            $legacyStatus !== 'active'
            || $legacyPlanId <= 0
            || $legacyEndTs === false
            || $legacyEndTs < $todayStartTs
        ) {
            return null;
        }

        $dateSql = Schema::planDateWindowSql($db);
        $stmt = $db->prepare("
            SELECT id, level, price
            FROM subscription_plans
            WHERE id = ?
            AND is_active = 1
            {$dateSql}
            LIMIT 1
        ");
        $stmt->execute([$legacyPlanId]);
        $legacyPlan = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
        if (!is_array($legacyPlan)) {
            return null;
        }

        return [
            'id' => null,
            'plan_id' => (int) $legacyPlan['id'],
            'level' => (string) ($legacyPlan['level'] ?? ''),
            'price' => (float) ($legacyPlan['price'] ?? 0),
            'status' => 'active',
            'end_date' => date('Y-m-d', $legacyEndTs),
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    private static function loadUserStatus(\PDO $db, int $userId): ?array
    {
        if (array_key_exists($userId, self::$userStatusCache)) {
            return self::$userStatusCache[$userId];
        }

        $stmt = $db->prepare("
            SELECT role, is_active, email_verified, admin_approved, subscription_status, current_plan_id, subscription_end_date
            FROM users
            WHERE id = ?
            LIMIT 1
        ");
        $stmt->execute([$userId]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
        self::$userStatusCache[$userId] = is_array($row) ? $row : null;
        return self::$userStatusCache[$userId];
    }

    private static function pdo(): ?\PDO
    {
        if (!function_exists('getDB')) {
            $dbPath = dirname(__DIR__, 2) . '/config/db.php';
            if (is_file($dbPath)) {
                require_once $dbPath;
            }
        }
        if (!function_exists('getDB')) {
            return null;
        }
        $db = getDB();
        return $db instanceof \PDO ? $db : null;
    }

    /** @internal tests */
    public static function resetUserStatusCache(): void
    {
        self::$userStatusCache = [];
    }
}
