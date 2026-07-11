<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Notification System
 * Manages user notifications and announcements
 */

class NotificationManager {
    private static $db = null;

    /**
     * Initialize the notification system
     */
    public static function init() {
        if (self::$db === null) {
            self::$db = getDB();
        }
    }

    /**
     * Create a new notification
     * Enhanced with validation and error handling
     */
    public static function createNotification($userId, $title, $message, $type = 'info', $priority = 'normal', $expiresAt = null, $actionUrl = null, $actionText = null) {
        self::init();

        try {
            // Validate inputs
            if (empty($userId) || !is_numeric($userId) || $userId <= 0) {
                error_log("Failed to create notification: Invalid user ID");
                return false;
            }

            if (empty($title) || empty($message)) {
                error_log("Failed to create notification: Title and message are required");
                return false;
            }

            // Validate and sanitize type and priority
            $validTypes = ['info', 'success', 'warning', 'error'];
            $validPriorities = ['low', 'normal', 'high'];
            
            if (!in_array($type, $validTypes)) {
                $type = 'info';
            }
            if (!in_array($priority, $validPriorities)) {
                $priority = 'normal';
            }

            // Validate action URL if provided
            if ($actionUrl && !filter_var($actionUrl, FILTER_VALIDATE_URL) && !preg_match('/^\/[^\/]/', $actionUrl)) {
                error_log("Failed to create notification: Invalid action URL");
                $actionUrl = null;
                $actionText = null;
            }

            // Truncate title and message if too long
            $title = substr(trim($title), 0, 255);
            $message = trim($message);

            $stmt = self::$db->prepare("
                INSERT INTO notifications (user_id, title, message, type, priority, expires_at, action_url, action_text, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");

            $stmt->execute([$userId, $title, $message, $type, $priority, $expiresAt, $actionUrl, $actionText]);

            return self::$db->lastInsertId();
        } catch (PDOException $e) {
            error_log("Failed to create notification: " . $e->getMessage());
            return false;
        } catch (Exception $e) {
            error_log("Failed to create notification: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Create a broadcast notification (for all users or specific roles)
     * Uses transaction for data integrity
     */
    public static function createBroadcast($title, $message, $type = 'info', $priority = 'normal', $targetRoles = null, $expiresAt = null, $actionUrl = null, $actionText = null) {
        self::init();

        try {
            // Validate inputs
            if (empty($title) || empty($message)) {
                error_log("Broadcast notification failed: Title and message are required");
                return false;
            }

            // Validate type and priority
            $validTypes = ['info', 'success', 'warning', 'error'];
            $validPriorities = ['low', 'normal', 'high'];
            
            if (!in_array($type, $validTypes)) {
                $type = 'info';
            }
            if (!in_array($priority, $validPriorities)) {
                $priority = 'normal';
            }

            $query = "SELECT id FROM users WHERE is_active = 1";
            $params = [];

            if ($targetRoles && is_array($targetRoles) && !empty($targetRoles)) {
                // Validate roles
                $validRoles = ['admin', 'student', 'instructor', 'mentor', 'supervisor'];
                $targetRoles = array_intersect($targetRoles, $validRoles);
                
                if (!empty($targetRoles)) {
                    $placeholders = str_repeat('?,', count($targetRoles) - 1) . '?';
                    $query .= " AND role IN ($placeholders)";
                    $params = $targetRoles;
                }
            }

            $stmt = self::$db->prepare($query);
            $stmt->execute($params);
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($users)) {
                error_log("Broadcast notification: No users found matching criteria");
                return 0;
            }

            // Use transaction for data integrity
            self::$db->beginTransaction();
            
            $count = 0;
            $insertStmt = self::$db->prepare("
                INSERT INTO notifications (user_id, title, message, type, priority, expires_at, action_url, action_text, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");

            foreach ($users as $user) {
                try {
                    $insertStmt->execute([
                        $user['id'],
                        $title,
                        $message,
                        $type,
                        $priority,
                        $expiresAt,
                        $actionUrl,
                        $actionText
                    ]);
                    $count++;
                } catch (PDOException $e) {
                    error_log("Failed to create notification for user {$user['id']}: " . $e->getMessage());
                    // Continue with other users
                }
            }

            self::$db->commit();
            return $count;
        } catch (Exception $e) {
            if (self::$db->inTransaction()) {
                self::$db->rollBack();
            }
            error_log("Failed to create broadcast notification: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get notifications for a user
     * Enhanced with proper error handling and data validation
     */
    public static function getNotifications($userId, $limit = 50, $offset = 0) {
        self::init();

        try {
            // Validate inputs
            if (empty($userId) || !is_numeric($userId) || $userId <= 0) {
                return [];
            }

            $limit = max(1, min(100, (int)$limit)); // Limit between 1 and 100
            $offset = max(0, (int)$offset);

            $stmt = self::$db->prepare("
                SELECT * FROM notifications
                WHERE user_id = ? AND (expires_at IS NULL OR expires_at > NOW())
                ORDER BY 
                    CASE WHEN is_read = 0 THEN 0 ELSE 1 END,
                    created_at DESC
                LIMIT ? OFFSET ?
            ");
            $stmt->execute([$userId, $limit, $offset]);
            $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Ensure boolean values are properly cast
            foreach ($notifications as &$notification) {
                $notification['is_read'] = (bool)$notification['is_read'];
            }
            
            return $notifications;
        } catch (PDOException $e) {
            error_log("Failed to get notifications: " . $e->getMessage());
            return [];
        } catch (Exception $e) {
            error_log("Failed to get notifications: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get unread notification count
     * Enhanced with validation and caching consideration
     */
    public static function getUnreadCount($userId) {
        self::init();

        try {
            // Validate input
            if (empty($userId) || !is_numeric($userId) || $userId <= 0) {
                return 0;
            }

            $stmt = self::$db->prepare("
                SELECT COUNT(*) as count FROM notifications
                WHERE user_id = ? AND is_read = 0 AND (expires_at IS NULL OR expires_at > NOW())
            ");
            $stmt->execute([$userId]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int)($result['count'] ?? 0);
        } catch (PDOException $e) {
            error_log("Failed to get unread count: " . $e->getMessage());
            return 0;
        } catch (Exception $e) {
            error_log("Failed to get unread count: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Mark notification as read
     * Enhanced with validation and prevents duplicate updates
     */
    public static function markAsRead($notificationId, $userId) {
        self::init();

        try {
            // Validate inputs
            if (empty($notificationId) || !is_numeric($notificationId) || $notificationId <= 0) {
                return false;
            }
            if (empty($userId) || !is_numeric($userId) || $userId <= 0) {
                return false;
            }

            // Only update if not already read
            $stmt = self::$db->prepare("
                UPDATE notifications
                SET is_read = 1, read_at = NOW()
                WHERE id = ? AND user_id = ? AND is_read = 0
            ");
            $stmt->execute([$notificationId, $userId]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Failed to mark notification as read: " . $e->getMessage());
            return false;
        } catch (Exception $e) {
            error_log("Failed to mark notification as read: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Mark all notifications as read for a user
     * Enhanced with validation
     */
    public static function markAllAsRead($userId) {
        self::init();

        try {
            // Validate input
            if (empty($userId) || !is_numeric($userId) || $userId <= 0) {
                return 0;
            }

            $stmt = self::$db->prepare("
                UPDATE notifications
                SET is_read = 1, read_at = NOW()
                WHERE user_id = ? AND is_read = 0 AND (expires_at IS NULL OR expires_at > NOW())
            ");
            $stmt->execute([$userId]);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            error_log("Failed to mark all notifications as read: " . $e->getMessage());
            return 0;
        } catch (Exception $e) {
            error_log("Failed to mark all notifications as read: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Delete a notification
     * Enhanced with validation
     */
    public static function deleteNotification($notificationId, $userId) {
        self::init();

        try {
            // Validate inputs
            if (empty($notificationId) || !is_numeric($notificationId) || $notificationId <= 0) {
                return false;
            }
            if (empty($userId) || !is_numeric($userId) || $userId <= 0) {
                return false;
            }

            $stmt = self::$db->prepare("
                DELETE FROM notifications
                WHERE id = ? AND user_id = ?
            ");
            $stmt->execute([$notificationId, $userId]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Failed to delete notification: " . $e->getMessage());
            return false;
        } catch (Exception $e) {
            error_log("Failed to delete notification: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Admin method to delete any notification (no user restriction)
     */
    public static function deleteNotificationAdmin($notificationId) {
        self::init();

        try {
            $stmt = self::$db->prepare("
                DELETE FROM notifications
                WHERE id = ?
            ");
            $stmt->execute([$notificationId]);
            return $stmt->rowCount() > 0;
        } catch (Exception $e) {
            error_log("Failed to delete notification (admin): " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get recent notifications for header dropdown
     * Includes is_read status for proper display
     */
    public static function getRecent($userId, $limit = 5) {
        self::init();

        try {
            $stmt = self::$db->prepare("
                SELECT id, title, message, type, is_read, created_at
                FROM notifications
                WHERE user_id = ? AND (expires_at IS NULL OR expires_at > NOW())
                ORDER BY created_at DESC
                LIMIT ?
            ");
            $stmt->execute([$userId, $limit]);
            $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Ensure is_read is boolean
            foreach ($notifications as &$notification) {
                $notification['is_read'] = (bool)$notification['is_read'];
            }
            
            return $notifications;
        } catch (Exception $e) {
            error_log("Failed to get recent notifications: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get total notification count for a user (efficient)
     */
    public static function getTotalCount($userId) {
        self::init();

        try {
            $stmt = self::$db->prepare("
                SELECT COUNT(*) as total
                FROM notifications
                WHERE user_id = ? AND (expires_at IS NULL OR expires_at > NOW())
            ");
            $stmt->execute([$userId]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int)($result['total'] ?? 0);
        } catch (Exception $e) {
            error_log("Failed to get total notification count: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Clean up expired notifications
     */
    public static function cleanExpired() {
        self::init();

        try {
            $stmt = self::$db->prepare("
                DELETE FROM notifications
                WHERE expires_at IS NOT NULL AND expires_at <= NOW()
            ");
            $stmt->execute();
            return $stmt->rowCount();
        } catch (Exception $e) {
            error_log("Failed to clean expired notifications: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get notification statistics
     */
    public static function getStatistics() {
        self::init();

        try {
            // Get basic notification statistics
            $stmt = self::$db->query("
                SELECT
                    COUNT(*) as total_notifications,
                    SUM(CASE WHEN is_read = 0 THEN 1 ELSE 0 END) as unread_notifications,
                    SUM(CASE WHEN priority = 'high' THEN 1 ELSE 0 END) as high_priority_count,
                    COUNT(DISTINCT user_id) as users_with_notifications
                FROM notifications
                WHERE expires_at IS NULL OR expires_at > NOW()
            ");
            $stats = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

            // Ensure we have default values
            return [
                'total_notifications' => (int)($stats['total_notifications'] ?? 0),
                'unread_notifications' => (int)($stats['unread_notifications'] ?? 0),
                'high_priority' => (int)($stats['high_priority_count'] ?? 0),
                'users_with_notifications' => (int)($stats['users_with_notifications'] ?? 0)
            ];
        } catch (Exception $e) {
            error_log("Failed to get notification statistics: " . $e->getMessage());
            return [
                'total_notifications' => 0,
                'unread_notifications' => 0,
                'high_priority' => 0,
                'users_with_notifications' => 0
            ];
        }
    }
}
?>
