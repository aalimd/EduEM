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

if (!function_exists('course_asset_stack_base')) {
    /**
     * Single source of truth for the course design-system CSS stack.
     * Used by both the course shell renderer and hand-built course pages
     * so every course loads the exact same layers in the same order.
     *
     * @param string      $relativePrefix Base-path prefix for asset_relative_url().
     * @param string|null $themeFile      Optional per-course theme file name under assets/css/themes/.
     */
    function course_asset_stack_base(string $relativePrefix = '../../', ?string $themeFile = null): void
    {
        $links = [
            'assets/vendor/fontawesome/css/all.min.css' => '',
            'assets/css/site-fonts.css' => '',
            'css/tailwind.min.css' => '',
            'assets/css/course-variables.css' => '',
        ];
        if ($themeFile !== null && $themeFile !== '') {
            $links['assets/css/themes/' . $themeFile] = '';
        }
        $links += [
            'assets/css/course-base.css' => '',
            'assets/css/course-components.css' => '',
            'assets/css/course-animations.css' => '',
            'assets/css/course-dark-mode.css' => ' data-edu-course-dark="1"',
            'assets/css/course-theme-compat.css' => ' data-edu-course-compat="1"',
            'assets/css/course-shell-ui.css' => '',
        ];

        foreach ($links as $path => $attrs) {
            $url = function_exists('asset_relative_url')
                ? asset_relative_url($path, $relativePrefix)
                : rtrim($relativePrefix, '/') . '/' . ltrim($path, '/');
            echo '    <link rel="stylesheet" href="' . htmlspecialchars($url, ENT_QUOTES) . '"' . $attrs . '>' . "\n";
        }
    }
}

if (!function_exists('course_asset_stack_polish')) {
    /**
     * Final course CSS layers (dual-mode dark overrides + UX polish).
     * Must load AFTER any per-course inline <style> blocks.
     */
    function course_asset_stack_polish(string $relativePrefix = '../../'): void
    {
        $links = [
            'assets/css/course-dual-mode-fix.css' => ' data-edu-dual-mode="1"',
            'assets/css/course-ux-polish.css' => ' data-edu-ux-polish="1"',
        ];

        foreach ($links as $path => $attrs) {
            $url = function_exists('asset_relative_url')
                ? asset_relative_url($path, $relativePrefix)
                : rtrim($relativePrefix, '/') . '/' . ltrim($path, '/');
            echo '    <link rel="stylesheet" href="' . htmlspecialchars($url, ENT_QUOTES) . '"' . $attrs . '>' . "\n";
        }
    }
}
