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

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    ApiResponse::sendError('Method not allowed.', 'METHOD_NOT_ALLOWED', [], 405);
}

requireFullActivation();
$user = getCurrentUser();

if (!$user || strtolower((string) ($user['role'] ?? '')) !== 'student') {
    ApiResponse::forbidden('Student access required.');
}

$db = getDB();
if (!courseBookmarksTableExists($db)) {
    ApiResponse::sendSuccess('Bookmark feature unavailable.', [
        'bookmarks' => [],
        'slide_ids' => [],
        'feature_available' => false,
    ]);
}

$courseId = isset($_GET['course_id']) ? (int) $_GET['course_id'] : 0;
$limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 12;
$limit = max(1, min($limit, 50));

if ($courseId > 0) {
    $access = courseBookmarkCheckAccess($db, (int) $user['id'], $courseId);
    if (!$access['allowed']) {
        $messageMap = [
            'subscription_required' => 'Active subscription required for this course.',
            'enrollment_required' => 'Please enroll in this course first.',
        ];

        ApiResponse::sendError($messageMap[$access['reason']] ?? 'Access denied.', 'FORBIDDEN', ['reason' => $access['reason']], 403);
    }

    $bookmarks = getCourseSlideBookmarks($db, (int) $user['id'], $courseId, $limit);
    $slideIds = array_values(array_map(static function (array $bookmark): string {
        return (string) ($bookmark['slide_id'] ?? '');
    }, $bookmarks));

    ApiResponse::sendSuccess('Bookmarks loaded.', [
        'bookmarks' => $bookmarks,
        'slide_ids' => $slideIds,
        'feature_available' => true,
        'course_id' => $courseId,
    ]);
}

$bookmarks = getCourseSlideBookmarks($db, (int) $user['id'], null, $limit);
ApiResponse::sendSuccess('Bookmarks loaded.', [
    'bookmarks' => $bookmarks,
    'slide_ids' => [],
    'feature_available' => true,
]);
