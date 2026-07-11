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
$scopeType = (string) ($_POST['scope_type'] ?? 'slide');
$slideId = (string) ($_POST['slide_id'] ?? '');
$slideKind = (string) ($_POST['slide_kind'] ?? 'content');
$navLabel = (string) ($_POST['nav_label'] ?? '');
$slideIndex = $_POST['slide_index'] ?? null;
$noteText = (string) ($_POST['note_text'] ?? '');

if ($courseId <= 0) {
    ApiResponse::sendError('Invalid course ID.', 'INVALID_COURSE_ID', [], 422);
}

$db = getDB();
if (!studentNotesTableExists($db)) {
    ApiResponse::sendError('Study notes are not available yet.', 'FEATURE_UNAVAILABLE', [], 503);
}

$result = saveStudentNote(
    $db,
    (int) $user['id'],
    $courseId,
    $scopeType,
    $noteText,
    $slideId,
    $slideKind,
    is_numeric($slideIndex) ? (int) $slideIndex : null,
    $navLabel
);

if (!$result['success']) {
    $status = (($result['reason'] ?? '') === 'subscription_required' || ($result['reason'] ?? '') === 'enrollment_required') ? 403 : 422;
    ApiResponse::sendError((string) ($result['message'] ?? 'Could not save study note.'), 'NOTE_SAVE_FAILED', [
        'reason' => $result['reason'] ?? null,
    ], $status);
}

ApiResponse::sendSuccess('Study note saved.', [
    'note' => $result['note'] ?? null,
]);
