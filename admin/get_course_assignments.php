<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * AJAX endpoint for course-plan assignment management
 * Handles fetching and updating course assignments to subscription plans
 */

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/subscription_functions.php';
require_once __DIR__ . '/../includes/audit_log.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

// Enforce full account activation and CSRF for POST requests.
requireFullActivation();

// Ensure user is admin (return JSON, do not redirect).
$user = getCurrentUser();
if (!$user || ($user['role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

$action = (string) ($_GET['action'] ?? $_POST['action'] ?? '');
$mutatingActions = ['assign_course', 'remove_course', 'set_course_access', 'sync_plan_courses', 'toggle_course_plan', 'set_course_plan_access'];
if (in_array($action, $mutatingActions, true)) {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        exit;
    }
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
        exit;
    }
}

try {
    switch ($action) {
        case 'get_all_courses':
            // Get all courses with their plan assignments
            $db = getDB();
            $stmt = $db->query("
                SELECT c.id, c.title, c.category, c.level, c.is_free, c.subscription_level, c.is_active
                FROM courses c
                WHERE c.is_active = 1
                ORDER BY c.category, c.title
            ");
            $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Keep the editable matrix aligned with active plans only.
            $plans = getSubscriptionPlans(true);

            // Get all assignments
            $assignments = getAllCourseAssignments();
            $activePlanIds = array_map(static function ($plan) {
                return (int) ($plan['id'] ?? 0);
            }, $plans);

            // Build assignment map
            $assignmentMap = [];
            foreach ($assignments as $a) {
                $assignmentPlanId = (int) ($a['plan_id'] ?? 0);
                if ($assignmentPlanId > 0 && in_array($assignmentPlanId, $activePlanIds, true)) {
                    $assignmentMap[$a['course_id']][$assignmentPlanId] = $a['access_type'] ?? 'allow';
                }
            }

            // Add plan assignments to each course
            foreach ($courses as &$course) {
                $course['plans'] = $assignmentMap[$course['id']] ?? [];
            }

            echo json_encode([
                'success' => true,
                'courses' => $courses,
                'plans' => $plans
            ]);
            break;

        case 'get_plan_courses':
            $planId = (int) ($_GET['plan_id'] ?? $_POST['plan_id'] ?? 0);
            if (!$planId) {
                throw new Exception('Plan ID is required');
            }

            $courses = getPlanCourses($planId);
            echo json_encode([
                'success' => true,
                'courses' => $courses
            ]);
            break;

        case 'get_course_plans':
            $courseId = (int) ($_GET['course_id'] ?? $_POST['course_id'] ?? 0);
            if (!$courseId) {
                throw new Exception('Course ID is required');
            }

            $plans = getCoursePlans($courseId);
            echo json_encode([
                'success' => true,
                'plans' => $plans
            ]);
            break;

        case 'assign_course':
            $planId = intval($_POST['plan_id'] ?? 0);
            $courseId = intval($_POST['course_id'] ?? 0);

            if (!$planId || !$courseId) {
                throw new Exception('Both plan_id and course_id are required');
            }

            $result = setCoursePlanPermission($courseId, $planId, 'allow');
            if ($result) {
                AuditLog::log('subscription', 'plan_course_assign', $user['id'] ?? null, 'course_subscription_permissions', null, [
                    'plan_id' => $planId,
                    'course_id' => $courseId,
                    'access_type' => 'allow'
                ]);
            }
            echo json_encode([
                'success' => $result,
                'message' => $result ? 'Course assigned successfully' : 'Failed to assign course'
            ]);
            break;

        case 'remove_course':
            $planId = intval($_POST['plan_id'] ?? 0);
            $courseId = intval($_POST['course_id'] ?? 0);

            if (!$planId || !$courseId) {
                throw new Exception('Both plan_id and course_id are required');
            }

            $result = setCoursePlanPermission($courseId, $planId, 'inherit');
            if ($result) {
                AuditLog::log('subscription', 'plan_course_remove', $user['id'] ?? null, 'course_subscription_permissions', null, [
                    'plan_id' => $planId,
                    'course_id' => $courseId,
                    'access_type' => 'inherit'
                ]);
            }
            echo json_encode([
                'success' => $result,
                'message' => $result ? 'Course removed successfully' : 'Failed to remove course'
            ]);
            break;

        case 'set_course_access':
            $courseId = intval($_POST['course_id'] ?? 0);
            $isFree = filter_var($_POST['is_free'] ?? false, FILTER_VALIDATE_BOOLEAN);

            if (!$courseId) {
                throw new Exception('Course ID is required');
            }

            $result = setCourseAccessMode($courseId, $isFree);
            if ($result) {
                AuditLog::log('course', 'course_access_mode_update', $user['id'] ?? null, 'courses', $courseId, [
                    'is_free' => $isFree
                ]);
            }
            echo json_encode([
                'success' => $result,
                'message' => $result ? 'Course access mode updated' : 'Failed to update course access'
            ]);
            break;

        case 'sync_plan_courses':
            $planId = intval($_POST['plan_id'] ?? 0);
            $courseIds = json_decode($_POST['course_ids'] ?? '[]', true);

            if (!$planId) {
                throw new Exception('Plan ID is required');
            }

            $result = syncCoursePlanAssignments($planId, $courseIds);
            if ($result) {
                AuditLog::log('subscription', 'plan_course_sync', $user['id'] ?? null, 'course_subscription_permissions', null, [
                    'plan_id' => $planId,
                    'course_count' => is_array($courseIds) ? count($courseIds) : 0
                ]);
            }
            echo json_encode([
                'success' => $result,
                'message' => $result ? 'Plan courses synchronized' : 'Failed to sync courses'
            ]);
            break;

        case 'toggle_course_plan':
            $planId = intval($_POST['plan_id'] ?? 0);
            $courseId = intval($_POST['course_id'] ?? 0);
            $assign = filter_var($_POST['assign'] ?? false, FILTER_VALIDATE_BOOLEAN);

            if (!$planId || !$courseId) {
                throw new Exception('Both plan_id and course_id are required');
            }

            $result = setCoursePlanPermission($courseId, $planId, $assign ? 'allow' : 'inherit');
            if ($result) {
                AuditLog::log('subscription', 'plan_course_toggle', $user['id'] ?? null, 'course_subscription_permissions', null, [
                    'plan_id' => $planId,
                    'course_id' => $courseId,
                    'access_type' => $assign ? 'allow' : 'inherit'
                ]);
            }

            echo json_encode([
                'success' => $result,
                'message' => $result ? 'Assignment updated' : 'Failed to update assignment'
            ]);
            break;

        case 'set_course_plan_access':
            $planId = intval($_POST['plan_id'] ?? 0);
            $courseId = intval($_POST['course_id'] ?? 0);
            $accessType = $_POST['access_type'] ?? 'inherit';

            if (!$planId || !$courseId) {
                throw new Exception('Both plan_id and course_id are required');
            }

            $result = setCoursePlanPermission($courseId, $planId, $accessType);
            if ($result) {
                AuditLog::log('subscription', 'plan_course_access_update', $user['id'] ?? null, 'course_subscription_permissions', null, [
                    'plan_id' => $planId,
                    'course_id' => $courseId,
                    'access_type' => $accessType
                ]);
            }

            echo json_encode([
                'success' => $result,
                'message' => $result ? 'Assignment updated' : 'Failed to update assignment'
            ]);
            break;

        case 'search_courses':
            $search = trim((string) ($_GET['search'] ?? $_POST['search'] ?? ''));
            $db = getDB();

            $stmt = $db->prepare("
                SELECT id, title, category, level, is_free, subscription_level
                FROM courses
                WHERE is_active = 1 
                AND (title LIKE ? OR category LIKE ? OR description LIKE ?)
                ORDER BY title
                LIMIT 50
            ");
            $searchTerm = "%{$search}%";
            $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
            $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode([
                'success' => true,
                'courses' => $courses
            ]);
            break;

        default:
            throw new Exception('Invalid action');
    }
} catch (Exception $e) {
    error_log('get_course_assignments error: ' . $e->getMessage());
    $isServerError = $e instanceof PDOException;
    http_response_code($isServerError ? 500 : 400);
    echo json_encode([
        'success' => false,
        'message' => $isServerError ? 'Database operation failed.' : $e->getMessage()
    ]);
}
?>
