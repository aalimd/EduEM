<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Maintenance Mode Page
 * Shown when maintenance mode is enabled
 */

require_once __DIR__ . '/../bootstrap.php';

// Check if maintenance mode is actually enabled
$maintenanceMode = function_exists('getSystemSetting')
    ? (getSystemSetting('maintenance_mode', '0') === '1')
    : false;

// If maintenance mode is disabled, redirect to login
if (!$maintenanceMode) {
    header('Location: login.php');
    exit;
}

// Check if user is logged in
$isLoggedIn = SessionManager::isLoggedIn();
$currentUser = null;
if ($isLoggedIn) {
    $currentUser = SessionManager::getCurrentUser();
    if ($currentUser && $currentUser['role'] === 'admin') {
        // Admin can access - redirect to dashboard
        header('Location: ../admin/dashboard.php');
        exit;
    }
}

$pageTitle = 'Maintenance Mode';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(getAppPageTitle($pageTitle), ENT_QUOTES); ?></title>
    <?php if (function_exists('renderFaviconTags')) { renderFaviconTags(); } ?>

    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/site-fonts.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/vendor/fontawesome/css/all.min.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/tailwind-public.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/dark-mode.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/auth-surfaces.css', '../'), ENT_QUOTES); ?>">
    <script src="<?php echo htmlspecialchars(asset_relative_url('assets/js/theme-core.js', '../'), ENT_QUOTES); ?>"></script>
    <style>
        .maintenance-lead {
            max-width: 31rem;
            margin: 0 auto;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 transition-colors duration-300 dark:bg-slate-900 dark:text-slate-100">
    <div class="absolute top-4 right-4 z-50">
        <button id="theme-toggle" class="auth-theme-toggle p-3 rounded-full shadow-lg text-gray-800 dark:text-gray-200 hover:scale-105 transition-transform">
            <i class="fas fa-sun hidden dark:block text-amber-500 text-lg"></i>
            <i class="fas fa-moon block dark:hidden text-slate-600 text-lg"></i>
        </button>
    </div>
    <div class="auth-surface-card rounded-2xl w-full max-w-xl p-8">
        <div class="text-center mb-8">
            <div class="auth-kicker mx-auto mb-4">
                <i class="fas fa-screwdriver-wrench"></i>
                <span>System status</span>
            </div>
            <div class="auth-surface-icon auth-surface-icon--warning mx-auto mb-4">
                <i class="fas fa-tools text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-2">System Maintenance</h1>
            <p class="maintenance-lead text-gray-600 dark:text-gray-400 mt-2">We’re applying scheduled updates to keep the learning platform faster, safer, and more reliable.</p>
        </div>

        <div class="auth-panel info mb-6">
            <div class="flex items-start">
                <i class="fas fa-info-circle mt-0.5 mr-3"></i>
                <div class="text-left">
                    <p class="text-sm font-medium mb-1">Maintenance in Progress</p>
                    <p class="text-sm">
                        We're working to improve your experience. The system will be back online shortly.
                    </p>
                </div>
            </div>
        </div>

        <div class="auth-panel warning mb-6">
            <div class="flex items-start">
                <i class="fas fa-user-shield mt-0.5 mr-3"></i>
                <div class="text-left">
                    <p class="text-sm font-medium mb-1">Administrator Access</p>
                    <p class="text-sm">
                        Administrators can still access the system by logging in below.
                    </p>
                </div>
            </div>
        </div>

        <div class="space-y-3 mb-6">
            <?php if ($isLoggedIn): ?>
            <!-- Logged in user - show logout option -->
            <div class="auth-panel success mb-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="fas fa-user-circle mr-2"></i>
                        <span class="text-sm">
                            Logged in as: <strong><?php echo htmlspecialchars($currentUser['username'] ?? 'User', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></strong>
                        </span>
                    </div>
                </div>
            </div>
            <a href="logout.php" class="auth-danger-btn block w-full font-semibold py-3 px-6 rounded-xl transition duration-300 flex items-center justify-center">
                <i class="fas fa-sign-out-alt mr-2"></i>
                Logout
            </a>
            <?php else: ?>
            <!-- Not logged in - show login option -->
            <a href="login.php" class="auth-primary-btn block w-full font-semibold py-3 px-6 rounded-xl transition duration-300 flex items-center justify-center">
                <i class="fas fa-sign-in-alt mr-2"></i>
                Admin Login
            </a>
            <?php endif; ?>
            <button data-action="reload-page" class="auth-secondary-btn block w-full font-semibold py-3 px-6 rounded-xl transition duration-300 flex items-center justify-center">
                <i class="fas fa-sync-alt mr-2"></i>
                Refresh Page
            </button>
        </div>

        <div class="pt-6 border-t border-gray-200 dark:border-slate-700">
            <p class="text-xs text-gray-500 dark:text-gray-400 text-center">
                If you believe this is an error, please contact the system administrator.
            </p>
            <?php
            $supportEmail = getSystemSetting('support_email', 'support@eduplatform.com');
            if ($supportEmail):
            ?>
            <p class="text-xs text-gray-500 dark:text-gray-400 text-center mt-2">
                Support: <a href="mailto:<?php echo htmlspecialchars($supportEmail, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" class="text-emerald-700 dark:text-emerald-300 hover:underline"><?php echo htmlspecialchars($supportEmail, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></a>
            </p>
            <?php endif; ?>
        </div>
    </div>
    <script nonce="<?php echo function_exists('cspNonceAttr') ? cspNonceAttr() : ''; ?>">
        document.addEventListener('DOMContentLoaded', function () {
            const themeBtn = document.getElementById('theme-toggle');
            themeBtn?.addEventListener('click', () => {
                if (window.EduTheme && typeof window.EduTheme.toggle === 'function') {
                    window.EduTheme.toggle(true);
                }
            });

            if (window.EduTheme && typeof window.EduTheme.init === 'function') {
                window.EduTheme.init();
            } else if (window.EduTheme && typeof window.EduTheme.ensureBodySync === 'function') {
                window.EduTheme.ensureBodySync();
            }

            // CSP-safe replacement for the former onclick="location.reload()".
            document.querySelectorAll('[data-action="reload-page"]').forEach(function (el) {
                el.addEventListener('click', function () { location.reload(); });
            });
        });
    </script>
</body>
</html>
