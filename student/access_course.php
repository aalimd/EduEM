<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Course Access Handler
 * Redirect-based approach to avoid direct access issues
 */

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/course_publication.php';
require_once __DIR__ . '/../includes/course_url_resolver.php';
requireFullActivation();

$user = getCurrentUser();
if (!$user || ($user['role'] ?? '') !== 'student') {
    $redirects = [
        'admin' => '../admin/dashboard.php',
        'instructor' => '../instructor/dashboard.php',
        'supervisor' => '../supervisor/dashboard.php',
        'mentor' => '../mentor/dashboard.php',
    ];
    $target = $redirects[$user['role'] ?? ''] ?? '../auth/login.php';
    header('Location: ' . $target);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    header('Location: courses.php?error=invalid_request');
    exit;
}

if (!isset($_GET['course'])) {
    header('Location: courses.php?error=invalid_request');
    exit;
}

$course_directory = trim((string) $_GET['course']);
$launchParams = function_exists('filterStudentCourseLaunchParams')
    ? filterStudentCourseLaunchParams($_GET)
    : [];
if ($course_directory === '' || $course_directory !== basename($course_directory)) {
    header('Location: courses.php?error=invalid_course');
    exit;
}

try {
    $db = getDB();

    // Find course in database by directory name
    $stmt = $db->prepare("SELECT * FROM courses WHERE directory_name = ? AND is_active = 1 ORDER BY updated_at DESC, id DESC LIMIT 1");
    $stmt->execute([$course_directory]);
    $course = $stmt->fetch();

    if (!$course) {
        header('Location: courses.php?error=course_not_found');
        exit;
    }

    // Check if user is enrolled in this course
    $stmt = $db->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?");
    $stmt->execute([$user['id'], $course['id']]);
    $enrollment = $stmt->fetch();

    $hasAccess = function_exists('hasAccessToCourse') ? hasAccessToCourse($user['id'], $course['id']) : true;

    if (!$hasAccess) {
        $returnTarget = buildStudentCourseLaunchUrl(
            (int) $course['id'],
            $course_directory,
            (string) ($course['html_content'] ?? ''),
            $launchParams
        );
        if (function_exists('sanitizeInternalRedirectTarget')) {
            $sanitizedReturnTarget = sanitizeInternalRedirectTarget($returnTarget);
            if ($sanitizedReturnTarget !== null) {
                $_SESSION['redirect_after_activation'] = $sanitizedReturnTarget;
            }
        }
        header('Location: subscription.php?error=subscription_required&course_id=' . (int) ($course['id'] ?? 0) . '&course=' . urlencode((string) ($course['title'] ?? $course_directory)));
        exit;
    }

    if (!$enrollment) {
        header('Location: courses.php?error=enrollment_required&course_id=' . (int) ($course['id'] ?? 0) . '&course=' . urlencode((string) ($course['title'] ?? $course_directory)));
        exit;
    }

    // Log successful access
    error_log("Course access granted via redirect: User {$user['id']} accessing course {$course['id']} ({$course_directory})");

    if (!isCourseStudentLaunchable((string) ($course['directory_name'] ?? ''), (string) ($course['html_content'] ?? ''))) {
        header('Location: courses.php?error=course_not_found');
        exit;
    }

    $resolvedCourseUrl = appendQueryParamsToStudentUrl(
        resolveStudentCourseUrl((int) $course['id'], $course_directory, (string) ($course['html_content'] ?? '')),
        $launchParams
    );

    header('Location: ' . $resolvedCourseUrl);
    exit;

} catch (Exception $e) {
    error_log("Course access error: " . $e->getMessage());
    header('Location: courses.php?error=system_error');
    exit;
}
?>
