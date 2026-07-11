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
require_once __DIR__ . '/../includes/student_notes.php';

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
if (!studentNotesTableExists($db)) {
    ApiResponse::sendSuccess('Notes feature unavailable.', [
        'notes' => [],
        'feature_available' => false,
    ]);
}

$courseId = isset($_GET['course_id']) ? (int) $_GET['course_id'] : 0;
$limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 50;
$limit = max(1, min($limit, 250));

if ($courseId > 0 && function_exists('courseBookmarkCheckAccess')) {
    $access = courseBookmarkCheckAccess($db, (int) $user['id'], $courseId);
    if (!$access['allowed']) {
        $messageMap = [
            'subscription_required' => 'Active subscription required for this course.',
            'enrollment_required' => 'Please enroll in this course first.',
        ];

        ApiResponse::sendError($messageMap[$access['reason']] ?? 'Access denied.', 'FORBIDDEN', ['reason' => $access['reason']], 403);
    }
}

$notes = getStudentNotes($db, (int) $user['id'], $courseId > 0 ? $courseId : null, $limit);
ApiResponse::sendSuccess('Study notes loaded.', [
    'notes' => $notes,
    'feature_available' => true,
    'course_id' => $courseId > 0 ? $courseId : null,
]);
