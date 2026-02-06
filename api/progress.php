<?php
/**
 * Progress Tracking API
 * RESTful API for course progress management
 */

require_once '../includes/cors_helper.php';
setSecureCORSHeaders();

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once '../includes/auth.php';
require_once '../includes/csrf.php';

// Get action from query parameter or POST data
$action = $_GET['action'] ?? $_POST['action'] ?? '';

try {
    // Check authentication for all actions
    if (!SessionManager::isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Authentication required']);
        exit;
    }

    $user = getCurrentUser();
    $response = ['success' => false, 'message' => 'Invalid action'];

    switch ($action) {
        case 'get_progress':
            // Get progress for a specific course
            $courseId = (int) ($_GET['course_id'] ?? 0);

            if ($courseId <= 0) {
                $response = ['success' => false, 'message' => 'Invalid course ID'];
            } else {
                $db = getDB();

                // Verify enrollment
                $stmt = $db->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?");
                $stmt->execute([$user['id'], $courseId]);
                $enrollment = $stmt->fetch();

                if (!$enrollment) {
                    $response = ['success' => false, 'message' => 'Not enrolled in this course'];
                } else {
                    // Get progress data
                    // Filter by is_active = 1 to only show active courses
                    $stmt = $db->prepare("
                        SELECT
                            p.*,
                            c.title as course_title,
                            c.description as course_description
                        FROM progress p
                        JOIN courses c ON p.course_id = c.id
                        WHERE p.enrollment_id = ? AND p.student_id = ? AND c.is_active = 1
                        ORDER BY p.last_accessed DESC
                    ");
                    $stmt->execute([$enrollment['id'], $user['id']]);
                    $progressData = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    // Get overall course progress
                    $stmt = $db->prepare("
                        SELECT
                            e.completion_status,
                            e.progress_percentage,
                            e.last_accessed,
                            COUNT(p.id) as total_lessons,
                            COUNT(CASE WHEN p.status = 'completed' THEN 1 END) as completed_lessons
                        FROM enrollments e
                        LEFT JOIN progress p ON e.id = p.enrollment_id
                        WHERE e.id = ?
                        GROUP BY e.id, e.completion_status, e.progress_percentage, e.last_accessed
                    ");
                    $stmt->execute([$enrollment['id']]);
                    $overallProgress = $stmt->fetch();

                    $response = [
                        'success' => true,
                        'course_id' => $courseId,
                        'enrollment_id' => $enrollment['id'],
                        'overall_progress' => $overallProgress,
                        'lesson_progress' => $progressData,
                        'completion_percentage' => $overallProgress['progress_percentage'] ?? 0
                    ];
                }
            }
            break;

        case 'update_progress':
            // Update progress for a lesson
            $courseId = (int) ($_POST['course_id'] ?? 0);
            $lessonId = $_POST['lesson_id'] ?? '';
            $lessonTitle = $_POST['lesson_title'] ?? '';

            if ($courseId <= 0) {
                $response = ['success' => false, 'message' => 'Invalid course ID'];
            } else {
                // Validate CSRF token
                if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
                    $response = ['success' => false, 'message' => 'Invalid security token'];
                } else {
                    $db = getDB();

                    // Verify enrollment
                    $stmt = $db->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?");
                    $stmt->execute([$user['id'], $courseId]);
                    $enrollment = $stmt->fetch();

                    if (!$enrollment) {
                        $response = ['success' => false, 'message' => 'Not enrolled in this course'];
                    } else {
                        // Update or insert progress record
                        $stmt = $db->prepare("
                            INSERT INTO progress (enrollment_id, student_id, course_id, lesson_id, lesson_title, status, last_accessed)
                            VALUES (?, ?, ?, ?, ?, 'in_progress', NOW())
                            ON DUPLICATE KEY UPDATE
                                last_accessed = NOW(),
                                lesson_title = VALUES(lesson_title)
                        ");
                        $result = $stmt->execute([$enrollment['id'], $user['id'], $courseId, $lessonId, $lessonTitle]);

                        if ($result) {
                            $response = [
                                'success' => true,
                                'message' => 'Progress updated successfully',
                                'enrollment_id' => $enrollment['id']
                            ];
                        } else {
                            $response = ['success' => false, 'message' => 'Failed to update progress'];
                        }
                    }
                }
            }
            break;

        case 'mark_completed':
            // Mark course as completed
            $courseId = (int) ($_POST['course_id'] ?? 0);

            if ($courseId <= 0) {
                $response = ['success' => false, 'message' => 'Invalid course ID'];
            } else {
                // Validate CSRF token
                if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
                    $response = ['success' => false, 'message' => 'Invalid security token'];
                } else {
                    // Use ProgressService for consistent logic
                    require_once '../includes/progress_service.php';

                    $db = getDB();
                    $progressService = new ProgressService($db);
                    $result = $progressService->markComplete($user['id'], $courseId);

                    if ($result['success']) {
                        $response = [
                            'success' => true,
                            'message' => $result['message'],
                            'completion_date' => date('c'),
                            'certificate_generated' => $result['certificate_generated'] ?? false
                        ];
                    } else {
                        $response = ['success' => false, 'message' => $result['message']];
                    }
                }
            }
            break;

        case 'get_user_progress':
            // Get all progress for the user
            $db = getDB();
            $stmt = $db->prepare("
                SELECT
                    c.id as course_id,
                    c.title as course_title,
                    c.directory_name,
                    e.completion_status,
                    e.progress_percentage,
                    e.enrollment_date,
                    e.last_accessed,
                    COUNT(p.id) as total_lessons,
                    COUNT(CASE WHEN p.status = 'completed' THEN 1 END) as completed_lessons
                FROM enrollments e
                JOIN courses c ON e.course_id = c.id
                LEFT JOIN progress p ON e.id = p.enrollment_id
                WHERE e.student_id = ? AND c.is_active = 1
                GROUP BY c.id, c.title, c.directory_name, e.completion_status, e.progress_percentage, e.enrollment_date, e.last_accessed
                ORDER BY e.last_accessed DESC
            ");
            $stmt->execute([$user['id']]);
            $progressData = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $response = [
                'success' => true,
                'progress' => $progressData,
                'total_courses' => count($progressData),
                'completed_courses' => count(array_filter($progressData, function ($course) {
                    return $course['completion_status'] === 'completed';
                }))
            ];
            break;

        case 'health_check':
            // Simple health check
            $response = [
                'success' => true,
                'message' => 'Progress API is operational',
                'timestamp' => date('c')
            ];
            break;

        default:
            $response = ['success' => false, 'message' => 'Invalid action'];
    }

} catch (Exception $e) {
    error_log("Progress API error: " . $e->getMessage());
    $response = ['success' => false, 'message' => 'Internal server error'];
}

echo json_encode($response);
?>
