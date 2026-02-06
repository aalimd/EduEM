<?php
/**
 * Admin API: Get User Enrollments
 * Fetches list of courses a user is enrolled in.
 */

ob_start();

require_once '../bootstrap.php';

// Use the same auth check as other admin pages
checkRole('admin');

$userId = isset($_GET['user_id']) ? (int) $_GET['user_id'] : 0;

if (!$userId) {
    ob_end_clean();
    http_response_code(400);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Invalid user ID']);
    exit;
}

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

// Clear any buffered output (warnings, whitespace)
ob_end_clean();

header('Content-Type: application/json');
echo json_encode($response);