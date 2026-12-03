<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// Enhanced header file with comprehensive security
// Header assumes sessions were already initialised by the caller

// Include CSRF protection
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/asset_helpers.php';
require_once __DIR__ . '/pwa.php';
// CSP nonce helpers (available to every page that renders through this header).
require_once __DIR__ . '/csp.php';

// Include HTTPS enforcement
require_once __DIR__ . '/https_enforce.php';

// Include email functions if exists
if (file_exists(__DIR__ . '/email_functions.php')) {
    require_once __DIR__ . '/email_functions.php';
}

// Include subscription functions for navigation menu display
if (file_exists(__DIR__ . '/subscription_functions.php')) {
    require_once __DIR__ . '/subscription_functions.php';
}

// Check if subscription system is enabled
$subscriptionSystemEnabled = function_exists('isSubscriptionSystemEnabled') ? isSubscriptionSystemEnabled() : false;

// CRITICAL: Auth functions MUST be loaded by dashboard BEFORE header
if (function_exists('getCurrentUser')) {
    $user = getCurrentUser();
} else {
    $user = null;
}

// CSRF token
// Always ensure a CSRF token exists for any rendered page (used by forms and AJAX).
$csrf_token = generateCSRFToken();

// Enhanced security headers
header("Cache-Control: no-cache, no-store, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");
header("Cache-Control: post-check=0, pre-check=0", false);
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

// Session security monitoring
$currentPage = $_SERVER['REQUEST_URI'] ?? '';
if (!isset($_SESSION['last_page'])) {
    $_SESSION['last_page'] = '';
}

if ($currentPage === $_SESSION['last_page'] && isset($_SESSION['page_access_count'])) {
    $_SESSION['page_access_count']++;
    if ($_SESSION['page_access_count'] > 3) {
        $_SESSION['page_access_count'] = 0;
        session_regenerate_id(true);
    }
} else {
    $_SESSION['page_access_count'] = 1;
}

$_SESSION['last_page'] = $currentPage;

// Set page title
$pageTitle = function_exists('getAppPageTitle')
    ? getAppPageTitle($pageTitle ?? null)
    : (isset($pageTitle) ? $pageTitle . ' - EM Edu Platform' : 'EM Edu Platform');

// Page/role context for scoped theme layers
$scriptNameForTheme = $_SERVER['SCRIPT_NAME'] ?? '';
$currentSection = strtolower((string) basename((string) dirname($scriptNameForTheme)));
$currentRole = strtolower((string) ($_SESSION['role'] ?? ''));
$safeRole = preg_replace('/[^a-z0-9_-]/', '', $currentRole);
$safeSection = preg_replace('/[^a-z0-9_-]/', '', $currentSection);
$roleClass = $safeRole !== '' ? ' role-' . $safeRole : '';
$sectionClass = $safeSection !== '' ? ' section-' . $safeSection : '';
$isStudentThemeContext = ($safeRole === 'student' || $safeSection === 'student');

// Dynamic Base Path Calculation
// Uses base_path.php module for environment-agnostic path detection
// Falls back to original method if module not found (backward compatibility)
if (file_exists(__DIR__ . '/base_path.php')) {
    require_once __DIR__ . '/base_path.php';
    $basePath = getBasePath();
    $baseUrlPath = $basePath;
} else {
    // Fallback: Original calculation method
    $baseUrlPath = '/EduBasic/'; // Default fallback

    if (class_exists('EnvLoader')) {
        $appUrl = EnvLoader::get('APP_URL', '');
        if (!empty($appUrl)) {
            $parsedPath = parse_url($appUrl, PHP_URL_PATH);
            if ($parsedPath && $parsedPath !== '/') {
                $baseUrlPath = '/' . trim($parsedPath, '/') . '/';
            }
        }
    }

    $basePath = $baseUrlPath;
}

// CRITICAL: Redirect if URL contains XAMPP system path
$currentRequestUri = $_SERVER['REQUEST_URI'] ?? '';
if (str_contains($currentRequestUri, '/Applications/XAMPP') || str_contains($currentRequestUri, '/xamppfiles/')) {
    // Extract the clean path after /htdocs/
    $htdocsMarker = '/htdocs/';
    $htdocsPos = strpos($currentRequestUri, $htdocsMarker);
    if ($htdocsPos !== false) {
        $cleanPath = substr($currentRequestUri, $htdocsPos + strlen($htdocsMarker) - 1); // -1 to keep the leading /
        header('Location: ' . $cleanPath, true, 302);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes, viewport-fit=cover">
    <meta name="format-detection" content="telephone=no">
    <meta name="base-path" content="<?php echo htmlspecialchars($baseUrlPath); ?>">
    <meta name="csrf-token" content="<?php echo htmlspecialchars($csrf_token); ?>">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <?php renderPwaHeadTags(function_exists('getAppBrandName') ? getAppBrandName() : 'EM Edu Platform', false); ?>
    <?php if (function_exists('renderFaviconTags')) { renderFaviconTags(); } ?>

    <script>
        // CSRF helper:
        // - Injects csrf_token into all POST forms (even if a page forgot to add the hidden input).
        // - Adds X-CSRF-Token header to same-origin fetch() requests.
        (function () {
            try {
                var meta = document.querySelector('meta[name="csrf-token"]');
                var token = meta ? meta.getAttribute('content') : '';
                if (!token) return;

                function ensureFormToken(form) {
                    if (!form || form.nodeName !== 'FORM') return;
                    var method = (form.getAttribute('method') || 'get').toLowerCase();
                    if (method !== 'post') return;
                    var existing = form.querySelector('input[name="csrf_token"]');
                    if (existing) {
                        // Some pages render an empty csrf_token before header.php generates it.
                        // Fill it in so submit doesn't fail CSRF validation.
                        if (!existing.value) existing.value = token;
                        return;
                    }
                    var input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'csrf_token';
                    input.value = token;
                    form.appendChild(input);
                }

                // Inject immediately for existing forms.
                document.addEventListener('DOMContentLoaded', function () {
                    document.querySelectorAll('form[method="post"]').forEach(ensureFormToken);
                });

                // Also ensure token exists at submit time (covers dynamically-added forms).
                document.addEventListener('submit', function (e) {
                    try { ensureFormToken(e.target); } catch (_) { }
                }, true);

                // Patch fetch to include CSRF token for same-origin calls.
                if (window.fetch) {
                    var originalFetch = window.fetch;
                    window.fetch = function (input, init) {
                        init = init || {};

                        // Resolve request URL.
                        var url = '';
                        if (typeof input === 'string') url = input;
                        else if (input && typeof input.url === 'string') url = input.url;

                        // Only attach token to same-origin requests.
                        var sameOrigin = true;
                        try {
                            if (url && /^https?:/i.test(url)) {
                                sameOrigin = (new URL(url, window.location.href)).origin === window.location.origin;
                            }
                        } catch (_) { }
                        if (!sameOrigin) {
                            return originalFetch(input, init);
                        }

                        var headers = init.headers || {};
                        // Normalize headers to plain object if possible.
                        if (headers instanceof Headers) {
                            if (!headers.has('X-Requested-With')) {
                                headers.set('X-Requested-With', 'XMLHttpRequest');
                            }
                            headers.set('X-CSRF-Token', token);
                            init.headers = headers;
                        } else if (Array.isArray(headers)) {
                            var hasXrw = headers.some(function (h) { return (h && h[0] && String(h[0]).toLowerCase() === 'x-requested-with'); });
                            if (!hasXrw) {
                                headers.push(['X-Requested-With', 'XMLHttpRequest']);
                            }
                            headers.push(['X-CSRF-Token', token]);
                            init.headers = headers;
                        } else {
                            if (!headers['X-Requested-With'] && !headers['x-requested-with']) {
                                headers['X-Requested-With'] = 'XMLHttpRequest';
                            }
                            headers['X-CSRF-Token'] = token;
                            init.headers = headers;
                        }

                        return originalFetch(input, init);
                    };
                }

                // Patch XMLHttpRequest to include CSRF token for same-origin calls.
                if (window.XMLHttpRequest && window.XMLHttpRequest.prototype) {
                    var origOpen = window.XMLHttpRequest.prototype.open;
                    var origSend = window.XMLHttpRequest.prototype.send;

                    window.XMLHttpRequest.prototype.open = function (method, url) {
                        try { this._csrfUrl = url; } catch (_) { }
                        return origOpen.apply(this, arguments);
                    };

                    window.XMLHttpRequest.prototype.send = function (body) {
                        try {
                            var url = this._csrfUrl || '';
                            var sameOrigin = true;
                            if (url && /^https?:/i.test(url)) {
                                sameOrigin = (new URL(url, window.location.href)).origin === window.location.origin;
                            }
                            if (sameOrigin) {
                                try { this.setRequestHeader('X-Requested-With', 'XMLHttpRequest'); } catch (_) { }
                                this.setRequestHeader('X-CSRF-Token', token);
                            }
                        } catch (_) { }
                        return origSend.apply(this, arguments);
                    };
                }
            } catch (_) {
                // Never break page load due to CSRF helper issues.
            }
        })();
    </script>

    <script>
        (function () {
            try {
                var t = localStorage.getItem('theme') || localStorage.getItem('edu-platform-theme');
                if (t !== 'dark' && t !== 'light') {
                    t = (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
                }
                var h = document.documentElement;
                h.setAttribute('data-theme', t);
                if (t === 'dark')
                    h.classList.add('dark');
                else
                    h.classList.remove('dark');
                h.classList.toggle('dark-mode', t === 'dark');
                var applyBodyTheme = function () {
                    if (document.body) {
                        document.body.classList.toggle('dark-mode', t === 'dark');
                    }
                };
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', applyBodyTheme, { once: true });
                } else {
                    applyBodyTheme();
                }
            } catch (e) { }

            // CRITICAL: Fix bad XAMPP URL paths
            try {
                var currentPath = window.location.pathname;
                if (currentPath.indexOf('/Applications/XAMPP') !== -1 || currentPath.indexOf('/xamppfiles/') !== -1) {
                    // Extract the clean path after /htdocs/
                    var htdocsIndex = currentPath.indexOf('/htdocs/');
                    if (htdocsIndex !== -1) {
                        var cleanPath = currentPath.substring(htdocsIndex + 7); // +7 for '/htdocs'
                        var newUrl = window.location.protocol + '//' + window.location.host + cleanPath;
                        if (window.location.search) newUrl += window.location.search;
                        if (window.location.hash) newUrl += window.location.hash;
                        window.location.replace(newUrl);
                    }
                }
            } catch (e) { console.error('URL fix error:', e); }

            // Sidebar Collapse: Initialize state immediately to prevent flash
            try {
                var sidebarState = localStorage.getItem('sidebar-collapsed');
                if (sidebarState === 'true') {
                    document.body.classList.add('sidebar-collapsed');
                }
            } catch (e) { }
        })();
    </script>
    <!-- Premium Header Styles (Loaded first so utilities can override) -->
    <style>
        :root {
            /* Light Mode Variables */
            --header-bg-light: rgba(255, 255, 255, 0.8);
            --header-border-light: rgba(226, 232, 240, 0.8);
            --glass-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            --accent-gradient: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
        }

        [data-theme="dark"] {
            /* Dark Mode Variables */
            --header-bg-dark: rgba(15, 23, 42, 0.85);
            --header-border-dark: rgba(51, 65, 85, 0.5);
            --text-primary-dark: #f1f5f9;
            --text-secondary-dark: #94a3b8;
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        /* Glassmorphism Header */
        .glass-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 4rem;
            /* 64px */
            z-index: 50;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            transition: all 0.3s ease;
            border-bottom: 1px solid var(--header-border-light);
            background: var(--header-bg-light);
        }

        [data-theme="dark"] .glass-header {
            background: var(--header-bg-dark);
            border-bottom: 1px solid var(--header-border-dark);
        }

        /* Gradient Text */
        .gradient-text {
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Nav Buttons */
        .nav-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.75rem;
            transition: all 0.2s ease;
            color: #64748b;
            background: transparent;
        }

        .nav-btn:hover {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
        }

        [data-theme="dark"] .nav-btn {
            color: #94a3b8;
        }

        [data-theme="dark"] .nav-btn:hover {
            background: rgba(59, 130, 246, 0.15);
            color: #60a5fa;
        }

        /* Dropdowns */
        .premium-dropdown {
            position: fixed;
            /* Fixed to viewport for better mobile handling */
            z-index: 100;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 1rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            opacity: 0;
            visibility: hidden;
            transform: scale(0.95);
        }

        [data-theme="dark"] .premium-dropdown {
            background: rgba(30, 41, 59, 0.95);
            border: 1px solid rgba(71, 85, 105, 0.5);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3), 0 10px 10px -5px rgba(0, 0, 0, 0.2);
        }

        .premium-dropdown.active {
            opacity: 1;
            visibility: visible;
            transform: scale(1);
        }

        @media (hover: none) {
            .nav-btn:hover {
                background: transparent;
            }
        }

        @supports not ((backdrop-filter: blur(1px)) or (-webkit-backdrop-filter: blur(1px))) {
            .glass-header,
            .premium-dropdown {
                backdrop-filter: none !important;
                -webkit-backdrop-filter: none !important;
            }

            .glass-header {
                background: rgba(255, 255, 255, 0.96);
            }

            [data-theme="dark"] .glass-header {
                background: rgba(15, 23, 42, 0.96);
            }

            .premium-dropdown {
                background: rgba(255, 255, 255, 0.98);
            }

            [data-theme="dark"] .premium-dropdown {
                background: rgba(30, 41, 59, 0.98);
            }
        }

        /* User Avatar Ring */
        .avatar-ring {
            background: var(--accent-gradient);
            padding: 2px;
            border-radius: 9999px;
        }

        /* Theme Animation */
        .theme-icon {
            transition: transform 0.5s cubic-bezier(0.4, 0.0, 0.2, 1);
        }

        [data-theme="dark"] .text-muted {
            color: var(--text-secondary-dark);
        }

        /* Universal Dark Mode Overrides (Soft Application) */
        /* Note: It is better to use Tailwind's dark: modifiers, but these provide a fallback */
        [data-theme="dark"] .bg-white {
            background-color: #1e293b;
        }

        [data-theme="dark"] .bg-gray-50 {
            background-color: #0f172a;
        }

        [data-theme="dark"] .bg-gray-100 {
            background-color: #334155;
        }

        [data-theme="dark"] .text-gray-900,
        [data-theme="dark"] .text-gray-800,
        [data-theme="dark"] .text-black {
            color: #f1f5f9;
        }

        [data-theme="dark"] .text-gray-600,
        [data-theme="dark"] .text-gray-500 {
            color: #cbd5e1;
        }

        [data-theme="dark"] .border,
        [data-theme="dark"] .border-gray-200,
        [data-theme="dark"] .border-gray-100,
        [data-theme="dark"] .border-gray-300 {
            border-color: #334155;
        }

        [data-theme="dark"] input,
        [data-theme="dark"] select,
        [data-theme="dark"] textarea {
            background-color: #1e293b;
            color: #f1f5f9;
            border-color: #475569;
        }

        /* Card & Content Fixes */
        [data-theme="dark"] .card,
        [data-theme="dark"] .bg-white {
            color: #f1f5f9;
            border-color: rgba(255, 255, 255, 0.05);
        }

        /* Main Content Margin Logic (Sidebar Width) */
        @media (min-width: 768px) {
            main {
                margin-left: 5rem !important;
                /* Default Collapsed (5rem) */
            }

            /* Expanded State Overrides (16rem) */
            body.sidebar-expanded main {
                margin-left: 16rem !important;
                /* Expanded (16rem) */
            }
        }

        /* Transition for layout */
        main {
            transition: padding-left 0.3s cubic-bezier(0.4, 0, 0.2, 1), margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>

    <script src="<?php echo htmlspecialchars(asset_url('assets/js/theme-core.js', $basePath), ENT_QUOTES); ?>"></script>
    <!-- Fonts & Icons -->
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_url('assets/css/site-fonts.css', $basePath), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_url('assets/vendor/fontawesome/css/all.min.css', $basePath), ENT_QUOTES); ?>">

    <!-- CSS Files -->
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_url('assets/responsive.css', $basePath), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_url('assets/style.css', $basePath), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_url('assets/css/dark-mode.css', $basePath), ENT_QUOTES); ?>">
    <?php if ($isStudentThemeContext): ?>
        <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_url('assets/css/student-theme-clarity.css', $basePath), ENT_QUOTES); ?>">
    <?php endif; ?>

    <!-- Tailwind (Loaded Last for Utility Overrides) -->
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_url('css/tailwind.min.css', $basePath), ENT_QUOTES); ?>">
</head>

<body
    class="bg-gray-50 transition-colors duration-300 dark:bg-slate-900<?php echo htmlspecialchars($roleClass . $sectionClass); ?>">

    <!-- Navbar -->
    <nav class="glass-header">
        <div
            class="h-full max-w-full px-4 sm:px-6 lg:px-8 flex items-center justify-between transition-all duration-300">

            <!-- Left: Sidebar Toggle & Logo -->
            <div class="flex items-center gap-4">
                <!-- Mobile Sidebar Toggle -->
                <button id="mobile-sidebar-toggle" class="md:hidden nav-btn" aria-label="Toggle Sidebar">
                    <i class="fas fa-bars text-lg"></i>
                </button>

                <!-- Desktop Sidebar Toggle -->
                <button id="desktop-sidebar-toggle" class="hidden md:flex nav-btn" aria-label="Toggle Sidebar"
                    title="Toggle Sidebar (Ctrl+B)">
                    <i class="fas fa-bars text-lg transform transition-transform duration-300"></i>
                </button>

                <!-- Logo (Links to Dashboard) -->
                <?php
                $dashboardLink = $basePath . 'index.php';
                if (isset($_SESSION['role'])) {
                    $dashboardLink = $basePath . strtolower($_SESSION['role']) . '/dashboard.php';
                }
                ?>
                <a href="<?php echo toCleanUrl($dashboardLink); ?>"
                    class="flex items-center gap-2 group text-decoration-none">
                    <div
                        class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-violet-600 flex items-center justify-center text-white shadow-lg group-hover:shadow-blue-500/30 transition-all duration-300">
                        <i class="fas fa-graduation-cap text-lg"></i>
                    </div>
                    <span class="text-xl font-bold gradient-text hidden sm:block"><?php echo htmlspecialchars(function_exists('getAppBrandName') ? getAppBrandName() : 'EM Edu Platform', ENT_QUOTES); ?></span>
                </a>
            </div>

            <!-- Right: Actions -->
            <div class="flex items-center gap-2 sm:gap-4">

                <!-- Theme Toggle -->
                <button id="header-theme-toggle" class="nav-btn group" aria-label="Toggle Theme">
                    <i class="fas fa-sun theme-icon text-amber-500 hidden dark:block text-xl"></i>
                    <i
                        class="fas fa-moon theme-icon text-slate-600 block dark:hidden text-xl group-hover:text-blue-600"></i>
                </button>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Notifications -->
                    <div class="relative">
                        <button id="header-notif-btn" class="nav-btn relative" aria-label="Notifications">
                            <i class="fas fa-bell text-xl"></i>
                            <span id="header-notif-badge"
                                class="absolute top-1 right-1 w-2.5 h-2.5 bg-red-500 rounded-full ring-2 ring-white dark:ring-slate-800 hidden animate-pulse"></span>
                        </button>

                        <!-- Notification Dropdown -->
                        <div id="header-notif-dropdown"
                            class="premium-dropdown top-16 right-4 w-80 max-w-[calc(100vw-2rem)]">
                            <div
                                class="p-4 border-b border-gray-100 dark:border-slate-700 flex justify-between items-center">
                                <h3 class="font-semibold text-gray-900 dark:text-gray-100">Notifications</h3>
                                <button id="mark-all-read"
                                    class="text-xs text-blue-600 hover:text-blue-700 dark:text-blue-400 font-medium">Mark
                                    all read</button>
                            </div>
                            <div id="header-notif-list" class="max-h-80 overflow-y-auto custom-scrollbar p-0">
                                <div class="p-4 space-y-3">
                                    <!-- Skeleton Loader -->
                                    <div class="animate-pulse flex gap-3">
                                        <div class="w-10 h-10 bg-gray-200 dark:bg-slate-700 rounded-lg flex-shrink-0"></div>
                                        <div class="flex-1 space-y-2">
                                            <div class="h-3 bg-gray-200 dark:bg-slate-700 rounded w-3/4"></div>
                                            <div class="h-2 bg-gray-200 dark:bg-slate-700 rounded w-full"></div>
                                        </div>
                                    </div>
                                    <div class="animate-pulse flex gap-3">
                                        <div class="w-10 h-10 bg-gray-200 dark:bg-slate-700 rounded-lg flex-shrink-0"></div>
                                        <div class="flex-1 space-y-2">
                                            <div class="h-3 bg-gray-200 dark:bg-slate-700 rounded w-1/2"></div>
                                            <div class="h-2 bg-gray-200 dark:bg-slate-700 rounded w-4/5"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="p-3 border-t border-gray-100 dark:border-slate-700 text-center bg-gray-50 dark:bg-slate-800/50 rounded-b-xl">
                                <a href="<?php echo toCleanUrl($basePath . strtolower($_SESSION['role'] ?? 'student') . '/notifications.php'); ?>"
                                    class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline">View
                                    All</a>
                            </div>
                        </div>
                    </div>

                    <!-- User Menu -->
                    <div class="relative">
                        <button id="header-user-btn"
                            class="flex items-center gap-3 pl-1 pr-2 py-1 rounded-full hover:bg-gray-100 dark:hover:bg-slate-800 transition-all ml-1">
                            <div class="avatar-ring">
                                <div
                                    class="w-8 h-8 rounded-full bg-white dark:bg-slate-900 flex items-center justify-center text-sm font-bold text-gray-700 dark:text-gray-200">
                                    <?php echo strtoupper(substr(!empty($_SESSION['first_name']) ? $_SESSION['first_name'] : ($_SESSION['username'] ?? 'U'), 0, 1)); ?>
                                </div>
                            </div>
                            <div class="hidden md:flex flex-col items-start">
                                <span class="text-sm font-semibold text-gray-700 dark:text-gray-200 leading-tight">
                                    <?php echo htmlspecialchars(!empty($_SESSION['first_name']) ? $_SESSION['first_name'] : ($_SESSION['username'] ?? 'User')); ?>
                                </span>
                                <span class="text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                                    <?php echo htmlspecialchars($_SESSION['role'] ?? 'Student'); ?>
                                </span>
                            </div>
                            <i class="fas fa-chevron-down text-xs text-gray-400 dark:text-gray-500 hidden md:block"></i>
                        </button>

                        <!-- User Dropdown -->
                        <div id="header-user-dropdown" class="premium-dropdown top-16 right-4 w-56">
                            <!-- Mobile User Info -->
                            <!-- User Info Header -->
                            <div
                                class="p-4 border-b border-gray-100 dark:border-slate-700 bg-gray-50 dark:bg-slate-800/50 rounded-t-xl">
                                <p class="font-medium text-gray-900 dark:text-white truncate">
                                    <?php echo htmlspecialchars(!empty($_SESSION['first_name']) ? $_SESSION['first_name'] . ' ' . ($_SESSION['last_name'] ?? '') : ($_SESSION['username'] ?? 'User')); ?>
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 truncate">
                                    <?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>
                                </p>
                            </div>

                            <div class="p-1">
                                <a href="<?php echo toCleanUrl($basePath . strtolower($_SESSION['role'] ?? 'student') . '/profile.php'); ?>"
                                    class="flex items-center gap-3 px-3 py-2 text-sm text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-50 dark:hover:bg-slate-800 transition-colors">
                                    <i class="fas fa-user w-5 text-gray-400"></i> Profile
                                </a>
                                <a href="<?php echo toCleanUrl($basePath . strtolower($_SESSION['role'] ?? 'student') . '/dashboard.php'); ?>"
                                    class="flex items-center gap-3 px-3 py-2 text-sm text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-50 dark:hover:bg-slate-800 transition-colors">
                                    <i class="fas fa-tachometer-alt w-5 text-gray-400"></i> Dashboard
                                </a>
                                <?php if (strtolower((string) ($_SESSION['role'] ?? '')) === 'student'): ?>
                                    <a href="<?php echo toCleanUrl($basePath . 'student/clinical_pearls.php'); ?>"
                                        class="flex items-center gap-3 px-3 py-2 text-sm text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-50 dark:hover:bg-slate-800 transition-colors">
                                        <i class="fas fa-bookmark w-5 text-gray-400"></i> Clinical Pearls
                                    </a>
                                    <a href="<?php echo toCleanUrl($basePath . 'student/notes.php'); ?>"
                                        class="flex items-center gap-3 px-3 py-2 text-sm text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-50 dark:hover:bg-slate-800 transition-colors">
                                        <i class="fas fa-note-sticky w-5 text-gray-400"></i> Study Notes
                                    </a>
                                <?php endif; ?>
                                <button onclick="openPwaInstallGuide()"
                                    class="w-full flex items-center gap-3 px-3 py-2 text-sm text-blue-600 dark:text-blue-400 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/10 transition-colors">
                                    <i class="fas fa-mobile-screen w-5"></i> Install App
                                </button>
                                <div class="my-1 border-t border-gray-100 dark:border-slate-700"></div>
                                <a href="<?php echo toCleanUrl($basePath . 'auth/logout.php'); ?>"
                                    class="flex items-center gap-3 px-3 py-2 text-sm text-red-600 dark:text-red-400 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/10 transition-colors">
                                    <i class="fas fa-sign-out-alt w-5"></i> Logout
                                </a>
                            </div>
                        </div>
                    </div>

                <?php else: ?>
                    <!-- Guest -->
                    <div class="flex items-center gap-3">
                        <a href="<?php echo toCleanUrl($basePath . 'auth/login.php'); ?>"
                            class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors hidden sm:block">Log
                            In</a>
                        <a href="<?php echo toCleanUrl($basePath . 'auth/register.php'); ?>"
                            class="px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-violet-600 rounded-xl shadow-lg hover:shadow-blue-500/30 transition-all hover:-translate-y-0.5">Sign
                            Up</a>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </nav>

    <!-- Header Logic -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // --- 1. Theme Logic ---
            const themeBtn = document.getElementById('header-theme-toggle');
            themeBtn?.addEventListener('click', () => {
                if (window.EduTheme && typeof window.EduTheme.toggle === 'function') {
                    window.EduTheme.toggle(true);
                }
            });

            // --- 2. Dropdown Logic (Generic) ---
            function toggleDropdown(btnId, dropdownId) {
                const btn = document.getElementById(btnId);
                const dropdown = document.getElementById(dropdownId);

                if (!btn || !dropdown) return;

                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    // Close other dropdowns first
                    document.querySelectorAll('.premium-dropdown.active').forEach(d => {
                        if (d.id !== dropdownId) d.classList.remove('active');
                    });
                    dropdown.classList.toggle('active');
                });

                // Close on click outside
                document.addEventListener('click', (e) => {
                    if (!btn.contains(e.target) && !dropdown.contains(e.target)) {
                        dropdown.classList.remove('active');
                    }
                });
            }

            toggleDropdown('header-user-btn', 'header-user-dropdown');
            toggleDropdown('header-notif-btn', 'header-notif-dropdown');

            // --- 3. Notification Logic ---
            const notifBtn = document.getElementById('header-notif-btn');
            if (notifBtn) {
                // Load Count
                fetch('<?php echo toCleanUrl($basePath . 'api/notifications.php?action=get_unread_count'); ?>')
                    .then(r => r.json())
                    .then(data => {
                        const badge = document.getElementById('header-notif-badge');
                        if (data.success && data.unread_count > 0) {
                            badge.classList.remove('hidden');
                        }
                    })
                    .catch(console.error);

                // Load List on Click
                notifBtn.addEventListener('click', () => {
                    const list = document.getElementById('header-notif-list');
                    const dropdown = document.getElementById('header-notif-dropdown');

                    // Only load if opening
                    if (!dropdown.classList.contains('active')) {
                        fetch('<?php echo toCleanUrl($basePath . 'api/notifications.php?action=get_recent'); ?>')
                            .then(r => r.json())
                            .then(data => {
                                if (data.success && data.notifications.length > 0) {
                                    list.innerHTML = data.notifications.map(n => `
                                    <div class="p-3 border-b border-gray-100 dark:border-slate-700 hover:bg-gray-50 dark:hover:bg-slate-800 transition-colors ${!n.is_read ? 'bg-blue-50/50 dark:bg-blue-900/10' : ''}">
                                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">${n.title}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 line-clamp-2">${n.message}</p>
                                        <p class="text-[10px] text-gray-400 mt-1">${new Date(n.created_at).toLocaleDateString()}</p>
                                    </div>
                                `).join('');
                                } else {
                                    list.innerHTML = '<div class="p-6 text-center text-sm text-gray-500">No notifications</div>';
                                }
                            })
                            .catch(() => {
                                list.innerHTML = '<div class="p-6 text-center text-sm text-red-500">Error loading</div>';
                            });
                    }
                });
            }
        });
    </script>

    <!-- Layout Wrapper & Sidebar -->
    <div class="flex min-h-screen pt-16 bg-gray-50 dark:bg-slate-900 transition-colors duration-300">

        <?php
        // Only include sidebar for authenticated users
        if (isset($_SESSION['user_id'])) {
            include_once __DIR__ . '/sidebar.php';
        }
        renderPwaInstallUI();
        ?>

        <!-- Main Content (Opens here, closes in footer.php) -->
        <main
            class="flex-1 <?php echo isset($_SESSION['user_id']) ? 'md:ml-20' : ''; ?> p-4 lg:p-6 transition-all duration-300 w-full overflow-x-hidden">
            <div class="max-w-7xl mx-auto h-full">
