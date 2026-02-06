<?php
/**
 * Get Course Floating Buttons API
 * Returns active floating buttons for course pages
 * 
 * This API is called by course JavaScript to dynamically load buttons
 */

// Use secure CORS helper
require_once __DIR__ . '/../includes/cors_helper.php';
setSecureCORSHeaders();

// Prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

require_once __DIR__ . '/../bootstrap.php';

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
        if ($button['show_on_all_courses']) {
            $buttons[] = $button;
        } elseif ($courseId && $button['specific_course_ids']) {
            $specificIds = json_decode($button['specific_course_ids'], true);
            if (is_array($specificIds) && in_array($courseId, $specificIds)) {
                $buttons[] = $button;
            }
        }
    }

    // Clean up output (remove internal fields)
    $output = array_map(function ($btn) {
        unset($btn['show_on_all_courses']);
        unset($btn['specific_course_ids']);
        return $btn;
    }, $buttons);

    echo json_encode([
        'success' => true,
        'buttons' => $output,
        'count' => count($output)
    ]);

} catch (PDOException $e) {
    error_log("get_course_buttons.php error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error',
        'buttons' => []
    ]);
} catch (Exception $e) {
    error_log("get_course_buttons.php error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Server error',
        'buttons' => []
    ]);
}
?>