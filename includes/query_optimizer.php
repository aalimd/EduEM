<?php
/**
 * Query Optimization and Caching System
 * Improves database performance with smart caching
 */

require_once __DIR__ . '/../config/env.php';

class QueryOptimizer {
    private static $cache = [];
    private static $cacheExpiry = 300; // 5 minutes default

    /**
     * Execute query with optional caching
     */
    public static function executeQuery($db, $query, $params = [], $cacheKey = null, $cacheTime = null) {
        // Use caching for SELECT queries
        if ($cacheKey && stripos($query, 'SELECT') === 0) {
            $cached = self::getCachedResult($cacheKey);
            if ($cached !== false) {
                return $cached;
            }
        }

        try {
            $stmt = $db->prepare($query);
            $stmt->execute($params);
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Cache the result if cache key provided
            if ($cacheKey && stripos($query, 'SELECT') === 0) {
                self::setCachedResult($cacheKey, $result, $cacheTime);
            }

            return $result;
        } catch (Exception $e) {
            error_log("Query execution failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Execute single row query with caching
     */
    public static function executeSingle($db, $query, $params = [], $cacheKey = null, $cacheTime = null) {
        if ($cacheKey) {
            $cached = self::getCachedResult($cacheKey);
            if ($cached !== false) {
                return $cached;
            }
        }

        try {
            $stmt = $db->prepare($query);
            $stmt->execute($params);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($cacheKey) {
                self::setCachedResult($cacheKey, $result, $cacheTime);
            }

            return $result;
        } catch (Exception $e) {
            error_log("Single query execution failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Execute count query with caching
     */
    public static function executeCount($db, $query, $params = [], $cacheKey = null, $cacheTime = null) {
        if ($cacheKey) {
            $cached = self::getCachedResult($cacheKey);
            if ($cached !== false) {
                return $cached;
            }
        }

        try {
            $stmt = $db->prepare($query);
            $stmt->execute($params);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $count = (int)($result['count'] ?? $result['COUNT(*)'] ?? 0);

            if ($cacheKey) {
                self::setCachedResult($cacheKey, $count, $cacheTime);
            }

            return $count;
        } catch (Exception $e) {
            error_log("Count query execution failed: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get cached result
     */
    private static function getCachedResult($key) {
        if (isset(self::$cache[$key])) {
            $cached = self::$cache[$key];
            if ($cached['expiry'] > time()) {
                return $cached['data'];
            } else {
                unset(self::$cache[$key]);
            }
        }
        return false;
    }

    /**
     * Set cached result
     */
    private static function setCachedResult($key, $data, $expiry = null) {
        $expiry = $expiry ?: self::$cacheExpiry;
        self::$cache[$key] = [
            'data' => $data,
            'expiry' => time() + $expiry
        ];
    }

    /**
     * Clear cache for specific key or all cache
     */
    public static function clearCache($key = null) {
        if ($key) {
            unset(self::$cache[$key]);
        } else {
            self::$cache = [];
        }
    }

    /**
     * Get cache statistics
     */
    public static function getCacheStats() {
        $stats = [
            'total_cached_queries' => count(self::$cache),
            'cache_memory_usage' => 0,
            'expired_entries' => 0
        ];

        foreach (self::$cache as $key => $cached) {
            $stats['cache_memory_usage'] += strlen(serialize($cached['data']));

            if ($cached['expiry'] <= time()) {
                $stats['expired_entries']++;
            }
        }

        return $stats;
    }

    /**
     * Clean expired cache entries
     */
    public static function cleanExpiredCache() {
        $cleaned = 0;
        foreach (self::$cache as $key => $cached) {
            if ($cached['expiry'] <= time()) {
                unset(self::$cache[$key]);
                $cleaned++;
            }
        }
        return $cleaned;
    }

    /**
     * Optimized user dashboard queries
     */
    public static function getUserDashboardData($db, $userId) {
        $cacheKey = "user_dashboard_{$userId}";
        $cached = self::getCachedResult($cacheKey);

        if ($cached !== false) {
            return $cached;
        }

        // Optimized single query to get all dashboard data
        $query = "
            SELECT
                -- User stats in one go
                u.first_name, u.last_name, u.email, u.role,
                COUNT(DISTINCT e.id) as enrolled_courses,
                COUNT(DISTINCT CASE WHEN e.completion_status = 'completed' THEN e.id END) as completed_courses,
                COUNT(DISTINCT n.id) as total_notifications,
                COUNT(DISTINCT CASE WHEN n.is_read = 0 THEN n.id END) as unread_notifications,

                -- Recent courses
                GROUP_CONCAT(
                    DISTINCT CONCAT(
                        c.title, '|',
                        c.directory_name, '|',
                        e.completion_status, '|',
                        COALESCE(p.completion_date, e.completion_date)
                    ) SEPARATOR '||'
                ) as recent_courses_data

            FROM users u
            LEFT JOIN enrollments e ON u.id = e.student_id
            LEFT JOIN courses c ON e.course_id = c.id
            LEFT JOIN progress p ON e.id = p.enrollment_id
            LEFT JOIN notifications n ON u.id = n.user_id
            WHERE u.id = ?
            GROUP BY u.id
        ";

        $result = self::executeSingle($db, $query, [$userId], $cacheKey, 600); // Cache for 10 minutes

        if ($result) {
            // Parse the concatenated course data
            if (!empty($result['recent_courses_data'])) {
                $courses = explode('||', $result['recent_courses_data']);
                $result['recent_courses'] = array_slice(array_map(function($course) {
                    $parts = explode('|', $course);
                    return [
                        'title' => $parts[0] ?? '',
                        'directory_name' => $parts[1] ?? '',
                        'completion_status' => $parts[2] ?? '',
                        'display_completion_date' => $parts[3] ?? null
                    ];
                }, $courses), 0, 3);
            } else {
                $result['recent_courses'] = [];
            }

            unset($result['recent_courses_data']);
        }

        return $result ?: [];
    }
}

// Auto-clean expired cache entries periodically
if (mt_rand(1, 100) === 1) { // 1% chance on each request
    QueryOptimizer::cleanExpiredCache();
}
?>
