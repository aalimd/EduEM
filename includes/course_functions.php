<?php
/**
 * Course Helper Functions
 * General purpose functions for course management and enrollment
 */

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/subscription_functions.php';

/**
 * Resolve user's effective course-enrollment limit from active subscription plan.
 * Returns null when no enforceable limit is applicable.
 *
 * @param PDO $db
 * @param int $userId
 * @return array|null
 */
function resolveUserCourseLimit($db, $userId)
{
    $userId = (int) $userId;
    if ($userId <= 0) {
        return null;
    }

    if (!function_exists('isSubscriptionSystemEnabled') || !isSubscriptionSystemEnabled()) {
        return null;
    }

    if (!function_exists('getUserSubscription')) {
        return null;
    }

    $subscription = getUserSubscription($userId);
    $planId = (int) ($subscription['plan_id'] ?? 0);
    if ($planId <= 0) {
        return null;
    }

    $plan = null;
    if (function_exists('getSubscriptionPlan')) {
        $plan = getSubscriptionPlan($planId, true);
    }

    if (!$plan) {
        $stmt = $db->prepare("SELECT id, name, max_courses FROM subscription_plans WHERE id = ? AND is_active = 1 LIMIT 1");
        $stmt->execute([$planId]);
        $plan = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    if (!$plan) {
        return null;
    }

    $maxCourses = isset($plan['max_courses']) ? (int) $plan['max_courses'] : -1;
    if ($maxCourses < 0) {
        return null; // -1 means unlimited
    }

    return [
        'plan_id' => (int) ($plan['id'] ?? $planId),
        'plan_name' => (string) ($plan['name'] ?? 'Current plan'),
        'max_courses' => $maxCourses
    ];
}

/**
 * Enroll a user in a course
 * Handles both the enrollment record and the initial progress record
 * 
 * @param int $userId User ID
 * @param int $courseId Course ID
 * @return array Result with success status and message
 */
function enrollUser($userId, $courseId)
{
    if (!$userId || !$courseId) {
        return ['success' => false, 'message' => 'Invalid user or course ID'];
    }

    try {
        $db = getDB();

        // Check if course exists and is active
        $stmt = $db->prepare("SELECT id, title, is_active FROM courses WHERE id = ?");
        $stmt->execute([$courseId]);
        $course = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$course || !$course['is_active']) {
            return ['success' => false, 'message' => 'Course not found or inactive'];
        }

        if (function_exists('hasAccessToCourse') && !hasAccessToCourse($userId, $courseId)) {
            return ['success' => false, 'message' => 'Subscription required'];
        }

        $db->beginTransaction();

        // Serialize enrollment writes per user to prevent race-condition limit bypass.
        $stmt = $db->prepare("SELECT id, role FROM users WHERE id = ? LIMIT 1 FOR UPDATE");
        $stmt->execute([$userId]);
        $userRow = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$userRow) {
            $db->rollBack();
            return ['success' => false, 'message' => 'User not found'];
        }
        if (strtolower((string) ($userRow['role'] ?? '')) !== 'student') {
            $db->rollBack();
            return ['success' => false, 'message' => 'Only student accounts can enroll in courses'];
        }

        // Lock this enrollment pair to avoid duplicate rows from rapid double-submits.
        $stmt = $db->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ? LIMIT 1 FOR UPDATE");
        $stmt->execute([$userId, $courseId]);
        $existingEnrollment = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existingEnrollment) {
            $db->rollBack();
            return ['success' => false, 'message' => 'Already enrolled', 'enrollment_id' => $existingEnrollment['id']];
        }

        // Enforce per-plan max_courses limit.
        $courseLimit = resolveUserCourseLimit($db, $userId);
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
                    'message' => 'You reached your plan course limit (' . (int) $courseLimit['max_courses'] . '). Upgrade your plan to enroll in more courses.',
                    'error_code' => 'plan_course_limit_reached',
                    'limit' => (int) $courseLimit['max_courses'],
                    'current' => $currentEnrolled
                ];
            }
        }

        $stmt = $db->prepare("INSERT INTO enrollments (student_id, course_id, enrollment_date, completion_status) VALUES (?, ?, NOW(), 'not_started')");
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
            'course_title' => $course['title']
        ];

    } catch (PDOException $e) {
        if (isset($db) && $db instanceof PDO && $db->inTransaction()) {
            $db->rollBack();
        }

        // Duplicate-key protection when DB unique index is active.
        if ((string) $e->getCode() === '23000') {
            try {
                $stmt = $db->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ? LIMIT 1");
                $stmt->execute([$userId, $courseId]);
                $existingEnrollment = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($existingEnrollment) {
                    return ['success' => false, 'message' => 'Already enrolled', 'enrollment_id' => $existingEnrollment['id']];
                }
            } catch (Exception $ignored) {
                error_log('Enrollment duplicate lookup failed: ' . $ignored->getMessage());
            }
        }

        error_log("Enrollment Error: " . $e->getMessage());
        return ['success' => false, 'message' => 'System error during enrollment'];
    } catch (Exception $e) {
        if (isset($db) && $db instanceof PDO && $db->inTransaction()) {
            $db->rollBack();
        }
        error_log("Enrollment Error: " . $e->getMessage());
        return ['success' => false, 'message' => 'System error during enrollment'];
    }
}
