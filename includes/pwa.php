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
    <script defer src="<?php echo htmlspecialchars(pwa_asset_url('assets/js/pwa-install.js'), ENT_QUOTES); ?>"></script>
        <?php
    }
}

if (!function_exists('renderPwaInstallUI')) {
    /**
     * Renders PWA installation UI components (hidden by default)
     */
    function renderPwaInstallUI(): void
    {
        ?>
        <!-- iOS Install Instructions Banner (Hidden) -->
        <div id="pwa-ios-banner" class="hidden fixed bottom-4 left-4 right-4 z-[100] bg-white dark:bg-slate-800 p-4 rounded-2xl shadow-2xl border border-blue-100 dark:border-blue-900 animate-bounce-subtle">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-500 flex items-center justify-center text-white flex-shrink-0">
                    <i class="fas fa-mobile-alt text-xl"></i>
                </div>
                <div class="flex-1">
                    <h4 class="font-bold text-slate-900 dark:text-white text-sm">Install on your iPhone</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Tap the <i class="fa-solid fa-share-from-square mx-1"></i> share button and then <strong>"Add to Home Screen"</strong> for the best experience.</p>
                </div>
                <button onclick="document.getElementById('pwa-ios-banner').remove()" class="text-slate-400 hover:text-slate-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <!-- Android/Desktop Install Prompt (Hidden) -->
        <div id="pwa-install-banner" class="hidden fixed bottom-4 left-4 right-4 z-[100] bg-gradient-to-r from-blue-600 to-indigo-700 p-4 rounded-2xl shadow-2xl text-white">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center text-white flex-shrink-0">
                    <i class="fas fa-download text-xl"></i>
                </div>
                <div class="flex-1">
                    <h4 class="font-bold text-sm">Install EduBasic App</h4>
                    <p class="text-xs text-white/80 mt-1">Add to your home screen for offline access and faster learning.</p>
                </div>
                <button id="pwa-install-btn" class="px-4 py-2 bg-white text-blue-600 rounded-lg font-bold text-xs hover:bg-blue-50 transition-colors">
                    Install Now
                </button>
                <button onclick="document.getElementById('pwa-install-banner').remove()" class="text-white/60 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <?php
    }
}

