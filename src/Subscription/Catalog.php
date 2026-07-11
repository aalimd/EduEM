<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Subscription;

/**
 * Read-only subscription catalog facade.
 * Pure helpers (currency, levels, system flag) are owned by typed classes.
 * DB-backed plan/user queries still load legacy includes/subscription_functions.php.
 * Mutations: see EduBasic\Subscription\Mutations.
 */
final class Catalog
{
    private static bool $loaded = false;

    public static function ensureLoaded(): void
    {
        if (self::$loaded) {
            return;
        }
        // Ensure Composer autoload for pure facades even if vendor not loaded yet
        $autoload = dirname(__DIR__, 2) . '/vendor/autoload.php';
        if (is_file($autoload)) {
            require_once $autoload;
        }
        $path = dirname(__DIR__, 2) . '/includes/subscription_functions.php';
        if (is_file($path)) {
            require_once $path;
        }
        self::$loaded = true;
    }

    public static function isEnabled(): bool
    {
        return System::isEnabled();
    }

    /**
     * @return list<string>
     */
    public static function allowedCourseLevels(): array
    {
        $levels = Levels::allowedCourseLevels();
        return array_values(array_map('strval', $levels));
    }

    /**
     * @return array<string, array<string, string>>
     */
    public static function supportedCurrencies(): array
    {
        return Currency::supported();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function plans(bool $activeOnly = true, bool $includeUpcoming = false): array
    {
        return Plans::list($activeOnly, $includeUpcoming);
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function plan(int $planId, bool $activeOnly = true): ?array
    {
        if ($planId <= 0) {
            return null;
        }
        return Plans::find($planId, $activeOnly);
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function userSubscription(int $userId): ?array
    {
        if ($userId <= 0) {
            return null;
        }
        return UserSubscriptions::current($userId);
    }

    /**
     * @return array<string, mixed>
     */
    public static function userStats(int $userId): array
    {
        if ($userId <= 0) {
            return UserSubscriptions::emptyStats();
        }
        return UserSubscriptions::stats($userId);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function userHistory(int $userId): array
    {
        if ($userId <= 0) {
            return [];
        }
        return UserSubscriptions::history($userId);
    }

    public static function hasCourseAccess(int $userId, int $courseId): bool
    {
        // Typed owner: EduBasic\Course\Access (no need to load full subscription_functions)
        if ($courseId <= 0) {
            return false;
        }
        return \EduBasic\Course\Access::hasAccess($userId, $courseId);
    }

    public static function displayCurrency(?string $planCurrency = null): string
    {
        return Currency::display($planCurrency);
    }

    public static function formatMoney(float|int|string $amount, string $currency = 'USD'): string
    {
        return Currency::format($amount, $currency);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function activeCourses(): array
    {
        $courses = Content::activeCourses();
        return is_array($courses) ? array_values($courses) : [];
    }

    /**
     * @return array<string, mixed>
     */
    public static function statistics(): array
    {
        $stats = Content::statistics();
        return is_array($stats) ? $stats : [];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function features(): array
    {
        $rows = Content::features();
        return is_array($rows) ? array_values($rows) : [];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function faqs(): array
    {
        $rows = Content::faqs();
        return is_array($rows) ? array_values($rows) : [];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function planCourseMatrix(int $planId): array
    {
        if ($planId <= 0) {
            return [];
        }
        $rows = PlanCourses::matrixRows($planId);
        return is_array($rows) ? array_values($rows) : [];
    }
}
