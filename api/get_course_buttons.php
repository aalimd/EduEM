<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Get Course Floating Buttons API
 * Returns active floating buttons for course pages.
 * Authenticated users only (course runtime is login-gated).
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/cors_helper.php';
setSecureCORSHeaders();

header('Cache-Control: no-cache, no-store, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/api_response.php';

if (!SessionManager::isLoggedIn()) {
    ApiResponse::sendError('Authentication required', 'UNAUTHORIZED', ['buttons' => []], 401);
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    ApiResponse::sendError('Method not allowed', 'METHOD_NOT_ALLOWED', ['buttons' => []], 405);
}

try {
    $db = getDB();
    if (!$db instanceof PDO) {
        ApiResponse::sendError('Database unavailable', 'DB_ERROR', ['buttons' => []], 500);
    }

    $courseId = isset($_GET['course_id']) ? (int) $_GET['course_id'] : 0;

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

    $buttons = [];
    foreach ($allButtons as $button) {
        if (!empty($button['show_on_all_courses'])) {
            $buttons[] = $button;
        } elseif ($courseId && !empty($button['specific_course_ids'])) {
            $specificIds = json_decode((string) $button['specific_course_ids'], true);
            if (is_array($specificIds) && in_array($courseId, $specificIds, false)) {
                $buttons[] = $button;
            }
        }
    }

    $output = array_map(static function (array $btn): array {
        unset($btn['show_on_all_courses'], $btn['specific_course_ids']);
        if (isset($btn['action_content']) && is_string($btn['action_content']) && strlen($btn['action_content']) > 10000) {
            $btn['action_content'] = substr($btn['action_content'], 0, 10000);
        }
        return $btn;
    }, $buttons);

    ApiResponse::sendSuccess('OK', [
        'buttons' => $output,
        'count' => count($output),
    ]);
} catch (Throwable $e) {
    error_log('get_course_buttons: ' . $e->getMessage());
    ApiResponse::sendError('Failed to load buttons', 'BUTTONS_ERROR', ['buttons' => []], 500);
}
