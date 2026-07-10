<?php
/**
 * Get Course Floating Buttons API
 * Returns active floating buttons for course pages.
 * Authenticated users only (course runtime is login-gated).
 */

require_once __DIR__ . '/../includes/cors_helper.php';
setSecureCORSHeaders();

// Prevent caching
header('Cache-Control: no-cache, no-store, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');
header('X-Content-Type-Options: nosniff');

require_once __DIR__ . '/../bootstrap.php';

// Course pages require a session; do not expose button payloads publicly.
if (!SessionManager::isLoggedIn()) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Authentication required',
        'buttons' => []
    ]);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed',
        'buttons' => []
    ]);
    exit;
}

try {
    $db = getDB();

    // Get course ID if provided
    $courseId = isset($_GET['course_id']) ? (int) $_GET['course_id'] : 0;

    // Build query for active buttons
    $sql = "
        SELECT 
            id, name, title, icon, position, 
            offset_bottom, offset_right, 
            background_color, text_color,
            button_type, action_content, modal_title,
            display_order, show_on_all_courses, specific_course_ids
        FROM course_floating_buttons 
        WHERE is_active = 1
        ORDER BY position, display_order ASC
    ";

    $stmt = $db->prepare($sql);
    $stmt->execute();
    $allButtons = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Filter buttons based on course
    $buttons = [];
    foreach ($allButtons as $button) {
        // Check if button should show on this course
        if (!empty($button['show_on_all_courses'])) {
            $buttons[] = $button;
        } elseif ($courseId && !empty($button['specific_course_ids'])) {
            $specificIds = json_decode((string) $button['specific_course_ids'], true);
            if (is_array($specificIds) && in_array($courseId, $specificIds, false)) {
                $buttons[] = $button;
            }
        }
    }

    // Clean up output (remove internal fields; cap content size)
    $output = array_map(static function ($btn) {
        unset($btn['show_on_all_courses'], $btn['specific_course_ids']);
        if (isset($btn['action_content']) && is_string($btn['action_content']) && strlen($btn['action_content']) > 10000) {
            $btn['action_content'] = substr($btn['action_content'], 0, 10000);
        }
        return $btn;
    }, $buttons);

    echo json_encode([
        'success' => true,
        'buttons' => $output,
        'count' => count($output)
    ]);

} catch (PDOException $e) {
    error_log('get_course_buttons.php error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error',
        'buttons' => []
    ]);
} catch (Exception $e) {
    error_log('get_course_buttons.php error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Server error',
        'buttons' => []
    ]);
}
