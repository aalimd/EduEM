<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once __DIR__ . '/../includes/cors_helper.php';
setSecureCORSHeaders();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/api_response.php';
require_once __DIR__ . '/../includes/course_bookmarks.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    ApiResponse::sendError('Method not allowed.', 'METHOD_NOT_ALLOWED', [], 405);
}

requireFullActivation();
$user = getCurrentUser();

if (!$user || strtolower((string) ($user['role'] ?? '')) !== 'student') {
    ApiResponse::forbidden('Student access required.');
}

$csrfToken = (string) ($_POST['csrf_token'] ?? '');
if ($csrfToken === '' || !validateCSRFToken($csrfToken)) {
    ApiResponse::sendError('Invalid security token.', 'INVALID_CSRF', [], 403);
}

$courseId = (int) ($_POST['course_id'] ?? 0);
$slideId = (string) ($_POST['slide_id'] ?? '');
$slideKind = (string) ($_POST['slide_kind'] ?? 'content');
$navLabel = (string) ($_POST['nav_label'] ?? '');
$slideIndex = $_POST['slide_index'] ?? null;

if ($courseId <= 0) {
    ApiResponse::sendError('Invalid course ID.', 'INVALID_COURSE_ID', [], 422);
}

$db = getDB();
if (!courseBookmarksTableExists($db)) {
    ApiResponse::sendError('Bookmark feature is not available yet.', 'FEATURE_UNAVAILABLE', [], 503);
}

$access = courseBookmarkCheckAccess($db, (int) $user['id'], $courseId);
if (!$access['allowed']) {
    $messageMap = [
        'subscription_required' => 'Active subscription required for this course.',
        'enrollment_required' => 'Please enroll in this course first.',
    ];

    ApiResponse::sendError($messageMap[$access['reason']] ?? 'Access denied.', 'FORBIDDEN', ['reason' => $access['reason']], 403);
}

$result = toggleCourseSlideBookmark(
    $db,
    (int) $user['id'],
    $courseId,
    $slideId,
    $slideKind,
    $navLabel,
    is_numeric($slideIndex) ? (int) $slideIndex : null
);

if (!$result['success']) {
    ApiResponse::sendError((string) ($result['message'] ?? 'Could not update bookmark.'), 'BOOKMARK_UPDATE_FAILED', [], 422);
}

ApiResponse::sendSuccess(
    $result['bookmarked'] ? 'Slide saved to My Clinical Pearls.' : 'Slide removed from My Clinical Pearls.',
    [
        'bookmarked' => (bool) $result['bookmarked'],
        'bookmark_id' => $result['bookmark_id'],
        'slide_id' => (string) $result['slide_id'],
        'course_id' => $courseId,
    ]
);
