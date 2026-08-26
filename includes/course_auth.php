<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Enhanced Course Authentication System
 * Provides secure access control for course content
 * Compatible with Hostinger shared hosting
 *
 * Include-time gate + helpers now owned by EduBasic\Course\PageAuth / Enrollment.
 */

/**
 * Send authentication error with JSON support for AJAX
 * IMPORTANT: This function must be defined at the top because it's used in error handlers.
 */
if (!function_exists('sendCourseAuthError')) {
    function sendCourseAuthError($message, $code = 500)
    {
        if (class_exists(\EduBasic\Course\Enrollment::class)) {
            \EduBasic\Course\Enrollment::sendError((string) $message, (int) $code);
            return;
        }
        if (!headers_sent()) {
            http_response_code((int) $code);
            header('Content-Type: text/plain; charset=utf-8');
        }
        echo (string) $message;
        exit;
    }
}

// Include required dependencies with error handling FIRST
try {
    require_once __DIR__ . '/../bootstrap.php';
    require_once __DIR__ . '/base_path.php';
} catch (Exception $e) {
    error_log('Course auth: Failed to include required files: ' . $e->getMessage());
    sendCourseAuthError('Configuration error. Please contact administrator.', 500);
}

// Fallback function for subscription system check (if Content/System not loaded)
if (!function_exists('isSubscriptionSystemEnabled')) {
    function isSubscriptionSystemEnabled()
    {
        if (class_exists(\EduBasic\Subscription\System::class)) {
            return \EduBasic\Subscription\System::isEnabled();
        }
        try {
            if (function_exists('getSystemSetting')) {
                return getSystemSetting('subscription_system_enabled', 'false') === 'true';
            }
        } catch (Exception $e) {
            error_log('Error checking subscription system status: ' . $e->getMessage());
        }

        return class_exists('EnvLoader') ? EnvLoader::get('SUBSCRIPTION_SYSTEM_ENABLED', 'false') === 'true' : false;
    }
}

// Run include-time course page gate (login + resolve + access). May exit.
$current_directory = '';
$course_id = null;
$course = null;
$has_access = false;

try {
    if (!class_exists(\EduBasic\Course\PageAuth::class)) {
        throw new RuntimeException('Course auth classes unavailable. Deploy src/ and/or run composer install.');
    }
    $ctx = \EduBasic\Course\PageAuth::bootstrapPage();
    $current_directory = $ctx['directory'];
    $course_id = $ctx['course_id'];
    $course = $ctx['course'];
    $has_access = (bool) $ctx['has_access'];
} catch (Throwable $e) {
    if (class_exists(\EduBasic\Course\PageAuth::class)) {
        \EduBasic\Course\PageAuth::renderBootstrapError($e);
    }
    sendCourseAuthError('Course access error. Please try again later.', 500);
}

/**
 * Helper function to check if user is admin
 * Only declare if not already declared in auth.php
 */
if (!function_exists('isUserAdmin')) {
    function isUserAdmin()
    {
        if (class_exists(\EduBasic\Auth\Access::class)) {
            return \EduBasic\Auth\Access::isAdmin();
        }
        $user = SessionManager::getCurrentUser();
        return $user && ($user['role'] ?? '') === 'admin';
    }
}

/**
 * Helper function to get current course data
 */
function getCurrentCourse(): ?array
{
    return \EduBasic\Course\Enrollment::currentCourse();
}

/**
 * Update course progress
 */
function updateCourseProgress($userId, $courseId, $progressPercentage = 100)
{
    return \EduBasic\Course\Enrollment::updateProgress((int) $userId, (int) $courseId, (int) $progressPercentage);
}

// Set security headers early, before any potential output
if (!headers_sent()) {
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('X-XSS-Protection: 1; mode=block');
}

// Global variable to store current course ID
global $CURRENT_COURSE_ID;
$CURRENT_COURSE_ID = $course_id;
\EduBasic\Course\Enrollment::setCurrentCourseId((int) $course_id);

/**
 * Check if user has access to a course
 */
function checkCourseAccess($courseId, $userId = null)
{
    return \EduBasic\Course\Enrollment::checkAccess(
        (int) $courseId,
        $userId !== null ? (int) $userId : null
    );
}

/**
 * Get current course ID
 */
function getCurrentCourseId(): int
{
    return \EduBasic\Course\Enrollment::currentCourseId();
}

/**
 * Require course access or redirect
 */
function requireCourseAccess($courseId, $userId = null): void
{
    \EduBasic\Course\Enrollment::requireAccess(
        (int) $courseId,
        $userId !== null ? (int) $userId : null
    );
}

/**
 * Check if user can access course content
 */
function canAccessCourseContent($courseId, $contentId = null, $userId = null)
{
    return \EduBasic\Course\Enrollment::canAccessContent(
        (int) $courseId,
        $contentId,
        $userId !== null ? (int) $userId : null
    );
}

/**
 * Get user's enrolled courses
 */
function getUserEnrolledCourses($userId = null, $status = null)
{
    return \EduBasic\Course\Enrollment::enrolledCourses(
        $userId !== null ? (int) $userId : null,
        $status !== null ? (string) $status : null
    );
}

/**
 * Check if user has completed a course
 */
function hasCompletedCourse($courseId, $userId = null)
{
    return \EduBasic\Course\Enrollment::hasCompleted(
        (int) $courseId,
        $userId !== null ? (int) $userId : null
    );
}

/**
 * Get course progress for user
 */
function getCourseProgress($courseId, $userId = null)
{
    return \EduBasic\Course\Enrollment::progress(
        (int) $courseId,
        $userId !== null ? (int) $userId : null
    );
}

/**
 * Verify course ownership (for instructors)
 */
function verifyCourseOwnership($courseId, $userId = null)
{
    return \EduBasic\Course\Enrollment::verifyOwnership(
        (int) $courseId,
        $userId !== null ? (int) $userId : null
    );
}

/**
 * Get course enrollment statistics
 */
function getCourseEnrollmentStats($courseId)
{
    return \EduBasic\Course\Enrollment::enrollmentStats((int) $courseId);
}

/**
 * Get the base path for redirects
 * Note: canonical implementation is includes/base_path.php :: getBasePath().
 * This fallback only triggers if base_path.php is missing; when present the
 * early require_once at top of this file ensures that canonical is used.
 */
if (!function_exists('getBasePath')) {
    function getBasePath()
    {
        $scriptPath = function_exists('getNormalizedScriptName')
            ? getNormalizedScriptName()
            : ($_SERVER['SCRIPT_NAME'] ?? '');

        if (empty($scriptPath) || $scriptPath === '/') {
            return '';
        }

        $basePath = preg_replace('#/courses/.*$#', '', $scriptPath);

        if ($basePath !== '') {
            $basePath = rtrim($basePath, '/');
        }

        return $basePath;
    }
}

// User has access
if (!defined('COURSE_ACCESS_GRANTED')) {
    define('COURSE_ACCESS_GRANTED', true);
}
