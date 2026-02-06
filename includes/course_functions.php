<?php
/**
 * Course Helper Functions
 * General purpose functions for course management and enrollment
 */

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/subscription_functions.php';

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

        // Lock this enrollment pair to avoid duplicate rows from rapid double-submits.
        $stmt = $db->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ? LIMIT 1 FOR UPDATE");
        $stmt->execute([$userId, $courseId]);
        $existingEnrollment = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existingEnrollment) {
            $db->rollBack();
            return ['success' => false, 'message' => 'Already enrolled', 'enrollment_id' => $existingEnrollment['id']];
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
