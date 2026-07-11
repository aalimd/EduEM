<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Admin API: Get User Details
 * Returns user details + basic stats (JSON).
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

$userId = (int) ($_GET['user_id'] ?? 0);
if ($userId <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'User ID required']);
    exit;
}

try {
    $db = getDB();

    $stmt = $db->prepare("
        SELECT id, username, email, first_name, last_name, role, is_active, email_verified, admin_approved, created_at, updated_at
        FROM users
        WHERE id = ?
        LIMIT 1
    ");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'User not found']);
        exit;
    }

    // Basic stats (best-effort: tolerate missing tables in some environments).
    $stats = [
        'enrollments_count' => 0,
        'completed_courses' => 0,
        'completed_modules' => 0,
        'last_activity' => null,
    ];

    try {
        $stmt = $db->prepare("
            SELECT
                COUNT(DISTINCT e.id) as enrollments_count,
                COUNT(DISTINCT CASE WHEN e.completion_status = 'completed' THEN e.id END) as completed_courses,
                COUNT(DISTINCT CASE WHEN p.status = 'completed' THEN p.course_id END) as completed_modules,
                MAX(s.last_activity) as last_activity
            FROM users u
            LEFT JOIN enrollments e ON u.id = e.student_id
            LEFT JOIN progress p ON e.id = p.enrollment_id
            LEFT JOIN sessions s ON u.id = s.user_id
            WHERE u.id = ?
            GROUP BY u.id
        ");
        $stmt->execute([$userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $stats = array_merge($stats, $row);
        }
    } catch (Exception $e) {
        if (class_exists('EnvLoader') && EnvLoader::isDebug()) {
            error_log("get_user_details stats query failed: " . $e->getMessage());
        }
    }

    echo json_encode([
        'success' => true,
        'user' => $user,
        'stats' => $stats,
    ]);
} catch (Exception $e) {
    error_log("get_user_details error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
