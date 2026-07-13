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

if (!function_exists('renderFaviconTags')) {
    /**
     * Emits a complete, base-path-aware set of browser/app icon links so the
     * current app icon appears in every browser tab and on home-screen installs.
     * Safe to call from any page head; degrades gracefully if helpers are missing.
     */
    function renderFaviconTags(): void
    {
        if (!function_exists('asset_url') || !function_exists('getBasePath')) {
            return;
        }

        $base = getBasePath();
        $faviconIco = rtrim($base, '/') . '/favicon.ico';
        $icon192 = asset_url('assets/icons/icon-192.png', $base);
        $icon512 = asset_url('assets/icons/icon-512.png', $base);
        $appleIcon = asset_url('assets/icons/apple-touch-icon.png', $base);
        $maskIcon = asset_url('assets/icons/mask-icon.svg', $base);
        $hasMaskIcon = is_file(dirname(__DIR__) . '/assets/icons/mask-icon.svg');
        ?>
    <link rel="icon" href="<?php echo htmlspecialchars($faviconIco, ENT_QUOTES); ?>">
    <link rel="icon" type="image/png" sizes="192x192" href="<?php echo htmlspecialchars($icon192, ENT_QUOTES); ?>">
    <link rel="icon" type="image/png" sizes="512x512" href="<?php echo htmlspecialchars($icon512, ENT_QUOTES); ?>">
    <link rel="apple-touch-icon" href="<?php echo htmlspecialchars($appleIcon, ENT_QUOTES); ?>">
        <?php if ($hasMaskIcon): ?>
    <link rel="mask-icon" href="<?php echo htmlspecialchars($maskIcon, ENT_QUOTES); ?>" color="#0f766e">
        <?php endif; ?>
        <?php
    }
}
