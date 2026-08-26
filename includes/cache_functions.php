<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Lightweight file-based cache helpers.
 * Backs function_exists()-guarded call sites such as src/Certificates/Service.php.
 * Storage lives under tmp/cache (auto-created); every operation degrades
 * gracefully to a no-op on failure so callers must not depend on cache hits.
 */

if (!function_exists('edubasicCacheDir')) {
    /**
     * Cache directory path (created lazily).
     */
    function edubasicCacheDir(): string
    {
        static $dir = null;
        if ($dir === null) {
            $dir = dirname(__DIR__) . '/tmp/cache';
            if (!is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }
        }
        return $dir;
    }
}

if (!function_exists('edubasicCachePath')) {
    /**
     * Safe on-disk path for a cache key.
     */
    function edubasicCachePath(string $key): string
    {
        return edubasicCacheDir() . '/' . hash('sha256', $key) . '.cache';
    }
}

if (!function_exists('getCachedData')) {
    /**
     * Fetch a cached value by key.
     *
     * @return mixed The cached value, or false when missing/expired/unavailable.
     */
    function getCachedData(string $key, int $ttl = 3600)
    {
        try {
            $path = edubasicCachePath($key);
            if (!is_file($path)) {
                return false;
            }
            $raw = @file_get_contents($path);
            if ($raw === false) {
                return false;
            }
            $payload = json_decode($raw, true);
            if (!is_array($payload) || !array_key_exists('expires_at', $payload) || !array_key_exists('value', $payload)) {
                return false;
            }
            if ((int) $payload['expires_at'] < time()) {
                @unlink($path);
                return false;
            }
            // Respect a shorter caller-requested TTL than what was stored.
            $createdAt = (int) ($payload['created_at'] ?? 0);
            if ($createdAt > 0 && $createdAt + $ttl < time()) {
                @unlink($path);
                return false;
            }
            return $payload['value'];
        } catch (Throwable $e) {
            error_log('Cache read failed: ' . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('setCachedData')) {
    /**
     * Persist a value in the cache.
     */
    function setCachedData(string $key, mixed $value, int $ttl = 3600): bool
    {
        try {
            $path = edubasicCachePath($key);
            if (!is_dir(dirname($path))) {
                return false;
            }
            $payload = [
                'key' => $key,
                'value' => $value,
                'created_at' => time(),
                'expires_at' => time() + max(1, $ttl),
            ];
            $json = json_encode($payload, JSON_UNESCAPED_UNICODE);
            if ($json === false) {
                return false;
            }
            $tmp = $path . '.' . bin2hex(random_bytes(4)) . '.tmp';
            if (@file_put_contents($tmp, $json, LOCK_EX) === false) {
                return false;
            }
            return @rename($tmp, $path);
        } catch (Throwable $e) {
            error_log('Cache write failed: ' . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('clearCache')) {
    /**
     * Clear one cache key, or the entire cache directory when $key is null.
     */
    function clearCache(?string $key = null): bool
    {
        try {
            if ($key !== null) {
                $path = edubasicCachePath($key);
                return is_file($path) ? @unlink($path) : true;
            }

            $dir = edubasicCacheDir();
            if (!is_dir($dir)) {
                return true;
            }
            $ok = true;
            foreach (glob($dir . '/*.cache') ?: [] as $file) {
                if (@unlink($file) === false) {
                    $ok = false;
                }
            }
            return $ok;
        } catch (Throwable $e) {
            error_log('Cache clear failed: ' . $e->getMessage());
            return false;
        }
    }
}
