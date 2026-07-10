<?php
/**
 * Course Enrollment API
 * RESTful API for course enrollment management
 */

require_once '../includes/cors_helper.php';
setSecureCORSHeaders();

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once '../bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

// Get action from query parameter or POST data
$action = $_GET['action'] ?? $_POST['action'] ?? '';
$mutatingActions = ['enroll', 'unenroll'];
if (in_array($action, $mutatingActions, true) && (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST')) {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    // Require login + full activation (also enforces CSRF on POST).
    requireFullActivation();

    $user = getCurrentUser();
    $isStudentUser = $user && strtolower((string) ($user['role'] ?? '')) === 'student';
    $response = ['success' => false, 'message' => 'Invalid action'];

    switch ($action) {
        // Aliases used by some clients / older frontends
        case 'list':
        case 'my_courses':
        case 'enrolled':
        case 'status':
            $action = 'get_enrollments';
            // fall through intentionally is not valid in PHP switch without goto;
            // handle by re-dispatch below via shared block.
            // phpcs:ignore
        case 'get_enrollments':
            // Get user's enrollments
            if (!$user) {
                $response = ['success' => false, 'message' => 'User not authenticated'];
            } else {
                $db = getDB();
                $stmt = $db->prepare("
                    SELECT
                        e.id as enrollment_id,
                        c.id as course_id,
                        c.title,
                        c.description,
                        c.directory_name,
                        e.enrollment_date,
                        e.completion_status,
                        e.progress_percentage,
                        e.last_accessed
                    FROM enrollments e
                    JOIN courses c ON e.course_id = c.id
                    WHERE e.student_id = ? AND c.is_active = 1
                    ORDER BY e.enrollment_date DESC
                ");
                $stmt->execute([$user['id']]);
                $enrollments = $stmt->fetchAll(PDO::FETCH_ASSOC);
                if (function_exists('hasAccessToCourse')) {
                    $enrollments = array_values(array_filter($enrollments, function ($course) use ($user) {
                        return hasAccessToCourse((int) ($user['id'] ?? 0), (int) ($course['course_id'] ?? 0));
                    }));
                }

                $response = [
                    'success' => true,
                    'enrollments' => $enrollments,
                    'count' => count($enrollments)
                ];
            }
            break;

        case 'enroll':
            // Enroll in a course
            if (!$user) {
                $response = ['success' => false, 'message' => 'User not authenticated'];
            } elseif (!$isStudentUser) {
                $response = ['success' => false, 'message' => 'Only student accounts can enroll in courses'];
            } else {
                $courseId = (int)($_POST['course_id'] ?? 0);

                if ($courseId <= 0) {
                    $response = ['success' => false, 'message' => 'Invalid course ID'];
                } else {
                    $result = enrollUser((int) $user['id'], $courseId);
                    if (!$result['success']) {
                        $response = ['success' => false, 'message' => $result['message']];
                    } else {
                        $response = [
                            'success' => true,
                            'message' => $result['message'],
                            'course' => [
                                'id' => $courseId,
                                'title' => $result['course_title'] ?? null
                            ]
                        ];
                    }
                }
            }
            break;

        case 'unenroll':
            // Unenroll from a course
            if (!$user) {
                $response = ['success' => false, 'message' => 'User not authenticated'];
            } elseif (!$isStudentUser) {
                $response = ['success' => false, 'message' => 'Only student accounts can unenroll from courses'];
            } else {
                $courseId = (int)($_POST['course_id'] ?? 0);

                if ($courseId <= 0) {
                    $response = ['success' => false, 'message' => 'Invalid course ID'];
                } else {
                    $db = getDB();

                    // Check if enrolled and not completed
                    $stmt = $db->prepare("SELECT id, completion_status FROM enrollments WHERE student_id = ? AND course_id = ?");
                    $stmt->execute([$user['id'], $courseId]);
                    $enrollment = $stmt->fetch();

                    if (!$enrollment) {
                        $response = ['success' => false, 'message' => 'Not enrolled in this course'];
                    } elseif ($enrollment['completion_status'] === 'completed') {
                        $response = ['success' => false, 'message' => 'Cannot unenroll from completed course'];
                    } else {
                        $db->beginTransaction();

                        // Keep unenroll resilient even if FK cascade differs between environments.
                        $stmt = $db->prepare("DELETE FROM progress WHERE enrollment_id = ?");
                        $stmt->execute([(int) $enrollment['id']]);

                        $stmt = $db->prepare("DELETE FROM enrollments WHERE id = ?");
                        $stmt->execute([(int) $enrollment['id']]);

                        if ($stmt->rowCount() > 0) {
                            $db->commit();
                            $response = [
                                'success' => true,
                                'message' => 'Successfully unenrolled from course'
                            ];
                        } else {
                            $db->rollBack();
                            $response = ['success' => false, 'message' => 'Failed to unenroll from course'];
                        }
                    }
                }
            }
            break;

        case 'get_available_courses':
            // Get courses available for enrollment
            if (!$user) {
                $response = ['success' => false, 'message' => 'User not authenticated'];
            } else {
                $db = getDB();
                $stmt = $db->prepare("
                    SELECT
                        c.id,
                        c.title,
                        c.description,
                        c.category,
                        c.level,
                        c.duration_hours,
                        c.price,
                        c.currency,
                        c.instructor_id,
                        u.first_name as instructor_first,
                        u.last_name as instructor_last,
                        COUNT(e.id) as enrollment_count
                    FROM courses c
                    LEFT JOIN users u ON c.instructor_id = u.id
                    LEFT JOIN enrollments e ON c.id = e.course_id
                    WHERE c.is_active = 1
                    AND c.id NOT IN (
                        SELECT course_id FROM enrollments WHERE student_id = ?
                    )
                    GROUP BY c.id, c.title, c.description, c.category, c.level, c.duration_hours, c.price, c.currency, c.instructor_id, u.first_name, u.last_name
                    ORDER BY c.created_at DESC
                ");
                $stmt->execute([$user['id']]);
                $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (function_exists('hasAccessToCourse')) {
                    $courses = array_values(array_filter($courses, function ($course) use ($user) {
                        return hasAccessToCourse($user['id'], $course['id']);
                    }));
                }

                $response = [
                    'success' => true,
                    'courses' => $courses,
                    'count' => count($courses)
                ];
            }
            break;

        case 'health_check':
            $response = [
                'success' => true,
                'status' => 'ok',
                'timestamp' => date('c')
            ];
            break;

        default:
            $response = ['success' => false, 'message' => 'Invalid action'];
    }

} catch (Exception $e) {
    if (isset($db) && $db instanceof PDO && $db->inTransaction()) {
        $db->rollBack();
    }
    error_log("Enrollment API error: " . $e->getMessage());
    $response = ['success' => false, 'message' => 'Internal server error'];
}

echo json_encode($response);
?>
