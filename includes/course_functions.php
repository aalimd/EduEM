<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Course Helper Functions
 * General purpose functions for course management and enrollment
 */

$__edubasicComposer = dirname(__DIR__) . '/vendor/autoload.php';
if (is_file($__edubasicComposer)) {
    require_once $__edubasicComposer;
}
unset($__edubasicComposer);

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
    if (!$db instanceof PDO) {
        return null;
    }
    return \EduBasic\Course\Enrollment::resolveCourseLimit($db, (int) $userId);
}

/**
 * Enroll a user in a course
 * Handles both the enrollment record and the initial progress record
 *
 * BC wrapper — implementation: EduBasic\Course\Enrollment::enroll
 *
 * @param int $userId User ID
 * @param int $courseId Course ID
 * @return array Result with success status and message
 */
function enrollUser($userId, $courseId)
{
    return \EduBasic\Course\Enrollment::enroll((int) $userId, (int) $courseId);
}
