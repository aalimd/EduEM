<?php
/**
 * Notifications API
 * RESTful API for notification management
 */

require_once '../includes/cors_helper.php';
setSecureCORSHeaders();

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once '../config/env.php';
require_once '../includes/session_manager.php';
require_once '../includes/auth.php';
require_once '../includes/csrf.php';
require_once '../includes/notifications.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

// Initialize session
SessionManager::initialize();

// Get action from query parameter or POST data
$action = $_GET['action'] ?? $_POST['action'] ?? '';

// Mutating actions must be POST + CSRF.
$mutatingActions = ['mark_read', 'mark_all_read', 'delete', 'create', 'broadcast'];
$isMutating = in_array($action, $mutatingActions, true);
if ($isMutating) {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        exit;
    }
    // Enforce CSRF (supports csrf_token field and X-CSRF-Token header).
    requireCSRFToken();
}

try {
    // All notification API actions require authentication (no public health surface here).
    if (!SessionManager::isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Authentication required']);
        exit;
    }

    $user = getCurrentUser();
    $response = ['success' => false, 'message' => 'Invalid action'];

    switch ($action) {
        case 'get_recent':
            // Get recent notifications for header dropdown
            if (!$user) {
                $response = ['success' => false, 'message' => 'User not authenticated'];
            } else {
                $notifications = NotificationManager::getRecent($user['id'], 5);
                // Ensure is_read is properly formatted for JSON
                foreach ($notifications as &$notification) {
                    $notification['is_read'] = (bool)$notification['is_read'];
                }
                $response = [
                    'success' => true,
                    'notifications' => $notifications,
                    'count' => count($notifications)
                ];
            }
            break;

        case 'get_unread_count':
            // Get unread notification count for badge
            if (!$user) {
                $response = ['success' => false, 'message' => 'User not authenticated'];
            } else {
                $unreadCount = NotificationManager::getUnreadCount($user['id']);
                $response = [
                    'success' => true,
                    'unread_count' => $unreadCount
                ];
            }
            break;

        case 'get_all':
            // Get all notifications with pagination
            if (!$user) {
                $response = ['success' => false, 'message' => 'User not authenticated'];
            } else {
                $page = max(1, (int) ($_GET['page'] ?? 1));
                $limit = (int) ($_GET['limit'] ?? 20);
                $limit = max(1, min(50, $limit));
                $offset = ($page - 1) * $limit;

                $notifications = NotificationManager::getNotifications($user['id'], $limit, $offset);
                $unreadCount = NotificationManager::getUnreadCount($user['id']);

                $response = [
                    'success' => true,
                    'notifications' => $notifications,
                    'unread_count' => $unreadCount,
                    'page' => $page,
                    'limit' => $limit
                ];
            }
            break;

        case 'mark_read':
            // Mark specific notification as read
            if (!$user) {
                $response = ['success' => false, 'message' => 'User not authenticated'];
            } else {
                $notificationId = (int)($_POST['id'] ?? 0);

                if ($notificationId <= 0) {
                    $response = ['success' => false, 'message' => 'Invalid notification ID'];
                } else {
                    $result = NotificationManager::markAsRead($notificationId, $user['id']);
                    if ($result) {
                        $response = ['success' => true, 'message' => 'Notification marked as read'];
                    } else {
                        $response = ['success' => false, 'message' => 'Failed to mark notification as read'];
                    }
                }
            }
            break;

        case 'mark_all_read':
            // Mark all notifications as read
            if (!$user) {
                $response = ['success' => false, 'message' => 'User not authenticated'];
            } else {
                $count = NotificationManager::markAllAsRead($user['id']);
                $response = [
                    'success' => true,
                    'message' => "Marked $count notifications as read",
                    'count' => $count
                ];
            }
            break;

        case 'delete':
            // Delete a notification
            if (!$user) {
                $response = ['success' => false, 'message' => 'User not authenticated'];
            } else {
                $notificationId = (int)($_POST['id'] ?? 0);

                if ($notificationId <= 0) {
                    $response = ['success' => false, 'message' => 'Invalid notification ID'];
                } else {
                    $result = NotificationManager::deleteNotification($notificationId, $user['id']);
                    if ($result) {
                        $response = ['success' => true, 'message' => 'Notification deleted'];
                    } else {
                        $response = ['success' => false, 'message' => 'Failed to delete notification'];
                    }
                }
            }
            break;

        case 'get_stats':
            // Get notification statistics
            if (!$user || ($user['role'] ?? '') !== 'admin') {
                http_response_code(403);
                echo json_encode(['success' => false, 'message' => 'Admin access required']);
                exit;
            }
            $stats = NotificationManager::getStatistics();
            $response = [
                'success' => true,
                'stats' => $stats
            ];
            break;

        case 'create':
            // Create a new notification (admin only)
            if (!$user || ($user['role'] ?? '') !== 'admin') {
                http_response_code(403);
                echo json_encode(['success' => false, 'message' => 'Admin access required']);
                exit;
            }
            $userId = (int) ($_POST['user_id'] ?? 0);
            $title = trim((string) ($_POST['title'] ?? ''));
            $message = trim((string) ($_POST['message'] ?? ''));
            $type = strtolower(trim((string) ($_POST['type'] ?? 'info')));
            $priority = strtolower(trim((string) ($_POST['priority'] ?? 'normal')));
            $allowedTypes = ['info', 'success', 'warning', 'error', 'system'];
            $allowedPriorities = ['low', 'normal', 'high', 'urgent'];
            if (!in_array($type, $allowedTypes, true)) {
                $type = 'info';
            }
            if (!in_array($priority, $allowedPriorities, true)) {
                $priority = 'normal';
            }
            if (strlen($title) > 200) {
                $title = substr($title, 0, 200);
            }
            if (strlen($message) > 5000) {
                $message = substr($message, 0, 5000);
            }

            if ($userId <= 0 || $title === '' || $message === '') {
                $response = ['success' => false, 'message' => 'Missing required fields'];
            } else {
                $notificationId = NotificationManager::createNotification(
                    $userId, $title, $message, $type, $priority
                );

                if ($notificationId) {
                    $response = [
                        'success' => true,
                        'message' => 'Notification created',
                        'notification_id' => $notificationId
                    ];
                } else {
                    $response = ['success' => false, 'message' => 'Failed to create notification'];
                }
            }
            break;

        case 'broadcast':
            // Create broadcast notification (admin only)
            if (!$user || ($user['role'] ?? '') !== 'admin') {
                http_response_code(403);
                echo json_encode(['success' => false, 'message' => 'Admin access required']);
                exit;
            }
            $title = trim((string) ($_POST['title'] ?? ''));
            $message = trim((string) ($_POST['message'] ?? ''));
            $type = strtolower(trim((string) ($_POST['type'] ?? 'info')));
            $priority = strtolower(trim((string) ($_POST['priority'] ?? 'normal')));
            $allowedTypes = ['info', 'success', 'warning', 'error', 'system'];
            $allowedPriorities = ['low', 'normal', 'high', 'urgent'];
            if (!in_array($type, $allowedTypes, true)) {
                $type = 'info';
            }
            if (!in_array($priority, $allowedPriorities, true)) {
                $priority = 'normal';
            }
            if (strlen($title) > 200) {
                $title = substr($title, 0, 200);
            }
            if (strlen($message) > 5000) {
                $message = substr($message, 0, 5000);
            }
            $targetRoles = isset($_POST['target_roles']) ? json_decode((string) $_POST['target_roles'], true) : null;
            if (!is_array($targetRoles)) {
                $targetRoles = null;
            } else {
                $allowedRoles = ['student', 'instructor', 'mentor', 'supervisor', 'admin'];
                $targetRoles = array_values(array_intersect(
                    array_map(static function ($role) {
                        return strtolower(trim((string) $role));
                    }, $targetRoles),
                    $allowedRoles
                ));
                if ($targetRoles === []) {
                    $targetRoles = null;
                }
            }

            if ($title === '' || $message === '') {
                $response = ['success' => false, 'message' => 'Missing required fields'];
            } else {
                $count = NotificationManager::createBroadcast(
                    $title, $message, $type, $priority, $targetRoles
                );

                $response = [
                    'success' => true,
                    'message' => "Broadcast sent to $count users",
                    'count' => $count
                ];
            }
            break;

        case 'health_check':
            // Authenticated liveness only — no version/path disclosure.
            $response = [
                'success' => true,
                'status' => 'ok',
                'timestamp' => date('c')
            ];
            break;

        default:
            $response = ['success' => false, 'message' => 'Unknown action'];
    }

    // Return JSON response
    http_response_code($response['success'] ? 200 : 400);
    echo json_encode($response);

} catch (Exception $e) {
    if (EnvLoader::isDebug()) {
        error_log("API Error: " . $e->getMessage());
    }
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Internal server error'
    ]);
}
?>
