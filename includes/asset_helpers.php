<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Helpers for stable asset URLs with file-based cache busting.
 * These work with app-relative asset paths so deploys can enable long-lived caching safely.
 */

if (!function_exists('normalizeAssetPath')) {
    function normalizeAssetPath(string $assetPath): string
    {
        $normalized = str_replace('\\', '/', trim($assetPath));
        $normalized = preg_replace('#/+#', '/', $normalized) ?: $normalized;
        return ltrim($normalized, '/');
    }
}

if (!function_exists('getAssetVersionToken')) {
    function getAssetVersionToken(string $assetPath): string
    {
        static $cache = [];

        $normalizedPath = normalizeAssetPath($assetPath);
        if ($normalizedPath === '') {
            return '';
        }

        if (array_key_exists($normalizedPath, $cache)) {
            return $cache[$normalizedPath];
        }

        $absolutePath = dirname(__DIR__) . '/' . $normalizedPath;
        if (!is_file($absolutePath)) {
            $cache[$normalizedPath] = '';
            return '';
        }

        $mtime = @filemtime($absolutePath);
        $cache[$normalizedPath] = $mtime ? (string) $mtime : '';
        return $cache[$normalizedPath];
    }
}

if (!function_exists('asset_url')) {
    function asset_url(string $assetPath, string $baseUrlPath = '/'): string
    {
        $normalizedPath = normalizeAssetPath($assetPath);
        $base = rtrim($baseUrlPath, '/') . '/';
        $url = $base . $normalizedPath;
        $version = getAssetVersionToken($normalizedPath);

        if ($version === '') {
            return $url;
        }

        return $url . '?v=' . rawurlencode($version);
    }
}

if (!function_exists('asset_relative_url')) {
    function asset_relative_url(string $assetPath, string $relativePrefix = ''): string
    {
        $normalizedPath = normalizeAssetPath($assetPath);
        $prefix = trim(str_replace('\\', '/', $relativePrefix));
        $prefix = $prefix === '' ? '' : rtrim($prefix, '/') . '/';
        $url = $prefix . $normalizedPath;
        $version = getAssetVersionToken($normalizedPath);

        if ($version === '') {
            return $url;
        }

        return $url . '?v=' . rawurlencode($version);
    }
}
