<?php
/**
 * Mark course as complete (AJAX endpoint)
 */

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/api_response.php';
require_once __DIR__ . '/../includes/progress_service.php';

$user = getCurrentUser();
if (!$user || ($user['role'] !== 'student' && $user['role'] !== 'admin')) {
    ApiResponse::sendError('Access denied.', 'ACCESS_DENIED', [], 403);
}

requireFullActivation();

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    ApiResponse::sendError('Invalid request method', 'INVALID_METHOD', [], 405);
}

if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
    ApiResponse::sendError('Invalid security token', 'INVALID_CSRF', [], 403);
}

$db = getDB();
$courseId = isset($_POST['course_id']) ? (int) $_POST['course_id'] : 0;

// Backward compatibility: derive course from referer when course_id was not posted.
if ($courseId <= 0) {
    $referer = (string) ($_SERVER['HTTP_REFERER'] ?? '');
    if ($referer !== '') {
        $path = parse_url($referer, PHP_URL_PATH);
        $segments = explode('/', trim((string) $path, '/'));
        $courseDirectory = null;
        for ($i = 0; $i < count($segments) - 1; $i++) {
            if ($segments[$i] === 'courses' && isset($segments[$i + 1])) {
                $courseDirectory = $segments[$i + 1];
                break;
            }
        }

        if ($courseDirectory) {
            $stmt = $db->prepare("SELECT id FROM courses WHERE directory_name = ? AND is_active = 1");
            $stmt->execute([$courseDirectory]);
            $courseId = (int) $stmt->fetchColumn();
        }
    }
}

if ($courseId <= 0) {
    ApiResponse::sendError('Course ID is required.', 'INVALID_COURSE_ID', [], 400);
}

try {
    $progressService = new ProgressService($db);
    $result = $progressService->markComplete((int) $user['id'], $courseId);

    if (!$result['success']) {
        ApiResponse::sendError($result['message'], 'COMPLETION_FAILED');
    }

    ApiResponse::sendSuccess($result['message'], [
        'certificate_generated' => $result['certificate_generated'] ?? false,
        'enrollment_id' => $result['enrollment_id'] ?? null
    ]);
} catch (Exception $e) {
    error_log("mark_complete.php error: " . $e->getMessage());
    ApiResponse::sendError('An error occurred while marking course as complete', 'SERVER_ERROR', [], 500);
}

