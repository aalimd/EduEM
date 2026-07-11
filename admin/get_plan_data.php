<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * AJAX endpoint to get plan data for editing
 * Used by admin interface to populate edit forms
 */

require_once '../includes/auth.php';
checkRole('admin');
requireFullActivation();

require_once '../config/db.php';
require_once '../includes/subscription_functions.php';

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'error' => 'Method not allowed'
    ]);
    exit;
}

$planId = (int) ($_GET['id'] ?? 0);
if ($planId <= 0) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Invalid request'
    ]);
    exit;
}

try {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM subscription_plans WHERE id = ?");
    $stmt->execute([$planId]);
    $plan = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($plan) {
        $stats = function_exists('getCoursePermissionStats') ? getCoursePermissionStats($planId) : [];
        $plan['accessible_course_count'] = (int) ($stats['accessible_courses'] ?? $stats['allowed_courses'] ?? 0);
        echo json_encode([
            'success' => true,
            'data' => $plan
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Plan not found'
        ]);
    }
} catch (PDOException $e) {
    error_log('get_plan_data database error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Database error'
    ]);
}
?>
