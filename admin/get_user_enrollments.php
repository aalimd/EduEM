<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Admin API: Get User Enrollments
 * Fetches list of courses a user is enrolled in.
 */

ob_start();

require_once '../bootstrap.php';

// Use the same auth check as other admin pages
checkRole('admin');
requireFullActivation();

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    ob_end_clean();
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$userId = isset($_GET['user_id']) ? (int) $_GET['user_id'] : 0;

if (!$userId) {
    ob_end_clean();
    http_response_code(400);
    echo json_encode(['error' => 'Invalid user ID']);
    exit;
}

try {
    require_once '../includes/progress_service.php';
    $db = getDB();
    $progressService = new ProgressService($db);
    $enrollments = $progressService->getAllProgress($userId);

    // Format for JSON
    $response = array_map(function ($item) {
        return [
            'course_id' => $item['course_id'],
            'title' => $item['course_title'],
            'status' => $item['completion_status'],
            'progress' => $item['progress_percentage'],
            'enrolled_at' => $item['enrollment_date'],
            'completed_at' => $item['completion_date']
        ];
    }, $enrollments);
} catch (Exception $e) {
    error_log('get_user_enrollments error: ' . $e->getMessage());
    ob_end_clean();
    http_response_code(500);
    echo json_encode(['error' => 'Failed to load enrollments']);
    exit;
}

// Clear any buffered output (warnings, whitespace)
ob_end_clean();
echo json_encode($response);
