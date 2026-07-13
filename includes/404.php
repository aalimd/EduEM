<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// Enhanced 404 Error Page
http_response_code(404);
require_once dirname(__FILE__) . '/system_settings.php';

// Prevent direct access
if (!defined('ERROR_HANDLER_ACTIVE')) {
    define('ERROR_HANDLER_ACTIVE', true);
}

// Include session manager for user context
require_once dirname(__FILE__) . '/session_manager.php';
require_once dirname(__FILE__) . '/hostinger_compatibility.php';
require_once dirname(__FILE__) . '/asset_helpers.php';

// Check if user is logged in for navigation
$user = SessionManager::getCurrentUser();
$isLoggedIn = $user !== null;
$userRole = $user ? $user['role'] : 'student';
$assetBasePath = function_exists('getAppBasePath') && getAppBasePath() !== ''
    ? getAppBasePath()
    : '/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(getAppPageTitle('Page Not Found'), ENT_QUOTES); ?></title>
    <?php if (function_exists('renderFaviconTags')) { renderFaviconTags(); } ?>

    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_url('assets/css/site-fonts.css', $assetBasePath), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_url('assets/vendor/fontawesome/css/all.min.css', $assetBasePath), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_url('assets/css/tailwind-public.css', $assetBasePath), ENT_QUOTES); ?>">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f0f4f8 0%, #e2e8f0 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="text-center max-w-2xl mx-auto">
        <div class="text-9xl font-bold text-blue-600 mb-4 animate-pulse">404</div>
        <h1 class="text-4xl font-bold text-gray-800 mb-4">Page Not Found</h1>
        <p class="text-xl text-gray-600 mb-8 leading-relaxed">
            Sorry, the page you're looking for doesn't exist or has been moved.
        </p>
        
        <div class="space-y-4 mb-8">
            <p class="text-gray-500 font-medium">What you can do:</p>
            <ul class="text-left max-w-md mx-auto space-y-2 text-gray-600">
                <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Check the URL for typos</li>
                <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Go back to the previous page</li>
                <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Visit our homepage</li>
                <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Contact support if needed</li>
            </ul>
        </div>
        
        <div class="space-x-4">
            <button onclick="history.back()" class="inline-flex items-center px-6 py-3 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-lg transition duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Go Back
            </button>
            
            <?php if ($isLoggedIn): ?>
                <?php 
                $dashboardUrl = match($userRole) {
                    'admin' => '../admin/dashboard.php',
                    'supervisor' => '../supervisor/dashboard.php', 
                    'mentor' => '../mentor/dashboard.php',
                    default => '../student/dashboard.php'
                };
                ?>
                <a href="<?php echo $dashboardUrl; ?>" class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-200">
                    <i class="fas fa-tachometer-alt mr-2"></i>
                    Dashboard
                </a>
            <?php else: ?>
                <a href="../index.html" class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-200">
                    <i class="fas fa-home mr-2"></i>
                    Homepage
                </a>
            <?php endif; ?>
        </div>
        
        <div class="mt-12 pt-8 border-t border-gray-200">
            <p class="text-gray-500 text-sm">
                Need help? <a href="mailto:support@edu.com" class="text-blue-600 hover:text-blue-700 underline">Contact Support</a>
            </p>
        </div>
    </div>
</body>
</html>
