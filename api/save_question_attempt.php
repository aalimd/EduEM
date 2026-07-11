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
require_once __DIR__ . '/../includes/student_question_attempts.php';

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

$db = getDB();
if (!studentQuestionAttemptsTableExists($db)) {
    ApiResponse::sendError('Question review is not available yet.', 'FEATURE_UNAVAILABLE', [], 503);
}

$result = recordStudentQuestionAttempt($db, (int) $user['id'], [
    'course_id' => (int) ($_POST['course_id'] ?? 0),
    'question_key' => (string) ($_POST['question_key'] ?? ''),
    'question_prompt' => (string) ($_POST['question_prompt'] ?? ''),
    'selected_answer_key' => (string) ($_POST['selected_answer_key'] ?? ''),
    'selected_answer_text' => (string) ($_POST['selected_answer_text'] ?? ''),
    'correct_answer_key' => (string) ($_POST['correct_answer_key'] ?? ''),
    'correct_answer_text' => (string) ($_POST['correct_answer_text'] ?? ''),
    'explanation' => (string) ($_POST['explanation'] ?? ''),
    'slide_id' => (string) ($_POST['slide_id'] ?? ''),
    'slide_index' => $_POST['slide_index'] ?? null,
    'nav_label' => (string) ($_POST['nav_label'] ?? ''),
    'is_correct' => (int) ($_POST['is_correct'] ?? 0) === 1,
]);

if (!$result['success']) {
    $status = (($result['reason'] ?? '') === 'subscription_required' || ($result['reason'] ?? '') === 'enrollment_required') ? 403 : 422;
    ApiResponse::sendError((string) ($result['message'] ?? 'Could not record question attempt.'), 'QUESTION_ATTEMPT_FAILED', [
        'reason' => $result['reason'] ?? null,
    ], $status);
}

ApiResponse::sendSuccess('Question attempt recorded.', [
    'attempt_id' => $result['attempt_id'] ?? null,
]);
