<?php
/**
 * Get User Details API
 * Returns details about a specific user for editing
 */

require_once '../includes/auth.php';

// For AJAX requests, be more lenient with authentication
$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';

error_log("get_user_details.php - isAjax: " . ($isAjax ? 'true' : 'false'));
error_log("get_user_details.php - session_id: " . session_id());
// error_log("get_user_details.php - session data: " . print_r($_SESSION, true));

if (!$isAjax) {
    checkRole('admin');
} else {
    // For AJAX requests, check session directly
    SessionManager::initialize();

    if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        error_log("get_user_details.php - AJAX auth failed."); // . print_r($_SESSION, true));
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Access denied - not logged in as admin']);
        exit;
    }

    error_log("get_user_details.php - AJAX auth successful for user: " . $_SESSION['user_id']);
}

// Get user ID from POST or GET
$userId = $_POST['user_id'] ?? $_GET['user_id'] ?? null;

error_log("get_user_details.php called with user_id: " . ($userId ?? 'null'));
error_log("Request method: " . $_SERVER['REQUEST_METHOD']);
error_log("AJAX header: " . ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? 'not set'));

if (!$userId) {
    error_log("No user ID provided");
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'User ID required']);
    exit;
}

try {
    $db = getDB();

    // Get user details
    $stmt = $db->prepare("
        SELECT id, username, email, first_name, last_name, role, is_active, email_verified, admin_approved, created_at, updated_at
        FROM users WHERE id = ?
    ");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'User not found']);
        exit;
    }

    // Get additional statistics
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
    ");
    $stmt->execute([$userId]);
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);

    $response = [
        'success' => true,
        'user' => $user,
        'stats' => $stats
    ];

    error_log("Successfully returning user data for user ID: " . $userId);
    echo json_encode($response);

} catch (Exception $e) {
    error_log("Error getting user details: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>