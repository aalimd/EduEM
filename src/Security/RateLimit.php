<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Security;

/**
 * File-based rate limiting for shared hosting.
 * Owns logic formerly in includes/security.php rate-limit helpers.
 */
final class RateLimit
{
    public static function cacheDir(): ?string
    {
        $dirsToTry = [
            dirname(__DIR__, 2) . '/logs/rate_limit',
            dirname(__DIR__, 2) . '/tmp/rate_limit',
            '/tmp/edubasic_rate_limit',
            sys_get_temp_dir(),
        ];

        foreach ($dirsToTry as $dir) {
            if (!is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }
            if (is_dir($dir) && is_writable($dir)) {
                return rtrim($dir, '/');
            }
        }

        return null;
    }

    public static function check(string $key, int $maxRequests = 10, int $timeWindow = 60): bool
    {
        $maxRequests = max(1, $maxRequests);
        $timeWindow = max(1, $timeWindow);
        $cacheKey = 'rate_limit_' . $key;
        $now = time();

        // Cleanup old cache files (~5% of requests)
        if (random_int(1, 20) === 1) {
            self::cleanup();
        }

        $cacheDir = self::cacheDir();
        if ($cacheDir === null) {
            // Fail closed when no writable rate-limit backend exists (was fail-open).
            return false;
        }
        $cacheFile = $cacheDir . '/rate_limit_' . md5($cacheKey) . '.cache';

        // Atomic read-modify-write under an exclusive lock; serialize concurrent requests.
        $fp = @fopen($cacheFile, 'c+');
        if ($fp === false) {
            return false;
        }
        try {
            @flock($fp, LOCK_EX);
            $raw = '';
            while (!feof($fp)) { $chunk = fread($fp, 8192); if ($chunk === false) { break; } $raw .= $chunk; }
            $decoded = json_decode($raw, true);
            $data = is_array($decoded) ? array_map('intval', $decoded) : [];
            $data = self::filterWindow($data, $now, $timeWindow);

            if (count($data) >= $maxRequests) {
                return false;
            }

            $data[] = $now;
            @rewind($fp);
            @ftruncate($fp, 0);
            @fwrite($fp, json_encode($data) ?: '[]');
            @fflush($fp);
            return true;
        } finally {
            @flock($fp, LOCK_UN);
            @fclose($fp);
        }
    }

    public static function reset(string $key): void
    {
        $cacheDir = self::cacheDir();
        if ($cacheDir === null) {
            return;
        }
        $cacheFile = $cacheDir . '/rate_limit_' . md5('rate_limit_' . $key) . '.cache';
        if (is_file($cacheFile)) {
            @unlink($cacheFile);
        }
    }

    public static function remaining(string $key, int $maxRequests = 10, int $timeWindow = 60): int
    {
        $maxRequests = max(1, $maxRequests);
        $timeWindow = max(1, $timeWindow);
        $now = time();

        $cacheDir = self::cacheDir();
        if ($cacheDir === null) {
            return $maxRequests;
        }
        $cacheFile = $cacheDir . '/rate_limit_' . md5('rate_limit_' . $key) . '.cache';
        if (!is_file($cacheFile)) {
            return $maxRequests;
        }

        $data = self::filterWindow(self::readTimestamps($cacheFile), $now, $timeWindow);
        return max(0, $maxRequests - count($data));
    }

    public static function cleanup(): void
    {
        $cacheDir = self::cacheDir();
        if ($cacheDir === null) {
            return;
        }
        $files = glob($cacheDir . '/rate_limit_*.cache') ?: [];
        $now = time();
        foreach ($files as $file) {
            if (is_file($file) && ($now - filemtime($file)) > 3600) {
                @unlink($file);
            }
        }
    }

    /**
     * @return list<int>
     */
    private static function readTimestamps(string $cacheFile): array
    {
        if (!is_file($cacheFile)) {
            return [];
        }
        $raw = file_get_contents($cacheFile);
        $decoded = is_string($raw) ? json_decode($raw, true) : null;
        if (!is_array($decoded)) {
            return [];
        }
        $out = [];
        foreach ($decoded as $timestamp) {
            $out[] = (int) $timestamp;
        }
        return $out;
    }

    /**
     * @param list<int> $data
     * @return list<int>
     */
    private static function filterWindow(array $data, int $now, int $timeWindow): array
    {
        return array_values(array_filter(
            $data,
            static fn(int $timestamp): bool => ($now - $timestamp) < $timeWindow
        ));
    }
}
