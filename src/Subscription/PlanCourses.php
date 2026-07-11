<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Subscription;

/**
 * Plan–course permission matrix and assignment management.
 */
final class PlanCourses
{
    public static function isEditablePlan($db, $planId)
    {
        $planId = (int) $planId;
        if ($db === null || $planId <= 0) {
            return false;
        }

        $dateSql = Schema::planDateWindowSql($db);
        $stmt = $db->prepare("
            SELECT id
            FROM subscription_plans
            WHERE id = ?
              AND is_active = 1
              {$dateSql}
            LIMIT 1
        ");
        $stmt->execute([$planId]);
        return (bool) $stmt->fetchColumn();
    }

    public static function isEditableCourse($db, $courseId)
    {
        $courseId = (int) $courseId;
        if ($db === null || $courseId <= 0) {
            return false;
        }

        $stmt = $db->prepare("
            SELECT id
            FROM courses
            WHERE id = ?
              AND is_active = 1
            LIMIT 1
        ");
        $stmt->execute([$courseId]);
        return (bool) $stmt->fetchColumn();
    }

    public static function coursePermissionTarget($db, $courseId)
    {
        $courseId = (int) $courseId;
        if ($db === null || $courseId <= 0) {
            return null;
        }

        $stmt = $db->prepare("
            SELECT id, title, is_free, subscription_level
            FROM courses
            WHERE id = ?
              AND is_active = 1
            LIMIT 1
        ");
        $stmt->execute([$courseId]);
        $course = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $course ?: null;
    }

    public static function matrixRows($planId)
    {
        try {
            $db = self::pdo();
            if ($db === null) {
                return [];
            }

            $planId = (int) $planId;
            if ($planId <= 0) {
                return [];
            }

            $plan = Plans::find($planId, false);
            if (!$plan) {
                return [];
            }

            $stmt = $db->prepare("
                SELECT
                    c.id,
                    c.title,
                    c.directory_name,
                    c.category,
                    c.level,
                    c.subscription_level,
                    c.is_free,
                    c.is_active,
                    COALESCE(csp.access_type, 'inherit') AS access_type,
                    COALESCE(explicit_rules.explicit_count, 0) AS has_any_explicit_permissions
                FROM courses c
                LEFT JOIN course_subscription_permissions csp
                    ON csp.course_id = c.id
                   AND csp.plan_id = ?
                LEFT JOIN (
                    SELECT course_id, COUNT(*) AS explicit_count
                    FROM course_subscription_permissions
                    WHERE access_type IN ('allow', 'deny')
                    GROUP BY course_id
                ) AS explicit_rules ON explicit_rules.course_id = c.id
                WHERE c.is_active = 1
                ORDER BY c.category, c.title
            ");
            $stmt->execute([$planId]);
            $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            foreach ($rows as &$row) {
                $row['access_type'] = Levels::normalizeAccessType($row['access_type'] ?? 'inherit');
                $resolved = Levels::resolvePlanCourseEffectiveAccess($plan, $row);
                $row = array_merge($row, $resolved);
            }
            unset($row);

            return $rows;
        } catch (\Throwable $e) {
            error_log("Error building plan course matrix rows: " . $e->getMessage());
            return [];
        }
    }

    public static function planCourses($planId)
    {
        try {
            $db = self::pdo();
            if ($db === null) {
                return [];
            }

            $stmt = $db->prepare("
                SELECT c.*, csp.permission_level, csp.permission_type, csp.access_type
                FROM courses c
                INNER JOIN course_subscription_permissions csp ON c.id = csp.course_id
                WHERE csp.plan_id = ? AND c.is_active = 1
                ORDER BY c.title
            ");
            $stmt->execute([$planId]);
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);

        } catch (\Throwable $e) {
            error_log("Error getting plan courses: " . $e->getMessage());
            return [];
        }
    }

    public static function coursePlans($courseId)
    {
        try {
            $db = self::pdo();
            if ($db === null) {
                return [];
            }

            $dateSql = Schema::planDateWindowSql($db, 'sp');
            $stmt = $db->prepare("
                SELECT sp.*, csp.permission_level, csp.permission_type, csp.access_type
                FROM subscription_plans sp
                INNER JOIN course_subscription_permissions csp ON sp.id = csp.plan_id
                WHERE csp.course_id = ? AND sp.is_active = 1
                {$dateSql}
                ORDER BY sp.sort_order
            ");
            $stmt->execute([$courseId]);
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);

        } catch (\Throwable $e) {
            error_log("Error getting course plans: " . $e->getMessage());
            return [];
        }
    }

    public static function assignCourse($planId, $courseId, $permissionLevel = 'full', $permissionType = 'read')
    {
        try {
            $db = self::pdo();
            if ($db === null) {
                return false;
            }

            if (!self::isEditablePlan($db, $planId) || !self::isEditableCourse($db, $courseId)) {
                throw new \RuntimeException('Cannot manage course permissions for an inactive plan or course.');
            }

            $course = self::coursePermissionTarget($db, $courseId);
            if (!$course || !Levels::courseSupportsPlanOverrides($course)) {
                $stmt = $db->prepare("DELETE FROM course_subscription_permissions WHERE plan_id = ? AND course_id = ?");
                $stmt->execute([$planId, $courseId]);
                return true;
            }

            // Check if assignment already exists
            $stmt = $db->prepare("SELECT id FROM course_subscription_permissions WHERE plan_id = ? AND course_id = ?");
            $stmt->execute([$planId, $courseId]);
            $exists = $stmt->fetch();

            if ($exists) {
                $stmt = $db->prepare("UPDATE course_subscription_permissions SET access_type = 'allow', permission_level = ?, permission_type = ? WHERE plan_id = ? AND course_id = ?");
                $stmt->execute([$permissionLevel, $permissionType, $planId, $courseId]);
            } else {
                $stmt = $db->prepare("INSERT INTO course_subscription_permissions (plan_id, course_id, access_type, permission_level, permission_type) VALUES (?, ?, 'allow', ?, ?)");
                $stmt->execute([$planId, $courseId, $permissionLevel, $permissionType]);
            }

            return true;

        } catch (\Throwable $e) {
            error_log("Error assigning course to plan: " . $e->getMessage());
            return false;
        } catch (\Throwable $e) {
            error_log("Error assigning course to plan: " . $e->getMessage());
            return false;
        }
    }

    public static function setPermission($courseId, $planId, $permissionType)
    {
        try {
            $db = self::pdo();
            if ($db === null) {
                return false;
            }

            $allowed = ['inherit', 'allow', 'deny'];
            if (!in_array($permissionType, $allowed, true)) {
                $permissionType = 'inherit';
            }

            if (!self::isEditablePlan($db, $planId) || !self::isEditableCourse($db, $courseId)) {
                throw new \RuntimeException('Cannot manage course permissions for an inactive plan or course.');
            }

            $course = self::coursePermissionTarget($db, $courseId);
            if (!$course) {
                throw new \RuntimeException('Course not found.');
            }

            if (!Levels::courseSupportsPlanOverrides($course)) {
                $stmt = $db->prepare("DELETE FROM course_subscription_permissions WHERE plan_id = ? AND course_id = ?");
                $stmt->execute([$planId, $courseId]);
                return true;
            }

            $stmt = $db->prepare("SELECT id FROM course_subscription_permissions WHERE plan_id = ? AND course_id = ?");
            $stmt->execute([$planId, $courseId]);
            $exists = $stmt->fetch();

            if ($permissionType === 'inherit') {
                if ($exists) {
                    $stmt = $db->prepare("DELETE FROM course_subscription_permissions WHERE plan_id = ? AND course_id = ?");
                    $stmt->execute([$planId, $courseId]);
                }
            } else {
                if ($exists) {
                    $stmt = $db->prepare("UPDATE course_subscription_permissions SET access_type = ? WHERE plan_id = ? AND course_id = ?");
                    $stmt->execute([$permissionType, $planId, $courseId]);
                } else {
                    $stmt = $db->prepare("INSERT INTO course_subscription_permissions (plan_id, course_id, access_type, permission_level, permission_type) VALUES (?, ?, ?, 'full', 'read')");
                    $stmt->execute([$planId, $courseId, $permissionType]);
                }
            }

            return true;
        } catch (\Throwable $e) {
            error_log("Error setting course plan permission: " . $e->getMessage());
            return false;
        } catch (\Throwable $e) {
            error_log("Error setting course plan permission: " . $e->getMessage());
            return false;
        }
    }

    public static function bulkSetPermissions($planId, $coursePermissions)
    {
        try {
            $db = self::pdo();
            if ($db === null) {
                return false;
            }

            $allowed = ['inherit', 'allow', 'deny'];
            if (!self::isEditablePlan($db, $planId)) {
                throw new \RuntimeException('Cannot update course permissions for an inactive plan.');
            }
            $db->beginTransaction();

            if (isset($coursePermissions['all'])) {
                $permissionType = $coursePermissions['all'];
                if (!in_array($permissionType, $allowed, true)) {
                    $permissionType = 'inherit';
                }

                if ($permissionType === 'inherit') {
                    $stmt = $db->prepare("DELETE FROM course_subscription_permissions WHERE plan_id = ?");
                    $stmt->execute([$planId]);
                } else {
                    $stmt = $db->prepare("
                        SELECT id
                        FROM courses
                        WHERE is_active = 1
                          AND is_free = 0
                          AND COALESCE(subscription_level, '') != 'free'
                    ");
                    $stmt->execute();
                    $courses = $stmt->fetchAll(\PDO::FETCH_COLUMN);

                    foreach ($courses as $courseId) {
                        $stmt = $db->prepare("SELECT id FROM course_subscription_permissions WHERE plan_id = ? AND course_id = ?");
                        $stmt->execute([$planId, $courseId]);
                        $exists = $stmt->fetch();

                        if ($exists) {
                            $stmt = $db->prepare("UPDATE course_subscription_permissions SET access_type = ? WHERE plan_id = ? AND course_id = ?");
                            $stmt->execute([$permissionType, $planId, $courseId]);
                        } else {
                            $stmt = $db->prepare("INSERT INTO course_subscription_permissions (plan_id, course_id, access_type, permission_level, permission_type) VALUES (?, ?, ?, 'full', 'read')");
                            $stmt->execute([$planId, $courseId, $permissionType]);
                        }
                    }
                }
            } else {
                foreach ($coursePermissions as $courseId => $permissionType) {
                    $courseId = (int) $courseId;
                    if ($courseId <= 0) {
                        continue;
                    }
                    if (!self::isEditableCourse($db, $courseId)) {
                        throw new \RuntimeException('One or more selected courses are no longer active.');
                    }
                    $course = self::coursePermissionTarget($db, $courseId);
                    if (!$course) {
                        throw new \RuntimeException('One or more selected courses are no longer active.');
                    }
                    if (!in_array($permissionType, $allowed, true)) {
                        $permissionType = 'inherit';
                    }

                    if (!Levels::courseSupportsPlanOverrides($course)) {
                        $stmt = $db->prepare("DELETE FROM course_subscription_permissions WHERE plan_id = ? AND course_id = ?");
                        $stmt->execute([$planId, $courseId]);
                        continue;
                    }

                    if ($permissionType === 'inherit') {
                        $stmt = $db->prepare("DELETE FROM course_subscription_permissions WHERE plan_id = ? AND course_id = ?");
                        $stmt->execute([$planId, $courseId]);
                    } else {
                        $stmt = $db->prepare("SELECT id FROM course_subscription_permissions WHERE plan_id = ? AND course_id = ?");
                        $stmt->execute([$planId, $courseId]);
                        $exists = $stmt->fetch();

                        if ($exists) {
                            $stmt = $db->prepare("UPDATE course_subscription_permissions SET access_type = ? WHERE plan_id = ? AND course_id = ?");
                            $stmt->execute([$permissionType, $planId, $courseId]);
                        } else {
                            $stmt = $db->prepare("INSERT INTO course_subscription_permissions (plan_id, course_id, access_type, permission_level, permission_type) VALUES (?, ?, ?, 'full', 'read')");
                            $stmt->execute([$planId, $courseId, $permissionType]);
                        }
                    }
                }
            }

            $db->commit();
            return true;
        } catch (\Throwable $e) {
            if ($db && $db->inTransaction()) {
                $db->rollBack();
            }
            error_log("Error bulk setting course permissions: " . $e->getMessage());
            return false;
        } catch (\Throwable $e) {
            if ($db && $db->inTransaction()) {
                $db->rollBack();
            }
            error_log("Error bulk setting course permissions: " . $e->getMessage());
            return false;
        }
    }

    public static function copyPermissions($fromPlanId, $toPlanId)
    {
        try {
            $db = self::pdo();
            if ($db === null) {
                return false;
            }

            if ((int) $fromPlanId === (int) $toPlanId) {
                return false;
            }
            if (!self::isEditablePlan($db, $fromPlanId) || !self::isEditablePlan($db, $toPlanId)) {
                throw new \RuntimeException('Cannot copy permissions from or to an inactive plan.');
            }

            $db->beginTransaction();

            $stmt = $db->prepare("
                SELECT csp.course_id, csp.access_type, csp.permission_level, csp.permission_type
                FROM course_subscription_permissions csp
                INNER JOIN courses c ON c.id = csp.course_id
                WHERE csp.plan_id = ?
                  AND csp.access_type IN ('allow', 'deny')
                  AND c.is_active = 1
                  AND c.is_free = 0
                  AND COALESCE(c.subscription_level, '') != 'free'
            ");
            $stmt->execute([$fromPlanId]);
            $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $stmt = $db->prepare("DELETE FROM course_subscription_permissions WHERE plan_id = ?");
            $stmt->execute([$toPlanId]);

            if (!empty($rows)) {
                $insert = $db->prepare("INSERT INTO course_subscription_permissions (plan_id, course_id, access_type, permission_level, permission_type) VALUES (?, ?, ?, ?, ?)");
                foreach ($rows as $row) {
                    $insert->execute([$toPlanId, $row['course_id'], $row['access_type'], $row['permission_level'], $row['permission_type']]);
                }
            }

            $db->commit();
            return true;
        } catch (\Throwable $e) {
            if ($db && $db->inTransaction()) {
                $db->rollBack();
            }
            error_log("Error copying course permissions: " . $e->getMessage());
            return false;
        } catch (\Throwable $e) {
            if ($db && $db->inTransaction()) {
                $db->rollBack();
            }
            error_log("Error copying course permissions: " . $e->getMessage());
            return false;
        }
    }

    public static function accessibleCourses($planId)
    {
        return self::matrixRows($planId);
    }

    public static function permissionStats($planId)
    {
        try {
            $rows = self::matrixRows($planId);
            if (empty($rows)) {
                return [
                    'total_courses' => 0,
                    'allowed_courses' => 0,
                    'accessible_courses' => 0,
                    'denied_courses' => 0,
                    'explicit_permissions' => 0,
                    'explicit_allowed_courses' => 0,
                    'inherited_permissions' => 0,
                    'inherited_courses' => 0,
                    'free_courses' => 0,
                    'default_accessible_courses' => 0,
                    'default_blocked_courses' => 0
                ];
            }

            $stats = [
                'total_courses' => count($rows),
                'allowed_courses' => 0,
                'accessible_courses' => 0,
                'denied_courses' => 0,
                'explicit_permissions' => 0,
                'explicit_allowed_courses' => 0,
                'inherited_permissions' => 0,
                'inherited_courses' => 0,
                'free_courses' => 0,
                'default_accessible_courses' => 0,
                'default_blocked_courses' => 0
            ];

            foreach ($rows as $row) {
                $accessType = Levels::normalizeAccessType($row['access_type'] ?? 'inherit');
                $effectiveAccess = (int) ($row['effective_access'] ?? 0) === 1;
                $supportsOverrides = (int) ($row['supports_plan_overrides'] ?? 0) === 1;

                if ($effectiveAccess) {
                    $stats['allowed_courses']++;
                    $stats['accessible_courses']++;
                }

                if (!$supportsOverrides) {
                    $stats['free_courses']++;
                }

                if ($accessType === 'allow') {
                    $stats['explicit_permissions']++;
                    $stats['explicit_allowed_courses']++;
                    continue;
                }

                if ($accessType === 'deny') {
                    $stats['explicit_permissions']++;
                    $stats['denied_courses']++;
                    continue;
                }

                $stats['inherited_permissions']++;
                $stats['inherited_courses']++;
                if ($effectiveAccess) {
                    $stats['default_accessible_courses']++;
                } else {
                    $stats['default_blocked_courses']++;
                }
            }

            return $stats;
        } catch (\Throwable $e) {
            error_log("Error getting course permission stats: " . $e->getMessage());
            return [
                'total_courses' => 0,
                'allowed_courses' => 0,
                'accessible_courses' => 0,
                'denied_courses' => 0,
                'explicit_permissions' => 0,
                'explicit_allowed_courses' => 0,
                'inherited_permissions' => 0,
                'inherited_courses' => 0,
                'free_courses' => 0,
                'default_accessible_courses' => 0,
                'default_blocked_courses' => 0
            ];
        }
    }

    public static function removeCourse($planId, $courseId)
    {
        try {
            $db = self::pdo();
            if ($db === null) {
                return false;
            }
            $planId = (int) $planId;
            $courseId = (int) $courseId;
            if ($planId <= 0 || $courseId <= 0) {
                return false;
            }

            $stmt = $db->prepare("DELETE FROM course_subscription_permissions WHERE plan_id = ? AND course_id = ?");
            $stmt->execute([$planId, $courseId]);

            return true;

        } catch (\Throwable $e) {
            error_log("Error removing course from plan: " . $e->getMessage());
            return false;
        }
    }

    public static function setCourseAccessMode($courseId, $isFree)
    {
        try {
            $db = self::pdo();
            if ($db === null) {
                return false;
            }

            $db->beginTransaction();

            $stmt = $db->prepare("UPDATE courses SET is_free = ?, subscription_level = ? WHERE id = ?");
            $subscriptionLevel = $isFree ? 'free' : 'all';
            $stmt->execute([$isFree ? 1 : 0, $subscriptionLevel, $courseId]);

            if ($isFree) {
                $stmt = $db->prepare("DELETE FROM course_subscription_permissions WHERE course_id = ?");
                $stmt->execute([$courseId]);
            }

            // Restricted courses remain in the paid catalog unless a plan matrix overrides access explicitly.

            $db->commit();

            return true;

        } catch (\Throwable $e) {
            if ($db && $db->inTransaction()) {
                $db->rollBack();
            }
            error_log("Error setting course access mode: " . $e->getMessage());
            return false;
        }
    }

    public static function syncAssignments($planId, $courseIds)
    {
        try {
            $db = self::pdo();
            if ($db === null) {
                return false;
            }

            if (!self::isEditablePlan($db, $planId)) {
                throw new \RuntimeException('Cannot sync courses for an inactive plan.');
            }

            $db->beginTransaction();

            // Remove all existing assignments for this plan
            $stmt = $db->prepare("DELETE FROM course_subscription_permissions WHERE plan_id = ?");
            $stmt->execute([$planId]);

            // Add new assignments
            if (!empty($courseIds)) {
                $stmt = $db->prepare("INSERT INTO course_subscription_permissions (plan_id, course_id, access_type, permission_level, permission_type) VALUES (?, ?, 'allow', 'full', 'read')");
                foreach ($courseIds as $courseId) {
                    if (!self::isEditableCourse($db, $courseId)) {
                        throw new \RuntimeException('One or more selected courses are no longer active.');
                    }
                    $course = self::coursePermissionTarget($db, $courseId);
                    if (!$course) {
                        throw new \RuntimeException('One or more selected courses are no longer active.');
                    }
                    if (!Levels::courseSupportsPlanOverrides($course)) {
                        continue;
                    }
                    $stmt->execute([$planId, $courseId]);
                }
            }

            $db->commit();
            return true;

        } catch (\Throwable $e) {
            $db->rollBack();
            error_log("Error syncing course plan assignments: " . $e->getMessage());
            return false;
        } catch (\Throwable $e) {
            if ($db && $db->inTransaction()) {
                $db->rollBack();
            }
            error_log("Error syncing course plan assignments: " . $e->getMessage());
            return false;
        }
    }

    public static function allAssignments()
    {
        try {
            $db = self::pdo();
            if ($db === null) {
                return [];
            }

            $stmt = $db->query("
                SELECT 
                    c.id as course_id, 
                    c.title as course_title, 
                    c.is_free,
                    c.subscription_level,
                    sp.id as plan_id, 
                    sp.name as plan_name,
                    sp.level as plan_level,
                    sp.is_active as plan_is_active,
                    csp.access_type,
                    csp.permission_level,
                    csp.permission_type
                FROM courses c
                LEFT JOIN course_subscription_permissions csp ON c.id = csp.course_id
                LEFT JOIN subscription_plans sp
                    ON csp.plan_id = sp.id
                WHERE c.is_active = 1
                ORDER BY c.title, sp.sort_order
            ");
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);

        } catch (\Throwable $e) {
            error_log("Error getting all course assignments: " . $e->getMessage());
            return [];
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

    /** @return array<string, int> */
    public static function emptyPermissionStats(): array
    {
        return [
            'total_courses' => 0,
            'allowed_courses' => 0,
            'accessible_courses' => 0,
            'denied_courses' => 0,
            'explicit_permissions' => 0,
            'explicit_allowed_courses' => 0,
            'inherited_permissions' => 0,
            'inherited_courses' => 0,
            'free_courses' => 0,
            'default_accessible_courses' => 0,
            'default_blocked_courses' => 0,
        ];
    }
}
