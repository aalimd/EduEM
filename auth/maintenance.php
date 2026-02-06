<?php
/**
 * Maintenance Mode Page
 * Shown when maintenance mode is enabled
 */

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../includes/session_manager.php';
require_once __DIR__ . '/../includes/auth.php';

SessionManager::initialize();

// Check if maintenance mode is actually enabled
$maintenanceMode = getSystemSetting('maintenance_mode', '0') === '1';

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
    <title><?php echo htmlspecialchars($pageTitle); ?> - Edu EM Platform</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #f0f4f8 0%, #e2e8f0 100%); 
        }
        .maintenance-card { 
            backdrop-filter: blur(10px); 
            background: rgba(255, 255, 255, 0.85); 
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="maintenance-card rounded-2xl shadow-xl w-full max-w-md p-8">
        <div class="text-center mb-8">
            <div class="mx-auto bg-orange-100 text-orange-600 w-20 h-20 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-tools text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-800 mb-2">System Maintenance</h1>
            <p class="text-gray-600 mt-2">We're currently performing scheduled maintenance</p>
        </div>

        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <div class="flex items-start">
                <i class="fas fa-info-circle text-blue-500 mt-0.5 mr-3"></i>
                <div class="text-left">
                    <p class="text-sm text-blue-800 font-medium mb-1">Maintenance in Progress</p>
                    <p class="text-sm text-blue-700">
                        We're working to improve your experience. The system will be back online shortly.
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
            <div class="flex items-start">
                <i class="fas fa-user-shield text-yellow-600 mt-0.5 mr-3"></i>
                <div class="text-left">
                    <p class="text-sm text-yellow-800 font-medium mb-1">Administrator Access</p>
                    <p class="text-sm text-yellow-700">
                        Administrators can still access the system by logging in below.
                    </p>
                </div>
            </div>
        </div>

        <div class="space-y-3 mb-6">
            <?php if ($isLoggedIn): ?>
            <!-- Logged in user - show logout option -->
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="fas fa-user-circle text-green-600 mr-2"></i>
                        <span class="text-sm text-green-800">
                            Logged in as: <strong><?php echo htmlspecialchars($currentUser['username'] ?? 'User'); ?></strong>
                        </span>
                    </div>
                </div>
            </div>
            <a href="logout.php" class="block w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-300 flex items-center justify-center">
                <i class="fas fa-sign-out-alt mr-2"></i>
                Logout
            </a>
            <?php else: ?>
            <!-- Not logged in - show login option -->
            <a href="login.php" class="block w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-300 flex items-center justify-center">
                <i class="fas fa-sign-in-alt mr-2"></i>
                Admin Login
            </a>
            <?php endif; ?>
            <button onclick="location.reload()" class="block w-full bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-3 px-6 rounded-lg transition duration-300 flex items-center justify-center">
                <i class="fas fa-sync-alt mr-2"></i>
                Refresh Page
            </button>
        </div>

        <div class="pt-6 border-t border-gray-200">
            <p class="text-xs text-gray-500 text-center">
                If you believe this is an error, please contact the system administrator.
            </p>
            <?php 
            $supportEmail = getSystemSetting('support_email', 'support@eduplatform.com');
            if ($supportEmail): 
            ?>
            <p class="text-xs text-gray-500 text-center mt-2">
                Support: <a href="mailto:<?php echo htmlspecialchars($supportEmail); ?>" class="text-blue-600 hover:underline"><?php echo htmlspecialchars($supportEmail); ?></a>
            </p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

