<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Get Course Details API
 * Returns details about a specific course for editing
 */

require_once __DIR__ . '/../bootstrap.php';
checkRole('admin');
requireFullActivation();

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get course ID from GET
$courseId = (int) ($_GET['course_id'] ?? 0);

if ($courseId <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Course ID required']);
    exit;
}

try {
    $db = getDB();

    // Get course details with instructor info
    $stmt = $db->prepare("
        SELECT c.*, u.first_name, u.last_name, u.username as instructor_username
        FROM courses c
        LEFT JOIN users u ON c.instructor_id = u.id
        WHERE c.id = ?
    ");
    $stmt->execute([$courseId]);
    $course = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$course) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Course not found']);
        exit;
    }

    // Get enrollment statistics
    $stmt = $db->prepare("
        SELECT
            COUNT(*) as total_enrollments,
            COUNT(CASE WHEN completion_status = 'completed' THEN 1 END) as completed_enrollments,
            COUNT(CASE WHEN completion_status = 'in_progress' THEN 1 END) as in_progress_enrollments,
            AVG(CASE WHEN completion_date IS NOT NULL THEN DATEDIFF(completion_date, enrollment_date) END) as avg_completion_days
        FROM enrollments
        WHERE course_id = ?
    ");
    $stmt->execute([$courseId]);
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);

    $response = [
        'success' => true,
        'course' => $course,
        'stats' => $stats
    ];

    echo json_encode($response);

} catch (Exception $e) {
    error_log("Error getting course details: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>
