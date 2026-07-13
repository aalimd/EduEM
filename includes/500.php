<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// Enhanced 500 Internal Server Error Page
http_response_code(500);
require_once dirname(__FILE__) . '/system_settings.php';

// Prevent direct access
if (!defined('ERROR_HANDLER_ACTIVE')) {
    define('ERROR_HANDLER_ACTIVE', true);
}

// Log the error
error_log("500 Internal Server Error occurred at: " . ($_SERVER['REQUEST_URI'] ?? 'unknown'));

// Include environment configuration first
require_once dirname(__FILE__) . '/../config/env.php';

// Include session manager for user context
require_once dirname(__FILE__) . '/session_manager.php';
require_once dirname(__FILE__) . '/hostinger_compatibility.php';
require_once dirname(__FILE__) . '/asset_helpers.php';

// Initialize session
SessionManager::initialize();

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
    <title><?php echo htmlspecialchars(getAppPageTitle('Server Error'), ENT_QUOTES); ?></title>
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
        <div class="text-9xl font-bold text-red-600 mb-4 animate-pulse">500</div>
        <h1 class="text-4xl font-bold text-gray-800 mb-4">Internal Server Error</h1>
        <p class="text-xl text-gray-600 mb-8 leading-relaxed">
            Something went wrong on our end. We're working to fix the issue.
        </p>
        
        <div class="bg-white rounded-lg p-6 mb-8 shadow-md">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">What happened?</h3>
            <p class="text-gray-600 mb-4">
                Our servers encountered an unexpected error while processing your request. 
                This issue has been automatically logged and our technical team has been notified.
            </p>
            <p class="text-sm text-gray-500">
                Error Reference: #<?php echo substr(md5(time() . ($_SERVER['REQUEST_URI'] ?? '')), 0, 8); ?>
            </p>
        </div>
        
        <div class="space-y-4 mb-8">
            <p class="text-gray-500 font-medium">You can try:</p>
            <ul class="text-left max-w-md mx-auto space-y-2 text-gray-600">
                <li class="flex items-center"><i class="fas fa-redo text-blue-500 mr-2"></i> Refreshing the page</li>
                <li class="flex items-center"><i class="fas fa-clock text-blue-500 mr-2"></i> Waiting a few minutes and trying again</li>
                <li class="flex items-center"><i class="fas fa-arrow-left text-blue-500 mr-2"></i> Going back to the previous page</li>
                <li class="flex items-center"><i class="fas fa-envelope text-blue-500 mr-2"></i> Contacting support if the issue persists</li>
            </ul>
        </div>
        
        <div class="space-x-4 mb-8">
            <button onclick="window.location.reload()" class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-200">
                <i class="fas fa-redo mr-2"></i>
                Try Again
            </button>
            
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
                <a href="<?php echo $dashboardUrl; ?>" class="inline-flex items-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition duration-200">
                    <i class="fas fa-tachometer-alt mr-2"></i>
                    Dashboard
                </a>
            <?php else: ?>
                <a href="../index.html" class="inline-flex items-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition duration-200">
                    <i class="fas fa-home mr-2"></i>
                    Homepage
                </a>
            <?php endif; ?>
        </div>
        
        <div class="mt-8 pt-8 border-t border-gray-200">
            <p class="text-gray-500 text-sm">
                If this problem continues, please <a href="mailto:support@edu.com" class="text-red-600 hover:text-red-700 underline">contact our support team</a>
                with the error reference number above.
            </p>
        </div>
    </div>
</body>
</html>
