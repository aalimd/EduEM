<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Course;

/**
 * Enrollment / course-access helpers.
 * Owns logic formerly in includes/course_auth.php (functions after bootstrap gates).
 */
final class Enrollment
{
    private static int $currentCourseId = 0;

    public static function setCurrentCourseId(int $courseId): void
    {
        self::$currentCourseId = max(0, $courseId);
        $GLOBALS['CURRENT_COURSE_ID'] = self::$currentCourseId;
    }

    public static function currentCourseId(): int
    {
        if (self::$currentCourseId > 0) {
            return self::$currentCourseId;
        }
        return (int) ($GLOBALS['CURRENT_COURSE_ID'] ?? 0);
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function currentCourse(): ?array
    {
        global $course;
        return is_array($course) ? $course : null;
    }

    public static function completionStatusFromPercentage(int $progressPercentage): string
    {
        $progressPercentage = max(0, min(100, $progressPercentage));
        if ($progressPercentage >= 100) {
            return 'completed';
        }
        if ($progressPercentage > 0) {
            return 'in_progress';
        }
        return 'not_started';
    }

    /**
     * JSON-or-HTML error response used by course auth bootstrap.
     *
     * @return never
     */
    public static function sendError(string $message, int $code = 500): void
    {
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower((string) $_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

        if ($isAjax) {
            if (!headers_sent()) {
                header('Content-Type: application/json; charset=utf-8');
                http_response_code($code);
            }
            echo json_encode([
                'success' => false,
                'message' => strip_tags($message),
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            exit;
        }

        if (!headers_sent()) {
            http_response_code($code);
        }
        die($message);
    }

    public static function checkAccess(int $courseId, ?int $userId = null): bool
    {
        $userId = self::resolveUserId($userId);
        if ($courseId <= 0 || $userId <= 0) {
            return false;
        }

        try {
            $db = self::pdo();
            if ($db === null) {
                return false;
            }

            // Subscription entitlement (typed owner preferred)
            if (class_exists(Access::class)) {
                if (!Access::hasAccess($userId, $courseId)) {
                    return false;
                }
            } elseif (function_exists('hasAccessToCourse') && !hasAccessToCourse($userId, $courseId)) {
                return false;
            }

            $stmt = $db->prepare("
                SELECT e.id, e.completion_status, c.is_active
                FROM enrollments e
                JOIN courses c ON e.course_id = c.id
                WHERE e.student_id = ? AND e.course_id = ?
            ");
            $stmt->execute([$userId, $courseId]);
            $enrollment = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;

            if (!is_array($enrollment)) {
                return false;
            }
            if (!(int) ($enrollment['is_active'] ?? 0)) {
                return false;
            }

            self::setCurrentCourseId($courseId);
            return true;
        } catch (\Throwable $e) {
            error_log('Course access check failed: ' . $e->getMessage());
            return false;
        }
    }

    public static function requireAccess(int $courseId, ?int $userId = null): void
    {
        if (self::checkAccess($courseId, $userId)) {
            return;
        }

        $audit = dirname(__DIR__, 2) . '/includes/audit_log.php';
        if (is_file($audit)) {
            require_once $audit;
        }
        $user = class_exists('SessionManager') ? \SessionManager::getCurrentUser() : null;
        if (class_exists('AuditLog')) {
            \AuditLog::log('course', 'unauthorized_access_attempt', is_array($user) ? ($user['id'] ?? null) : null, 'courses', $courseId, [
                'course_id' => $courseId,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        }

        $_SESSION['error_message'] = 'You do not have access to this course. Please enroll first.';
        $basePath = function_exists('getBasePath') ? rtrim((string) getBasePath(), '/') : '';
        if (!headers_sent()) {
            header('Location: ' . $basePath . '/student/courses.php');
        }
        exit;
    }

    public static function canAccessContent(int $courseId, mixed $contentId = null, ?int $userId = null): bool
    {
        if (!self::checkAccess($courseId, $userId)) {
            return false;
        }
        // Content-level access cannot widen course-level access. When no specific
        // content id is given, course-level `checkAccess` above is sufficient.
        if ($contentId === null || $contentId === '' || $contentId === 0) {
            return true;
        }
        // A concrete content id does not relax the course-level decision.
        return self::checkAccess($courseId, $userId);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function enrolledCourses(?int $userId = null, ?string $status = null): array
    {
        $userId = self::resolveUserId($userId);
        if ($userId <= 0) {
            return [];
        }

        try {
            $db = self::pdo();
            if ($db === null) {
                return [];
            }

            $query = "
                SELECT c.id, c.title, c.description, c.directory_name, e.enrollment_date, e.completion_status, e.completion_date
                FROM enrollments e
                JOIN courses c ON e.course_id = c.id
                WHERE e.student_id = ? AND c.is_active = 1
            ";
            $params = [$userId];
            if ($status !== null && $status !== '') {
                $query .= ' AND e.completion_status = ?';
                $params[] = $status;
            }
            $query .= ' ORDER BY e.enrollment_date DESC';

            $stmt = $db->prepare($query);
            $stmt->execute($params);
            $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            return is_array($rows) ? array_values($rows) : [];
        } catch (\Throwable $e) {
            error_log('Failed to get enrolled courses: ' . $e->getMessage());
            return [];
        }
    }

    public static function hasCompleted(int $courseId, ?int $userId = null): bool
    {
        $userId = self::resolveUserId($userId);
        if ($courseId <= 0 || $userId <= 0) {
            return false;
        }

        try {
            $db = self::pdo();
            if ($db === null) {
                return false;
            }
            $stmt = $db->prepare("
                SELECT 1
                FROM enrollments
                WHERE student_id = ? AND course_id = ? AND completion_status = 'completed'
                LIMIT 1
            ");
            $stmt->execute([$userId, $courseId]);
            return $stmt->fetchColumn() !== false;
        } catch (\Throwable $e) {
            error_log('Failed to check course completion: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function progress(int $courseId, ?int $userId = null): ?array
    {
        $userId = self::resolveUserId($userId);
        if ($courseId <= 0 || $userId <= 0) {
            return null;
        }

        try {
            $db = self::pdo();
            if ($db === null) {
                return null;
            }
            $stmt = $db->prepare("
                SELECT e.*, p.status as progress_status, p.completion_date, p.last_accessed
                FROM enrollments e
                LEFT JOIN progress p ON e.id = p.enrollment_id
                WHERE e.student_id = ? AND e.course_id = ?
                ORDER BY p.last_accessed DESC
                LIMIT 1
            ");
            $stmt->execute([$userId, $courseId]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            return is_array($row) ? $row : null;
        } catch (\Throwable $e) {
            error_log('Failed to get course progress: ' . $e->getMessage());
            return null;
        }
    }

    public static function verifyOwnership(int $courseId, ?int $userId = null): bool
    {
        $userId = self::resolveUserId($userId);
        if ($courseId <= 0 || $userId <= 0) {
            return false;
        }

        try {
            $db = self::pdo();
            if ($db === null) {
                return false;
            }
            $stmt = $db->prepare('SELECT id FROM courses WHERE id = ? AND instructor_id = ?');
            $stmt->execute([$courseId, $userId]);
            return $stmt->fetchColumn() !== false;
        } catch (\Throwable $e) {
            error_log('Failed to verify course ownership: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * @return array<string, int|float>
     */
    public static function enrollmentStats(int $courseId): array
    {
        $empty = [
            'total_enrollments' => 0,
            'completed_count' => 0,
            'in_progress_count' => 0,
            'completion_rate' => 0,
            'avg_completion_days' => 0,
        ];
        if ($courseId <= 0) {
            return $empty;
        }

        try {
            $db = self::pdo();
            if ($db === null) {
                return $empty;
            }

            $stmt = $db->prepare("
                SELECT
                    COUNT(*) as total_enrollments,
                    SUM(CASE WHEN completion_status = 'completed' THEN 1 ELSE 0 END) as completed_count,
                    SUM(CASE WHEN completion_status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_count,
                    AVG(CASE WHEN completion_date IS NOT NULL THEN DATEDIFF(completion_date, enrollment_date) ELSE NULL END) as avg_completion_days
                FROM enrollments
                WHERE course_id = ?
            ");
            $stmt->execute([$courseId]);
            $stats = $stmt->fetch(\PDO::FETCH_ASSOC) ?: [
                'total_enrollments' => 0,
                'completed_count' => 0,
                'in_progress_count' => 0,
                'avg_completion_days' => 0,
            ];

            $stats['completion_rate'] = ((int) ($stats['total_enrollments'] ?? 0)) > 0
                ? round(((int) ($stats['completed_count'] ?? 0) / (int) $stats['total_enrollments']) * 100, 1)
                : 0;

            return $stats;
        } catch (\Throwable $e) {
            error_log('Failed to get course enrollment stats: ' . $e->getMessage());
            return $empty;
        }
    }

    public static function updateProgress(int $userId, int $courseId, int $progressPercentage = 100): bool
    {
        if ($userId <= 0 || $courseId <= 0) {
            return false;
        }

        try {
            $db = self::pdo();
            if ($db === null) {
                return false;
            }

            $progressPercentage = max(0, min(100, $progressPercentage));
            $completionStatus = self::completionStatusFromPercentage($progressPercentage);

            $stmt = $db->prepare('SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?');
            $stmt->execute([$userId, $courseId]);
            $enrollment = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
            if (!is_array($enrollment)) {
                return false;
            }

            $stmt = $db->prepare("
                UPDATE enrollments
                SET progress_percentage = ?, completion_status = ?, last_accessed = NOW(), updated_at = NOW()
                WHERE student_id = ? AND course_id = ?
            ");
            $stmt->execute([$progressPercentage, $completionStatus, $userId, $courseId]);

            $isCompleted = $progressPercentage >= 100 ? 1 : 0;
            $stmt = $db->prepare("
                UPDATE progress
                SET status = ?,
                    completed = ?,
                    completion_date = CASE WHEN ? = 1 THEN COALESCE(completion_date, NOW()) ELSE completion_date END,
                    last_accessed = NOW(),
                    updated_at = NOW()
                WHERE enrollment_id = ?
            ");
            $stmt->execute([
                $completionStatus,
                $isCompleted,
                $isCompleted,
                $enrollment['id'],
            ]);

            if ($stmt->rowCount() === 0) {
                $stmt = $db->prepare("
                    INSERT INTO progress (
                        enrollment_id, student_id, course_id, status, completed, completion_date, last_accessed, created_at
                    )
                    VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())
                ");
                $stmt->execute([
                    $enrollment['id'],
                    $userId,
                    $courseId,
                    $completionStatus,
                    $isCompleted,
                    $isCompleted ? date('Y-m-d H:i:s') : null,
                ]);
            }

            return true;
        } catch (\Throwable $e) {
            error_log('Error updating course progress: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Resolve plan max_courses limit for a student, if enforceable.
     *
     * @return array{plan_id: int, plan_name: string, max_courses: int}|null
     */
    public static function resolveCourseLimit(\PDO $db, int $userId): ?array
    {
        if ($userId <= 0) {
            return null;
        }

        $enabled = class_exists(\EduBasic\Subscription\System::class)
            ? \EduBasic\Subscription\System::isEnabled()
            : (function_exists('isSubscriptionSystemEnabled') && isSubscriptionSystemEnabled());
        if (!$enabled) {
            return null;
        }

        $subscription = class_exists(\EduBasic\Subscription\UserSubscriptions::class)
            ? \EduBasic\Subscription\UserSubscriptions::current($userId)
            : (function_exists('getUserSubscription') ? getUserSubscription($userId) : null);
        $planId = (int) (is_array($subscription) ? ($subscription['plan_id'] ?? 0) : 0);
        if ($planId <= 0) {
            return null;
        }

        $plan = class_exists(\EduBasic\Subscription\Plans::class)
            ? \EduBasic\Subscription\Plans::find($planId, true)
            : (function_exists('getSubscriptionPlan') ? getSubscriptionPlan($planId, true) : null);

        if (!is_array($plan)) {
            $stmt = $db->prepare(
                'SELECT id, name, max_courses FROM subscription_plans WHERE id = ? AND is_active = 1 LIMIT 1'
            );
            $stmt->execute([$planId]);
            $plan = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
        }

        if (!is_array($plan)) {
            return null;
        }

        $maxCourses = isset($plan['max_courses']) ? (int) $plan['max_courses'] : -1;
        if ($maxCourses < 0) {
            return null; // -1 means unlimited
        }

        return [
            'plan_id' => (int) ($plan['id'] ?? $planId),
            'plan_name' => (string) ($plan['name'] ?? 'Current plan'),
            'max_courses' => $maxCourses,
        ];
    }

    /**
     * Enroll a student in a course (enrollment + initial progress row).
     *
     * @return array<string, mixed>
     */
    public static function enroll(int $userId, int $courseId): array
    {
        if ($userId <= 0 || $courseId <= 0) {
            return ['success' => false, 'message' => 'Invalid user or course ID'];
        }

        $db = self::pdo();
        if ($db === null) {
            return ['success' => false, 'message' => 'System error during enrollment'];
        }

        try {
            $stmt = $db->prepare('SELECT id, title, is_active FROM courses WHERE id = ?');
            $stmt->execute([$courseId]);
            $course = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;

            if (!is_array($course) || !(int) ($course['is_active'] ?? 0)) {
                return ['success' => false, 'message' => 'Course not found or inactive'];
            }

            if (class_exists(Access::class)) {
                if (!Access::hasAccess($userId, $courseId)) {
                    return ['success' => false, 'message' => 'Subscription required'];
                }
            } elseif (function_exists('hasAccessToCourse') && !hasAccessToCourse($userId, $courseId)) {
                return ['success' => false, 'message' => 'Subscription required'];
            }

            $db->beginTransaction();

            // Serialize enrollment writes per user to prevent race-condition limit bypass.
            $stmt = $db->prepare('SELECT id, role FROM users WHERE id = ? LIMIT 1 FOR UPDATE');
            $stmt->execute([$userId]);
            $userRow = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
            if (!is_array($userRow)) {
                $db->rollBack();
                return ['success' => false, 'message' => 'User not found'];
            }
            if (strtolower((string) ($userRow['role'] ?? '')) !== 'student') {
                $db->rollBack();
                return ['success' => false, 'message' => 'Only student accounts can enroll in courses'];
            }

            // Lock this enrollment pair to avoid duplicate rows from rapid double-submits.
            $stmt = $db->prepare(
                'SELECT id FROM enrollments WHERE student_id = ? AND course_id = ? LIMIT 1 FOR UPDATE'
            );
            $stmt->execute([$userId, $courseId]);
            $existingEnrollment = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;

            if (is_array($existingEnrollment)) {
                $db->rollBack();
                return [
                    'success' => false,
                    'message' => 'Already enrolled',
                    'enrollment_id' => $existingEnrollment['id'],
                ];
            }

            $courseLimit = self::resolveCourseLimit($db, $userId);
            if ($courseLimit !== null) {
                $stmt = $db->prepare("
                    SELECT COUNT(DISTINCT e.course_id)
                    FROM enrollments e
                    JOIN courses c ON c.id = e.course_id
                    WHERE e.student_id = ? AND c.is_active = 1
                ");
                $stmt->execute([$userId]);
                $currentEnrolled = (int) $stmt->fetchColumn();

                if ($currentEnrolled >= (int) $courseLimit['max_courses']) {
                    $db->rollBack();
                    return [
                        'success' => false,
                        'message' => 'You reached your plan course limit (' . (int) $courseLimit['max_courses']
                            . '). Upgrade your plan to enroll in more courses.',
                        'error_code' => 'plan_course_limit_reached',
                        'limit' => (int) $courseLimit['max_courses'],
                        'current' => $currentEnrolled,
                    ];
                }
            }

            $stmt = $db->prepare(
                "INSERT INTO enrollments (student_id, course_id, enrollment_date, completion_status)
                 VALUES (?, ?, NOW(), 'not_started')"
            );
            $stmt->execute([$userId, $courseId]);
            $enrollmentId = (int) $db->lastInsertId();

            if ($enrollmentId <= 0) {
                $db->rollBack();
                return ['success' => false, 'message' => 'Failed to create enrollment record'];
            }

            // Ensure My Progress has an initial row immediately after enrollment.
            $stmt = $db->prepare("
                INSERT INTO progress
                (enrollment_id, student_id, course_id, status, completed, time_spent_minutes, last_accessed, created_at)
                VALUES (?, ?, ?, 'not_started', 0, 0, NOW(), NOW())
            ");
            $stmt->execute([$enrollmentId, $userId, $courseId]);

            $db->commit();

            return [
                'success' => true,
                'message' => 'Successfully enrolled',
                'enrollment_id' => $enrollmentId,
                'course_title' => $course['title'],
            ];
        } catch (\PDOException $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            // Duplicate-key protection when DB unique index is active.
            if ((string) $e->getCode() === '23000') {
                try {
                    $stmt = $db->prepare(
                        'SELECT id FROM enrollments WHERE student_id = ? AND course_id = ? LIMIT 1'
                    );
                    $stmt->execute([$userId, $courseId]);
                    $existingEnrollment = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
                    if (is_array($existingEnrollment)) {
                        return [
                            'success' => false,
                            'message' => 'Already enrolled',
                            'enrollment_id' => $existingEnrollment['id'],
                        ];
                    }
                } catch (\Throwable $ignored) {
                    error_log('Enrollment duplicate lookup failed: ' . $ignored->getMessage());
                }
            }

            error_log('Enrollment Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'System error during enrollment'];
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            error_log('Enrollment Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'System error during enrollment'];
        }
    }

    private static function resolveUserId(?int $userId): int
    {
        if ($userId !== null && $userId > 0) {
            return $userId;
        }
        if (class_exists('SessionManager')) {
            $user = \SessionManager::getCurrentUser();
            if (is_array($user)) {
                return (int) ($user['id'] ?? 0);
            }
        }
        return (int) ($_SESSION['user_id'] ?? 0);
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
