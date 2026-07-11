<?php
/**
 * Audit Logging System
 * Comprehensive logging for user and system activities
 */

if (!function_exists('getClientIP')) {
    require_once __DIR__ . '/security.php';
}

class AuditLog {
    private static $db = null;

    /**
     * Normalize values before binding to PDO to avoid array-to-string warnings.
     */
    private static function normalizeDbParam($value) {
        if ($value === null || is_scalar($value)) {
            return $value;
        }

        if (is_array($value) || is_object($value)) {
            $encoded = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            return $encoded !== false ? $encoded : null;
        }

        if (is_resource($value)) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Initialize audit system
     */
    public static function init() {
        if (self::$db === null) {
            self::$db = getDB();
        }
    }

    /**
     * Log user authentication events
     */
    public static function logAuth($action, $userId, $details = []) {
        self::log('auth', $action, $userId, null, null, $details);
    }

    /**
     * Log user management actions
     */
    public static function logUserAction($action, $userId, $details = [], $oldValues = null, $newValues = null) {
        self::log('user', $action, $userId, 'users', $userId, $details, $oldValues, $newValues);
    }

    /**
     * Log course-related actions
     */
    public static function logCourseAction($action, $courseId, $userId, $details = [], $oldValues = null, $newValues = null) {
        self::log('course', $action, $userId, 'courses', $courseId, $details, $oldValues, $newValues);
    }

    /**
     * Log system events
     */
    public static function logSystemAction($action, $userId = null, $details = []) {
        self::log('system', $action, $userId, null, null, $details);
    }

    /**
     * Generic logging method
     */
    public static function log($resourceType, $action, $userId = null, $resourceTable = null, $resourceId = null, $details = [], $oldValues = null, $newValues = null, $severity = 'info') {
        self::init();

        try {
            $stmt = self::$db->prepare("
                INSERT INTO audit_logs
                (user_id, action, resource_type, resource_id, details, old_values, new_values, ip_address, user_agent, severity, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");

            $detailsJson = !empty($details) ? json_encode($details) : null;
            $oldValuesJson = $oldValues ? json_encode($oldValues) : null;
            $newValuesJson = $newValues ? json_encode($newValues) : null;

            // Default to REMOTE_ADDR; only trust forwarded headers from configured proxies.
            $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
            if (function_exists('getClientIP') && class_exists('EnvLoader')) {
                $trustedProxiesRaw = (string) EnvLoader::get('TRUSTED_PROXIES', '');
                $trustedProxies = array_filter(array_map('trim', explode(',', $trustedProxiesRaw)));
                if (!empty($trustedProxies) && $ipAddress !== null && in_array($ipAddress, $trustedProxies, true)) {
                    $ipAddress = getClientIP();
                }
            }
            $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;

            $stmt->execute([
                self::normalizeDbParam($userId),
                self::normalizeDbParam($action),
                self::normalizeDbParam($resourceType),
                self::normalizeDbParam($resourceId),
                self::normalizeDbParam($detailsJson),
                self::normalizeDbParam($oldValuesJson),
                self::normalizeDbParam($newValuesJson),
                self::normalizeDbParam($ipAddress),
                self::normalizeDbParam($userAgent),
                self::normalizeDbParam($severity)
            ]);

        } catch (Exception $e) {
            // Log to PHP error log if database logging fails
            error_log("Audit log failed: " . $e->getMessage() . " - Action: $action");
        }
    }

    /**
     * Get audit logs with filtering
     */
    public static function getLogs($filters = [], $limit = 100, $offset = 0) {
        self::init();

        try {
            $where = [];
            $params = [];

            if (!empty($filters['user_id'])) {
                $where[] = "user_id = ?";
                $params[] = $filters['user_id'];
            }

            if (!empty($filters['action'])) {
                $where[] = "action = ?";
                $params[] = $filters['action'];
            }

            if (!empty($filters['resource_type'])) {
                $where[] = "resource_type = ?";
                $params[] = $filters['resource_type'];
            }

            if (!empty($filters['severity'])) {
                $where[] = "severity = ?";
                $params[] = $filters['severity'];
            }

            if (!empty($filters['date_from'])) {
                $where[] = "created_at >= ?";
                $params[] = $filters['date_from'];
            }

            if (!empty($filters['date_to'])) {
                $where[] = "created_at <= ?";
                $params[] = $filters['date_to'];
            }

            $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

            $stmt = self::$db->prepare("
                SELECT al.*, u.username, u.first_name, u.last_name, u.role
                FROM audit_logs al
                LEFT JOIN users u ON al.user_id = u.id
                $whereClause
                ORDER BY al.created_at DESC
                LIMIT ? OFFSET ?
            ");

            $params[] = $limit;
            $params[] = $offset;

            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Failed to get audit logs: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get audit log statistics
     */
    public static function getStatistics($days = 30) {
        self::init();

        try {
            $stats = [];

            // Total logs in the last N days
            $stmt = self::$db->prepare("
                SELECT COUNT(*) as total_logs
                FROM audit_logs
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
            ");
            $stmt->execute([$days]);
            $stats['total_logs'] = (int)(($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['total_logs'] ?? null);

            // Logs by action type
            $stmt = self::$db->prepare("
                SELECT action, COUNT(*) as count
                FROM audit_logs
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
                GROUP BY action
                ORDER BY count DESC
                LIMIT 10
            ");
            $stmt->execute([$days]);
            $stats['logs_by_action'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Logs by resource type
            $stmt = self::$db->prepare("
                SELECT resource_type, COUNT(*) as count
                FROM audit_logs
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
                AND resource_type IS NOT NULL
                GROUP BY resource_type
                ORDER BY count DESC
            ");
            $stmt->execute([$days]);
            $stats['logs_by_resource'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Most active users
            $stmt = self::$db->prepare("
                SELECT u.username, u.first_name, u.last_name, COUNT(*) as log_count
                FROM audit_logs al
                LEFT JOIN users u ON al.user_id = u.id
                WHERE al.created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
                AND al.user_id IS NOT NULL
                GROUP BY al.user_id, u.username, u.first_name, u.last_name
                ORDER BY log_count DESC
                LIMIT 10
            ");
            $stmt->execute([$days]);
            $stats['most_active_users'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Daily activity for the last 7 days
            $stmt = self::$db->prepare("
                SELECT DATE(created_at) as date, COUNT(*) as count
                FROM audit_logs
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                GROUP BY DATE(created_at)
                ORDER BY date DESC
            ");
            $stmt->execute();
            $stats['daily_activity'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Failed actions count
            $stmt = self::$db->prepare("
                SELECT COUNT(*) as failed_actions
                FROM audit_logs
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
                AND (action LIKE '%fail%' OR action LIKE '%error%')
            ");
            $stmt->execute([$days]);
            $stats['failed_actions'] = (int)(($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['failed_actions'] ?? null);

            // Error logs count (severity = 'error' or action contains 'error')
            $stmt = self::$db->prepare("
                SELECT COUNT(*) as error_logs
                FROM audit_logs
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
                AND (severity = 'error' OR action LIKE '%error%')
            ");
            $stmt->execute([$days]);
            $stats['error_logs'] = (int)(($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['error_logs'] ?? null);

            // Warning logs count (severity = 'warning' or action contains 'warning')
            $stmt = self::$db->prepare("
                SELECT COUNT(*) as warning_logs
                FROM audit_logs
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
                AND (severity = 'warning' OR action LIKE '%warning%')
            ");
            $stmt->execute([$days]);
            $stats['warning_logs'] = (int)(($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['warning_logs'] ?? null);

            // Active users count (unique users with activity in the period)
            $stmt = self::$db->prepare("
                SELECT COUNT(DISTINCT user_id) as active_users
                FROM audit_logs
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
                AND user_id IS NOT NULL
            ");
            $stmt->execute([$days]);
            $stats['active_users'] = (int)(($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['active_users'] ?? null);

            return $stats;

        } catch (PDOException $e) {
            error_log("Failed to get audit statistics: " . $e->getMessage());
            return [
                'total_logs' => 0,
                'logs_by_action' => [],
                'logs_by_resource' => [],
                'most_active_users' => [],
                'daily_activity' => [],
                'failed_actions' => 0,
                'error_logs' => 0,
                'warning_logs' => 0,
                'active_users' => 0
            ];
        }
    }

    /**
     * Clean old audit logs
     */
    public static function cleanOldLogs($daysOld = 90) {
        self::init();

        try {
            $stmt = self::$db->prepare("
                DELETE FROM audit_logs
                WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY)
            ");
            $stmt->execute([$daysOld]);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            error_log("Failed to clean audit logs: " . $e->getMessage());
            return 0;
        }
    }
}
?>
