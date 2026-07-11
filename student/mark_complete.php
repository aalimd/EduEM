<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Mark course as complete (AJAX endpoint)
 */

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/api_response.php';
require_once __DIR__ . '/../includes/progress_service.php';
require_once __DIR__ . '/../includes/certificate_functions.php';

$user = getCurrentUser();
requireFullActivation();
$user = getCurrentUser();

if (!$user || ($user['role'] ?? '') !== 'student') {
    ApiResponse::sendError('Access denied.', 'ACCESS_DENIED', [], 403);
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    ApiResponse::sendError('Invalid request method', 'INVALID_METHOD', [], 405);
}

if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
    ApiResponse::sendError('Invalid security token', 'INVALID_CSRF', [], 403);
}

$db = getDB();
$courseId = isset($_POST['course_id']) ? (int) $_POST['course_id'] : 0;

if ($courseId <= 0) {
    ApiResponse::sendError('Course ID is required.', 'INVALID_COURSE_ID', [], 400);
}

try {
    $progressService = new ProgressService($db);
    $result = $progressService->markComplete((int) $user['id'], $courseId);

    if (!$result['success']) {
        ApiResponse::sendError($result['message'], 'COMPLETION_FAILED');
    }

    $courseTitle = null;
    $certificateAvailable = (bool) ($result['certificate_generated'] ?? false);
    try {
        $courseStmt = $db->prepare("SELECT title FROM courses WHERE id = ?");
        $courseStmt->execute([$courseId]);
        $courseTitle = $courseStmt->fetchColumn() ?: null;
    } catch (Exception $courseLookupError) {
        error_log("mark_complete.php course lookup failed: " . $courseLookupError->getMessage());
    }

    if (!$certificateAvailable && function_exists('getCertificateForUserCourse')) {
        $certificateAvailable = (bool) getCertificateForUserCourse((int) $user['id'], $courseId);
    }

    ApiResponse::sendSuccess($result['message'], [
        'certificate_generated' => $result['certificate_generated'] ?? false,
        'certificate_available' => $certificateAvailable,
        'enrollment_id' => $result['enrollment_id'] ?? null,
        'already_completed' => (bool) ($result['already_completed'] ?? false),
        'course_title' => $courseTitle,
    ]);
} catch (Exception $e) {
    error_log("mark_complete.php error: " . $e->getMessage());
    ApiResponse::sendError('An error occurred while marking course as complete', 'SERVER_ERROR', [], 500);
}
