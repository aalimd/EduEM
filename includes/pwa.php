<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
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
                <button onclick="document.getElementById('pwa-ios-banner').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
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
                <button onclick="document.getElementById('pwa-install-banner').classList.add('hidden')" class="text-white/60 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <!-- Premium PWA Install Guide Modal (Hidden) -->
        <div id="pwa-install-guide-modal" class="hidden fixed inset-0 z-[150] flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closePwaInstallGuide()"></div>
            <div class="relative bg-white dark:bg-slate-800 w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-300">
                <!-- Header -->
                <div class="bg-gradient-to-br from-blue-600 to-indigo-700 p-6 text-white relative">
                    <button onclick="closePwaInstallGuide()" class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/20 transition-colors">
                        <i class="fas fa-times"></i>
                    </button>
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center text-2xl">
                            <i class="fas fa-mobile-screen"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold">Install EduBasic</h3>
                            <p class="text-blue-100 text-sm">Experience learning at its best</p>
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-6">
                    <!-- Tabs -->
                    <div class="flex p-1 bg-gray-100 dark:bg-slate-700 rounded-xl mb-6">
                        <button onclick="switchPwaTab('ios')" id="pwa-tab-ios" class="flex-1 py-2 text-sm font-medium rounded-lg transition-all bg-white dark:bg-slate-600 shadow-sm text-blue-600 dark:text-blue-400">
                            <i class="fab fa-apple mr-2"></i> iOS / iPhone
                        </button>
                        <button onclick="switchPwaTab('android')" id="pwa-tab-android" class="flex-1 py-2 text-sm font-medium rounded-lg transition-all text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                            <i class="fab fa-android mr-2"></i> Android / Chrome
                        </button>
                    </div>

                    <!-- iOS Steps -->
                    <div id="pwa-content-ios" class="space-y-6">
                        <div class="flex gap-4">
                            <div class="w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold flex-shrink-0">1</div>
                            <div>
                                <p class="text-slate-700 dark:text-slate-200 font-medium">Open Safari</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Make sure you're using Safari on your iPhone or iPad.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold flex-shrink-0">2</div>
                            <div>
                                <p class="text-slate-700 dark:text-slate-200 font-medium">Tap the Share icon</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">It's the square icon with an arrow pointing up at the bottom of the screen.</p>
                                <div class="mt-2 inline-flex items-center justify-center w-10 h-10 rounded-lg bg-gray-50 dark:bg-slate-700 text-blue-500">
                                    <i class="fa-solid fa-share-from-square text-xl"></i>
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold flex-shrink-0">3</div>
                            <div>
                                <p class="text-slate-700 dark:text-slate-200 font-medium">Add to Home Screen</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Scroll down and tap <strong>"Add to Home Screen"</strong>.</p>
                                <div class="mt-2 inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-gray-50 dark:bg-slate-700 text-xs font-medium text-slate-600 dark:text-slate-300 border border-gray-100 dark:border-slate-600">
                                    <i class="fas fa-plus-square"></i> Add to Home Screen
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Android Steps -->
                    <div id="pwa-content-android" class="hidden space-y-6">
                        <div class="flex gap-4">
                            <div class="w-8 h-8 rounded-full bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 flex items-center justify-center font-bold flex-shrink-0">1</div>
                            <div>
                                <p class="text-slate-700 dark:text-slate-200 font-medium">Open Chrome</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Open this website in Google Chrome on your Android device.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="w-8 h-8 rounded-full bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 flex items-center justify-center font-bold flex-shrink-0">2</div>
                            <div>
                                <p class="text-slate-700 dark:text-slate-200 font-medium">Tap the Menu</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Tap the three dots (⋮) in the top right corner.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="w-8 h-8 rounded-full bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 flex items-center justify-center font-bold flex-shrink-0">3</div>
                            <div>
                                <p class="text-slate-700 dark:text-slate-200 font-medium">Install App</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Tap <strong>"Install App"</strong> or <strong>"Add to Home screen"</strong>.</p>
                                <button onclick="triggerPwaInstallPrompt()" class="mt-3 w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold text-sm transition-all shadow-lg shadow-blue-500/20">
                                    Try Automatic Install
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="p-6 bg-gray-50 dark:bg-slate-800/50 border-t border-gray-100 dark:border-slate-700 text-center">
                    <p class="text-xs text-slate-500 dark:text-slate-400 italic">Once installed, you can access the app directly from your home screen just like a native app.</p>
                </div>
            </div>
        </div>

        <script>
            function closePwaInstallGuide() {
                document.getElementById('pwa-install-guide-modal').classList.add('hidden');
                document.body.style.overflow = '';
            }
            
            function openPwaInstallGuide() {
                const modal = document.getElementById('pwa-install-guide-modal');
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
                
                // Auto-detect OS for default tab
                const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
                if (isIOS) {
                    switchPwaTab('ios');
                } else {
                    switchPwaTab('android');
                }
            }
            
            function switchPwaTab(tab) {
                const iosTab = document.getElementById('pwa-tab-ios');
                const androidTab = document.getElementById('pwa-tab-android');
                const iosContent = document.getElementById('pwa-content-ios');
                const androidContent = document.getElementById('pwa-content-android');
                
                if (tab === 'ios') {
                    iosTab.classList.add('bg-white', 'dark:bg-slate-600', 'shadow-sm', 'text-blue-600', 'dark:text-blue-400');
                    iosTab.classList.remove('text-gray-500', 'dark:text-gray-400');
                    androidTab.classList.remove('bg-white', 'dark:bg-slate-600', 'shadow-sm', 'text-blue-600', 'dark:text-blue-400');
                    androidTab.classList.add('text-gray-500', 'dark:text-gray-400');
                    iosContent.classList.remove('hidden');
                    androidContent.classList.add('hidden');
                } else {
                    androidTab.classList.add('bg-white', 'dark:bg-slate-600', 'shadow-sm', 'text-blue-600', 'dark:text-blue-400');
                    androidTab.classList.remove('text-gray-500', 'dark:text-gray-400');
                    iosTab.classList.remove('bg-white', 'dark:bg-slate-600', 'shadow-sm', 'text-blue-600', 'dark:text-blue-400');
                    iosTab.classList.add('text-gray-500', 'dark:text-gray-400');
                    androidContent.classList.remove('hidden');
                    iosContent.classList.add('hidden');
                }
            }
            
            function triggerPwaInstallPrompt() {
                if (typeof window.triggerPwaInstall === 'function') {
                    window.triggerPwaInstall();
                    closePwaInstallGuide();
                } else {
                    alert('Installation not supported by your browser.');
                }
            }
        </script>
        <?php
    }
}

