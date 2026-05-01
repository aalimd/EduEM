<?php
/**
 * Shared PWA metadata helpers.
 */

require_once __DIR__ . '/asset_helpers.php';

if (file_exists(__DIR__ . '/base_path.php')) {
    require_once __DIR__ . '/base_path.php';
}

if (!function_exists('pwa_base_path')) {
    function pwa_base_path(): string
    {
        return function_exists('getBasePath') ? getBasePath() : '/';
    }
}

if (!function_exists('pwa_asset_url')) {
    function pwa_asset_url(string $assetPath): string
    {
        return asset_url($assetPath, pwa_base_path());
    }
}

if (!function_exists('renderPwaHeadTags')) {
    function renderPwaHeadTags(?string $appName = null, bool $includeBasePathMeta = true): void
    {
        if ($appName === null || $appName === '') {
            $appName = function_exists('getAppBrandName') ? getAppBrandName() : 'EduBasic';
        }

        $basePath = pwa_base_path();
        $manifestUrl = pwa_asset_url('manifest.webmanifest');
        $icon192 = pwa_asset_url('assets/icons/icon-192.png');
        $icon512 = pwa_asset_url('assets/icons/icon-512.png');
        $appleIcon = pwa_asset_url('assets/icons/apple-touch-icon.png');
        $registerScript = pwa_asset_url('assets/js/pwa-register.js');
        ?>
    <meta name="application-name" content="<?php echo htmlspecialchars($appName, ENT_QUOTES); ?>">
    <meta name="apple-mobile-web-app-title" content="<?php echo htmlspecialchars($appName, ENT_QUOTES); ?>">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="theme-color" content="#0f766e">
    <?php if ($includeBasePathMeta): ?>
    <meta name="base-path" content="<?php echo htmlspecialchars($basePath, ENT_QUOTES); ?>">
    <?php endif; ?>
    <link rel="manifest" href="<?php echo htmlspecialchars($manifestUrl, ENT_QUOTES); ?>">
    <link rel="icon" type="image/png" sizes="192x192" href="<?php echo htmlspecialchars($icon192, ENT_QUOTES); ?>">
    <link rel="icon" type="image/png" sizes="512x512" href="<?php echo htmlspecialchars($icon512, ENT_QUOTES); ?>">
    <link rel="apple-touch-icon" href="<?php echo htmlspecialchars($appleIcon, ENT_QUOTES); ?>">
    <script defer src="<?php echo htmlspecialchars($registerScript, ENT_QUOTES); ?>"></script>
        <?php
    }
}
