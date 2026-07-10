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

require_once '../bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

// Get action from query parameter or POST data
$action = $_GET['action'] ?? $_POST['action'] ?? '';
$mutatingActions = ['update_progress', 'mark_completed'];
if (in_array($action, $mutatingActions, true) && (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST')) {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    // Require login + full activation (also enforces CSRF on POST).
    requireFullActivation();

    $user = getCurrentUser();
    $studentOnlyActions = ['get_progress', 'update_progress', 'mark_completed', 'get_user_progress'];
    if (in_array($action, $studentOnlyActions, true) && (!$user || strtolower((string) ($user['role'] ?? '')) !== 'student')) {
        http_response_code($user ? 403 : 401);
        echo json_encode(['success' => false, 'message' => 'Student access required']);
        exit;
    }
    $hasCourseAccess = static function ($userId, $courseId) {
        return function_exists('hasAccessToCourse') && hasAccessToCourse((int) $userId, (int) $courseId);
    };
    $response = ['success' => false, 'message' => 'Invalid action'];

    switch ($action) {
        case 'get_progress':
            // Get progress for a specific course
            $courseId = (int) ($_GET['course_id'] ?? 0);

            if ($courseId <= 0) {
                $response = ['success' => false, 'message' => 'Invalid course ID'];
            } elseif (!$hasCourseAccess((int) ($user['id'] ?? 0), $courseId)) {
                $response = ['success' => false, 'message' => 'Active subscription required for this course'];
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
            $lessonId = trim((string) ($_POST['lesson_id'] ?? ''));
            $lessonTitle = trim((string) ($_POST['lesson_title'] ?? ''));

            if ($courseId <= 0) {
                $response = ['success' => false, 'message' => 'Invalid course ID'];
            } elseif ($lessonId === '') {
                $response = ['success' => false, 'message' => 'Invalid lesson ID'];
            } elseif (!$hasCourseAccess((int) ($user['id'] ?? 0), $courseId)) {
                $response = ['success' => false, 'message' => 'Active subscription required for this course'];
            } else {
                $db = getDB();

                // Verify enrollment
                $stmt = $db->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?");
                $stmt->execute([$user['id'], $courseId]);
                $enrollment = $stmt->fetch();

                if (!$enrollment) {
                    $response = ['success' => false, 'message' => 'Not enrolled in this course'];
                } else {
                    try {
                        $db->beginTransaction();

                        $lockStmt = $db->prepare("
                            SELECT id
                            FROM enrollments
                            WHERE id = ? AND student_id = ? AND course_id = ?
                            LIMIT 1
                            FOR UPDATE
                        ");
                        $lockStmt->execute([$enrollment['id'], $user['id'], $courseId]);
                        if (!$lockStmt->fetchColumn()) {
                            throw new Exception('Enrollment lock failed');
                        }

                        $stmt = $db->prepare("
                            SELECT id
                            FROM progress
                            WHERE enrollment_id = ? AND lesson_id = ?
                            ORDER BY id DESC
                            LIMIT 1
                            FOR UPDATE
                        ");
                        $stmt->execute([$enrollment['id'], $lessonId]);
                        $existingProgress = $stmt->fetch(PDO::FETCH_ASSOC);

                        if ($existingProgress) {
                            $stmt = $db->prepare("
                                UPDATE progress
                                SET lesson_title = COALESCE(NULLIF(?, ''), lesson_title),
                                    last_accessed = NOW(),
                                    status = CASE WHEN status = 'completed' THEN status ELSE 'in_progress' END
                                WHERE id = ?
                            ");
                            $result = $stmt->execute([$lessonTitle, $existingProgress['id']]);
                        } else {
                            $stmt = $db->prepare("
                                INSERT INTO progress (enrollment_id, student_id, course_id, lesson_id, lesson_title, status, last_accessed)
                                VALUES (?, ?, ?, ?, ?, 'in_progress', NOW())
                            ");
                            $result = $stmt->execute([$enrollment['id'], $user['id'], $courseId, $lessonId, $lessonTitle]);
                        }

                        if (!$result) {
                            throw new Exception('Failed to persist progress row');
                        }

                        $db->commit();
                        $response = [
                            'success' => true,
                            'message' => 'Progress updated successfully',
                            'enrollment_id' => $enrollment['id']
                        ];
                    } catch (Exception $e) {
                        if ($db->inTransaction()) {
                            $db->rollBack();
                        }
                        error_log('Progress update failed: ' . $e->getMessage());
                        $response = ['success' => false, 'message' => 'Failed to update progress'];
                    }
                }
            }
            break;

        case 'mark_completed':
            // Mark course as completed
            $courseId = (int) ($_POST['course_id'] ?? 0);

            if ($courseId <= 0) {
                $response = ['success' => false, 'message' => 'Invalid course ID'];
            } elseif (!$hasCourseAccess((int) ($user['id'] ?? 0), $courseId)) {
                $response = ['success' => false, 'message' => 'Active subscription required for this course'];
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
            if (function_exists('hasAccessToCourse')) {
                $progressData = array_values(array_filter($progressData, function ($course) use ($user) {
                    return hasAccessToCourse((int) ($user['id'] ?? 0), (int) ($course['course_id'] ?? 0));
                }));
            }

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
    error_log("Progress API error: " . $e->getMessage());
    $response = ['success' => false, 'message' => 'Internal server error'];
}

echo json_encode($response);
?>
