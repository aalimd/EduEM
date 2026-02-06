<?php
/**
 * Session-based Caching Functions
 * Provides simple caching mechanism using PHP sessions
 */

/**
 * Get cached data from session
 * 
 * @param string $key Cache key
 * @param int $ttl Time to live in seconds (default: 5 minutes)
 * @return mixed|null Cached data or null if not found/expired
 */
function getCachedData($key, $ttl = 300)
{
    // Initialize cache array if not exists
    if (!isset($_SESSION['cache'])) {
        $_SESSION['cache'] = [];
    }

    // Check if key exists
    if (!isset($_SESSION['cache'][$key])) {
        return null;
    }

    $cached = $_SESSION['cache'][$key];

    // Check if expired
    if (time() - $cached['timestamp'] > $ttl) {
        unset($_SESSION['cache'][$key]);
        return null;
    }

    // Log cache hit (optional, for monitoring)
    if (isset($_SESSION['cache_stats'])) {
        $_SESSION['cache_stats']['hits'] = ($_SESSION['cache_stats']['hits'] ?? 0) + 1;
    }

    return $cached['data'];
}

/**
 * Set cached data in session
 * 
 * @param string $key Cache key
 * @param mixed $data Data to cache
 * @return void
 */
function setCachedData($key, $data)
{
    // Initialize cache array if not exists
    if (!isset($_SESSION['cache'])) {
        $_SESSION['cache'] = [];
    }

    $_SESSION['cache'][$key] = [
        'data' => $data,
        'timestamp' => time()
    ];

    // Log cache set (optional, for monitoring)
    if (isset($_SESSION['cache_stats'])) {
        $_SESSION['cache_stats']['sets'] = ($_SESSION['cache_stats']['sets'] ?? 0) + 1;
    }
}

/**
 * Clear specific cache or all cache
 * 
 * @param string|null $key Cache key to clear, or null to clear all
 * @return void
 */
function clearCache($key = null)
{
    if ($key === null) {
        $_SESSION['cache'] = [];
    } else {
        unset($_SESSION['cache'][$key]);
    }
}

/**
 * Check if cache key exists and is valid
 * 
 * @param string $key Cache key
 * @param int $ttl Time to live in seconds
 * @return bool
 */
function isCached($key, $ttl = 300)
{
    if (!isset($_SESSION['cache'][$key])) {
        return false;
    }

    $cached = $_SESSION['cache'][$key];
    return (time() - $cached['timestamp']) <= $ttl;
}

/**
 * Get cache statistics
 * 
 * @return array Cache statistics
 */
function getCacheStats()
{
    if (!isset($_SESSION['cache_stats'])) {
        $_SESSION['cache_stats'] = [
            'hits' => 0,
            'misses' => 0,
            'sets' => 0
        ];
    }

    $stats = $_SESSION['cache_stats'];
    $total = $stats['hits'] + $stats['misses'];
    $hitRate = $total > 0 ? ($stats['hits'] / $total) * 100 : 0;

    return [
        'hits' => $stats['hits'],
        'misses' => $stats['misses'],
        'sets' => $stats['sets'],
        'hit_rate' => round($hitRate, 2),
        'cache_size' => count($_SESSION['cache'] ?? [])
    ];
}

/**
 * Initialize cache statistics tracking
 * Call this in bootstrap.php
 * 
 * @return void
 */
function initCacheStats()
{
    if (!isset($_SESSION['cache_stats'])) {
        $_SESSION['cache_stats'] = [
            'hits' => 0,
            'misses' => 0,
            'sets' => 0
        ];
    }
}

/**
 * Get system setting with caching
 * Optimized version that caches all settings
 * 
 * @param string $key Setting key
 * @param mixed $default Default value if not found
 * @return mixed Setting value
 */
function getCachedSystemSetting($key, $default = null)
{
    static $settings = null;

    // Load all settings once
    if ($settings === null) {
        $cacheKey = 'system_settings_all';
        $settings = getCachedData($cacheKey, 3600); // Cache for 1 hour

        if ($settings === null) {
            try {
                $db = getDB();
                $stmt = $db->query("
                    SELECT setting_key, setting_value 
                    FROM system_settings
                ");
                $settings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
                setCachedData($cacheKey, $settings);
            } catch (Exception $e) {
                error_log("Error loading system settings: " . $e->getMessage());
                return $default;
            }
        }
    }

    return $settings[$key] ?? $default;
}

/**
 * Clear system settings cache
 * Call this when system settings are updated
 * 
 * @return void
 */
function clearSystemSettingsCache()
{
    clearCache('system_settings_all');
}
?>