<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Subscription;

/**
 * Course/plan level hierarchy and plan–course effective access rules.
 * Pure logic extracted from includes/subscription_functions.php.
 */
final class Levels
{
    /**
     * @return list<string>
     */
    public static function allowedCourseLevels(): array
    {
        $setting = 'beginner, intermediate, advanced';
        if (function_exists('getSystemSetting')) {
            $setting = (string) getSystemSetting('allowed_course_levels', $setting);
        }
        // Match legacy: do not drop empty segments after trim
        return array_map('trim', explode(',', $setting));
    }

    /**
     * @return array<string, int>
     */
    public static function accessHierarchy(): array
    {
        return [
            'trial' => 1,
            'free' => 1,
            'basic' => 2,
            'intermediate' => 3,
            'advanced' => 4,
            'premium' => 4,
            'enterprise' => 5,
            'vip' => 5,
            'all' => 0,
        ];
    }

    public static function normalizeAccessType(mixed $accessType): string
    {
        $accessType = strtolower(trim((string) $accessType));
        return in_array($accessType, ['inherit', 'allow', 'deny'], true) ? $accessType : 'inherit';
    }

    /**
     * @param array<string, mixed> $course
     */
    public static function courseSupportsPlanOverrides(array $course): bool
    {
        return (int) ($course['is_free'] ?? 0) !== 1
            && strtolower((string) ($course['subscription_level'] ?? '')) !== 'free';
    }

    /**
     * Resolve whether a plan grants effective access to a course row
     * (matrix / catalog view). Pure — no DB.
     *
     * @param array<string, mixed> $plan
     * @param array<string, mixed> $course
     * @return array{
     *   effective_access: int,
     *   effective_source: string,
     *   effective_reason: string,
     *   supports_plan_overrides: int
     * }
     */
    public static function resolvePlanCourseEffectiveAccess(array $plan, array $course): array
    {
        $accessType = self::normalizeAccessType($course['access_type'] ?? 'inherit');
        $courseLevelKey = strtolower((string) ($course['subscription_level'] ?? ''));
        $supportsOverrides = self::courseSupportsPlanOverrides($course);
        $hasAnyExplicitPermissions = (int) ($course['has_any_explicit_permissions'] ?? 0) > 0;

        if (!$supportsOverrides) {
            return [
                'effective_access' => 1,
                'effective_source' => 'free',
                'effective_reason' => 'Always included because this course is free.',
                'supports_plan_overrides' => 0,
            ];
        }

        if ($accessType === 'allow') {
            return [
                'effective_access' => 1,
                'effective_source' => 'plan_allow',
                'effective_reason' => 'Included by an explicit plan override.',
                'supports_plan_overrides' => 1,
            ];
        }

        if ($accessType === 'deny') {
            return [
                'effective_access' => 0,
                'effective_source' => 'plan_deny',
                'effective_reason' => 'Blocked by an explicit plan override.',
                'supports_plan_overrides' => 1,
            ];
        }

        if ($hasAnyExplicitPermissions) {
            return [
                'effective_access' => 0,
                'effective_source' => 'other_plan_override',
                'effective_reason' => 'Uses explicit plan targeting, so plans without an explicit include are blocked.',
                'supports_plan_overrides' => 1,
            ];
        }

        if ($courseLevelKey === 'all') {
            $planPrice = (float) ($plan['price'] ?? 0);
            $hasAccess = $planPrice > 0;
            return [
                'effective_access' => $hasAccess ? 1 : 0,
                'effective_source' => $hasAccess ? 'paid_catalog' : 'paid_catalog_blocked',
                'effective_reason' => $hasAccess
                    ? 'Included by the paid catalog default for this plan.'
                    : 'Free plans need an explicit include for paid catalog courses.',
                'supports_plan_overrides' => 1,
            ];
        }

        $levelHierarchy = self::accessHierarchy();
        $courseLevel = $levelHierarchy[$courseLevelKey] ?? null;
        $planLevelKey = strtolower((string) ($plan['level'] ?? ''));
        if ($planLevelKey === '' && isset($plan['is_trial'])) {
            $planLevelKey = ((int) $plan['is_trial'] === 1) ? 'trial' : 'basic';
        }
        $planLevel = $levelHierarchy[$planLevelKey] ?? null;
        $hasAccess = $courseLevel !== null && $planLevel !== null && $planLevel >= $courseLevel;

        return [
            'effective_access' => $hasAccess ? 1 : 0,
            'effective_source' => $hasAccess ? 'course_default' : 'course_default_blocked',
            'effective_reason' => $hasAccess
                ? 'Included by the plan level and course default rule.'
                : 'Not included by the plan level and course default rule.',
            'supports_plan_overrides' => 1,
        ];
    }
}
