<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Admin System Settings
 * Configure global system settings and preferences
 */

require_once '../bootstrap.php';
checkRole('admin');

require_once '../includes/audit_log.php';
require_once '../includes/subscription_functions.php';

$user = getCurrentUser();
$db = getDB();

if (!$db) {
    $error_message = 'Database connection unavailable. Please try again later.';
    error_log("System settings: Database connection failed");
} else {
    $error_message = '';
}

// Handle form submissions FIRST (before header.php to allow redirects)
$success_message = '';

// Start output buffering for redirects
if (!ob_get_level()) {
    ob_start();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error_message = 'Security validation failed. Please refresh the page and try again.';
    } elseif (!$db) {
        $error_message = 'Database connection unavailable. Please try again later.';
    } else {
        try {
            switch ($_POST['action']) {
                case 'update_settings':
                    $previousSiteName = function_exists('getAppBrandName') ? getAppBrandName() : getSystemSetting('site_name', 'EM Edu Platform');
                    $previousTeamLabel = function_exists('getAppTeamLabel')
                        ? getAppTeamLabel()
                        : trim($previousSiteName . ' Team');

                    $settings = [
                        'site_name' => trim($_POST['site_name']),
                        'site_description' => trim($_POST['site_description']),
                        'admin_email' => trim($_POST['admin_email']),
                        'support_email' => trim($_POST['support_email']),
                        'max_upload_size' => (int) $_POST['max_upload_size'],
                        'session_timeout' => (int) $_POST['session_timeout'],
                        'maintenance_mode' => isset($_POST['maintenance_mode']) ? 1 : 0,
                        'allow_registration' => isset($_POST['allow_registration']) ? 1 : 0,
                        'email_verification_required' => isset($_POST['email_verification_required']) ? 1 : 0,
                        'admin_activation_enabled' => isset($_POST['admin_activation_enabled']) ? 1 : 0,
                        'auto_activation_enabled' => isset($_POST['auto_activation_enabled']) ? 1 : 0,
                        'default_course_access' => $_POST['default_course_access'],
                        'backup_frequency' => $_POST['backup_frequency'],
                        'log_retention_days' => (int) $_POST['log_retention_days'],
                        'allowed_course_levels' => trim($_POST['allowed_course_levels'] ?? 'beginner, intermediate, advanced')
                    ];

                    // Handle subscription settings
                    $subscriptionSystemEnabled = isset($_POST['subscription_system_enabled']) ? 'true' : 'false';
                    $defaultSubscriptionPlan = (int) $_POST['default_subscription_plan'];

                    $subscriptionRequiredForRegistration = isset($_POST['subscription_required_for_registration']) ? 'true' : 'false';
                    $subscriptionActivationRequired = isset($_POST['subscription_activation_required']) ? 'true' : 'false';

                    // Validate default subscription plan exists and is active
                    if ($defaultSubscriptionPlan > 0) {
                        if (function_exists('getSubscriptionPlans')) {
                            $plans = getSubscriptionPlans();
                            $planExists = false;
                            foreach ($plans as $plan) {
                                if ($plan['id'] == $defaultSubscriptionPlan) {
                                    $planExists = true;
                                    break;
                                }
                            }
                            if (!$planExists) {
                                throw new Exception('Select an active default subscription plan.');
                            }
                        } else {
                            throw new Exception('Unable to validate the default subscription plan.');
                        }
                    }

                    if ($subscriptionSystemEnabled === 'true' && $subscriptionActivationRequired === 'true' && $defaultSubscriptionPlan <= 0) {
                        throw new Exception('Select an active default subscription plan when account activation requires a plan.');
                    }

                    // Validate email addresses
                    if (!filter_var($settings['admin_email'], FILTER_VALIDATE_EMAIL)) {
                        throw new Exception('Invalid admin email address');
                    }
                    if (!filter_var($settings['support_email'], FILTER_VALIDATE_EMAIL)) {
                        throw new Exception('Invalid support email address');
                    }

                    // Update subscription settings in database
                    updateSystemSetting('subscription_system_enabled', $subscriptionSystemEnabled);
                    updateSystemSetting('default_subscription_plan', $defaultSubscriptionPlan);
                    updateSystemSetting('subscription_required_for_registration', $subscriptionRequiredForRegistration);
                    updateSystemSetting('subscription_activation_required', $subscriptionActivationRequired);

                    // Save general settings to database
                    foreach ($settings as $key => $value) {
                        updateSystemSetting($key, $value);
                    }

                    if ($settings['site_name'] !== '' && $settings['site_name'] !== $previousSiteName) {
                        $newSiteName = $settings['site_name'];
                        $newTeamLabel = trim($newSiteName . ' Team');

                        try {
                            $db->prepare("
                                UPDATE certificate_settings
                                SET organization_name = ?
                                WHERE organization_name IS NULL OR organization_name = '' OR organization_name = ?
                            ")->execute([$newSiteName, $previousSiteName]);
                        } catch (Throwable $e) {
                            error_log('Failed to sync certificate organization name with site name: ' . $e->getMessage());
                        }

                        try {
                            $stmt = $db->prepare("
                                UPDATE email_templates
                                SET subject = REPLACE(subject, ?, ?),
                                    body = REPLACE(REPLACE(body, ?, ?), ?, ?)
                            ");
                            $stmt->execute([
                                $previousSiteName,
                                $newSiteName,
                                $previousSiteName,
                                $newSiteName,
                                $previousTeamLabel,
                                $newTeamLabel
                            ]);
                        } catch (Throwable $e) {
                            error_log('Failed to sync email template brand names with site name: ' . $e->getMessage());
                        }
                    }

                    $envUpdates = [
                        'APP_NAME' => $settings['site_name'],
                        'SUBSCRIPTION_SYSTEM_ENABLED' => $subscriptionSystemEnabled,
                        'SUBSCRIPTION_REQUIRED_FOR_REGISTRATION' => $subscriptionRequiredForRegistration,
                        'SUBSCRIPTION_ACTIVATION_REQUIRED' => $subscriptionActivationRequired,
                        'DEFAULT_SUBSCRIPTION_PLAN' => (string) $defaultSubscriptionPlan,
                    ];

                    // Handle Email Settings (.env update) — values are allowlisted + validated.
                    if (isset($_POST['mail_host'])) {
                        $mailFromName = trim((string) ($_POST['mail_from_name'] ?? ''));
                        if ($mailFromName === '' || $mailFromName === $previousSiteName) {
                            $mailFromName = $settings['site_name'];
                        }

                        $envUpdates += [
                            'MAIL_HOST' => trim((string) ($_POST['mail_host'] ?? '')),
                            'MAIL_PORT' => trim((string) ($_POST['mail_port'] ?? '')),
                            'MAIL_USERNAME' => trim((string) ($_POST['mail_username'] ?? '')),
                            'MAIL_PASSWORD' => (string) ($_POST['mail_password'] ?? ''),
                            'MAIL_ENCRYPTION' => trim((string) ($_POST['mail_encryption'] ?? '')),
                            'MAIL_FROM_ADDRESS' => trim((string) ($_POST['mail_from_address'] ?? '')),
                            'MAIL_FROM_NAME' => $mailFromName,
                        ];
                    }

                    if (!function_exists('updateEnvFileValues')) {
                        require_once __DIR__ . '/../includes/security.php';
                    }
                    if (function_exists('updateEnvFileValues')) {
                        if (!updateEnvFileValues($envUpdates)) {
                            error_log('system_settings: failed to update .env safely (path/permissions/validation).');
                        }
                    }

                    // Log the action
                    AuditLog::logSystemAction('system_settings_updated', $user['id'], [
                        'updated_by' => $user['username'],
                        'settings_count' => count($settings)
                    ]);

                    // Clear cache to ensure immediate effect
                    clearSystemSettingsCache();

                    // Redirect to prevent form resubmission and show fresh data
                    $_SESSION['settings_saved'] = true;
                    if (ob_get_level()) {
                        ob_end_clean();
                    }
                    header('Location: system_settings.php');
                    exit;


                case 'clear_cache':
                    // Clear system settings cache and any other cached data
                    clearSystemSettingsCache();

                    // Clear other potential caches
                    if (function_exists('opcache_reset')) {
                        opcache_reset();
                    }

                    AuditLog::logSystemAction('cache_cleared', $user['id'], [
                        'cleared_by' => $user['username']
                    ]);

                    // Redirect to prevent form resubmission
                    $_SESSION['cache_cleared'] = true;
                    if (ob_get_level()) {
                        ob_end_clean();
                    }
                    header('Location: system_settings.php');
                    exit;


                case 'reset_to_defaults':
                    if (!isset($_POST['confirm_reset'])) {
                        throw new Exception('Please confirm that you want to reset to defaults');
                    }

                    // Reset settings to defaults
                    $defaultSettings = [
                        'site_name' => 'EM Edu Platform',
                        'site_description' => 'Educational Management Platform',
                        'admin_email' => 'admin@eduplatform.com',
                        'support_email' => 'support@eduplatform.com',
                        'max_upload_size' => 10,
                        'session_timeout' => 3600,
                        'maintenance_mode' => 0,
                        'allow_registration' => 1,
                        'email_verification_required' => 1,
                        'admin_activation_enabled' => 1,
                        'auto_activation_enabled' => 0,
                        'default_course_access' => 'enrolled',
                        'backup_frequency' => 'daily',
                        'log_retention_days' => 90,
                        'allowed_course_levels' => 'beginner, intermediate, advanced'
                    ];

                    // Reset all settings to defaults in database
                    foreach ($defaultSettings as $key => $value) {
                        updateSystemSetting($key, $value);
                    }

                    AuditLog::logSystemAction('settings_reset_to_defaults', $user['id'], [
                        'reset_by' => $user['username']
                    ]);

                    // Clear cache to ensure immediate effect
                    clearSystemSettingsCache();

                    // Redirect to prevent form resubmission
                    $_SESSION['settings_reset'] = true;
                    if (ob_get_level()) {
                        ob_end_clean();
                    }
                    header('Location: system_settings.php');
                    exit;

            }
        } catch (Exception $e) {
            $error_message = ($e instanceof PDOException)
                ? 'Database operation failed. Please try again.'
                : $e->getMessage();
            error_log("System settings error: " . $e->getMessage());
        }
    }
}

// Check if settings were just saved (from redirect) - AFTER POST handling
if (isset($_SESSION['settings_saved'])) {
    $success_message = 'System settings updated successfully';
    unset($_SESSION['settings_saved']);
}

// Check if cache was cleared
if (isset($_SESSION['cache_cleared'])) {
    $success_message = 'System cache cleared successfully';
    unset($_SESSION['cache_cleared']);
}

// Check if settings were reset
if (isset($_SESSION['settings_reset'])) {
    $success_message = 'Settings reset to defaults successfully';
    unset($_SESSION['settings_reset']);
}

// Now include header.php AFTER POST handling is complete
$pageTitle = 'System Settings';
require_once '../includes/header.php';

// Ensure CSRF token is generated for forms
if (!isset($_SESSION['csrf_token'])) {
    generateCSRFToken();
}

// Load current settings from database
$currentSettings = [
    'site_name' => getSystemSetting('site_name', 'EM Edu Platform'),
    'site_description' => getSystemSetting('site_description', 'Educational Management Platform'),
    'admin_email' => getSystemSetting('admin_email', 'admin@eduplatform.com'),
    'support_email' => getSystemSetting('support_email', 'support@eduplatform.com'),
    'max_upload_size' => (int) getSystemSetting('max_upload_size', '10'),
    'session_timeout' => (int) getSystemSetting('session_timeout', '3600'),
    'maintenance_mode' => getSystemSetting('maintenance_mode', '0') === '1',
    'allow_registration' => getSystemSetting('allow_registration', '1') === '1',
    'email_verification_required' => getSystemSetting('email_verification_required', '1') === '1',
    'admin_activation_enabled' => getSystemSetting('admin_activation_enabled', '1') === '1',
    'auto_activation_enabled' => getSystemSetting('auto_activation_enabled', '0') === '1',
    'default_course_access' => getSystemSetting('default_course_access', 'enrolled'),
    'backup_frequency' => getSystemSetting('backup_frequency', 'daily'),
    'log_retention_days' => (int) getSystemSetting('log_retention_days', '90'),
    'allowed_course_levels' => getSystemSetting('allowed_course_levels', 'beginner, intermediate, advanced')
];

// Load subscription settings from database
$subscriptionSettings = [
    'subscription_system_enabled' => getSystemSetting('subscription_system_enabled', 'false'),
    'default_subscription_plan' => getSystemSetting('default_subscription_plan', '1'),
    'subscription_required_for_registration' => getSystemSetting('subscription_required_for_registration', 'false'),
    'subscription_activation_required' => getSystemSetting('subscription_activation_required', 'false')
];

// Get system information
$systemInfo = [
    'php_version' => PHP_VERSION,
    'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
    'database_version' => 'Unknown',
    'total_users' => 0,
    'total_courses' => 0,
    'disk_usage' => 'Unknown'
];

if ($db) {
    try {
        $stmt = $db->query("SELECT VERSION() as version");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($result) {
            $systemInfo['database_version'] = $result['version'];
        }

        $stmt = $db->query("SELECT COUNT(*) as count FROM users");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($result) {
            $systemInfo['total_users'] = $result['count'];
        }

        $stmt = $db->query("SELECT COUNT(*) as count FROM courses");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($result) {
            $systemInfo['total_courses'] = $result['count'];
        }
    } catch (Exception $e) {
        error_log("Error getting system info: " . $e->getMessage());
    }
}
?>

<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800"><?php echo $pageTitle; ?></h1>
        <p class="text-gray-600 mt-2">Configure global system settings and preferences</p>
    </div>

    <?php if ($success_message): ?>
        <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-6 flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            <?php echo htmlspecialchars($success_message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <?php if ($error_message): ?>
        <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-6 flex items-center">
            <i class="fas fa-exclamation-circle mr-2"></i>
            <?php echo htmlspecialchars($error_message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Settings Form -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">General Settings</h2>
                </div>

                <form method="POST" class="p-6 space-y-6">
                    <input type="hidden" name="action" value="update_settings">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">

                    <!-- Site Information -->
                    <div class="space-y-4">
                        <h3 class="text-md font-medium text-gray-900">Site Information</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Site Name</label>
                                <input type="text" name="site_name"
                                    value="<?php echo htmlspecialchars($currentSettings['site_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" required
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Admin Email</label>
                                <input type="email" name="admin_email"
                                    value="<?php echo htmlspecialchars($currentSettings['admin_email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" required
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Site Description</label>
                            <textarea name="site_description" rows="3"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"><?php echo htmlspecialchars($currentSettings['site_description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Support Email</label>
                            <input type="email" name="support_email"
                                value="<?php echo htmlspecialchars($currentSettings['support_email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>

                    <!-- System Configuration -->
                    <div class="space-y-4">
                        <h3 class="text-md font-medium text-gray-900">System Configuration</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Max Upload Size (MB)</label>
                                <input type="number" name="max_upload_size"
                                    value="<?php echo htmlspecialchars($currentSettings['max_upload_size'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" min="1"
                                    max="100" required
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Session Timeout (seconds)</label>
                                <input type="number" name="session_timeout"
                                    value="<?php echo htmlspecialchars($currentSettings['session_timeout'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                                    min="300" max="86400" required
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Backup Frequency</label>
                                <select name="backup_frequency"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option value="hourly" <?php echo $currentSettings['backup_frequency'] === 'hourly' ? 'selected' : ''; ?>>Hourly</option>
                                    <option value="daily" <?php echo $currentSettings['backup_frequency'] === 'daily' ? 'selected' : ''; ?>>Daily</option>
                                    <option value="weekly" <?php echo $currentSettings['backup_frequency'] === 'weekly' ? 'selected' : ''; ?>>Weekly</option>
                                    <option value="monthly" <?php echo $currentSettings['backup_frequency'] === 'monthly' ? 'selected' : ''; ?>>Monthly</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Log Retention (days)</label>
                                <input type="number" name="log_retention_days"
                                    value="<?php echo htmlspecialchars($currentSettings['log_retention_days'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                                    min="7" max="365" required
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Default Course Access</label>
                            <select name="default_course_access"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="public" <?php echo $currentSettings['default_course_access'] === 'public' ? 'selected' : ''; ?>>Public (anyone can view)</option>
                                <option value="enrolled" <?php echo $currentSettings['default_course_access'] === 'enrolled' ? 'selected' : ''; ?>>
                                    Enrolled (must be enrolled)</option>
                                <option value="private" <?php echo $currentSettings['default_course_access'] === 'private' ? 'selected' : ''; ?>>Private (admin approval required)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Allowed Course Levels (Comma-separated)</label>
                            <input type="text" name="allowed_course_levels"
                                value="<?php echo htmlspecialchars($currentSettings['allowed_course_levels'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <p class="mt-1 text-xs text-gray-500">Enter levels separated by commas (e.g., beginner, intermediate, advanced)</p>
                        </div>
                    </div>

                    <!-- Feature Toggles -->
                    <div class="space-y-4">
                        <h3 class="text-md font-medium text-gray-900">Feature Settings</h3>

                        <div class="space-y-3">
                            <div class="flex items-center">
                                <input type="checkbox" name="maintenance_mode" value="1" <?php echo $currentSettings['maintenance_mode'] ? 'checked' : ''; ?>
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-900">
                                    Maintenance Mode (disable user access)
                                </label>
                            </div>

                            <div class="flex items-center">
                                <input type="checkbox" name="allow_registration" value="1" <?php echo $currentSettings['allow_registration'] ? 'checked' : ''; ?>
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-900">
                                    Allow New User Registration
                                </label>
                            </div>

                            <div class="flex items-center">
                                <input type="checkbox" name="email_verification_required" value="1" <?php echo $currentSettings['email_verification_required'] ? 'checked' : ''; ?>
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-900">
                                    Require Email Verification
                                </label>
                            </div>

                            <div class="flex items-center">
                                <input type="checkbox" name="admin_activation_enabled" value="1" <?php echo $currentSettings['admin_activation_enabled'] ? 'checked' : ''; ?>
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-900">
                                    Require Admin Approval
                                </label>
                            </div>

                            <div class="flex items-center">
                                <input type="checkbox" name="auto_activation_enabled" value="1" <?php echo $currentSettings['auto_activation_enabled'] ? 'checked' : ''; ?>
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-900">
                                    Auto-Activate Users (Skip All Checks)
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Subscription Settings -->
                    <div class="space-y-4">
                        <h3 class="text-md font-medium text-gray-900">Subscription Settings</h3>

                        <div class="space-y-3">
                            <div class="flex items-center">
                                <input type="checkbox" name="subscription_system_enabled" value="1" <?php echo $subscriptionSettings['subscription_system_enabled'] === 'true' ? 'checked' : ''; ?>
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-900">
                                    Enable Subscription System
                                </label>
                            </div>

                            <div class="flex items-center">
                                <input type="checkbox" name="subscription_required_for_registration" value="1" <?php echo $subscriptionSettings['subscription_required_for_registration'] === 'true' ? 'checked' : ''; ?>
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-900">
                                    Require Subscription for Registration
                                </label>
                            </div>

                            <div class="flex items-center">
                                <input type="checkbox" name="subscription_activation_required" value="1" <?php echo $subscriptionSettings['subscription_activation_required'] === 'true' ? 'checked' : ''; ?>
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-900">
                                    Require Active Plan for Account Activation
                                </label>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Default Subscription Plan</label>
                                <select name="default_subscription_plan"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <?php
                                    $plans = [];
                                    if (function_exists('getSubscriptionPlans')) {
                                        $plans = getSubscriptionPlans();
                                    }
                                    if (empty($plans)): ?>
                                        <option value="">No subscription plans available</option>
                                    <?php else: ?>
                                        <?php foreach ($plans as $plan): ?>
                                            <option value="<?php echo $plan['id']; ?>" <?php echo $subscriptionSettings['default_subscription_plan'] == $plan['id'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($plan['name'] ?? 'Unnamed Plan', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <p class="text-xs text-gray-500 mt-1">Plan assigned to new users by default</p>
                            </div>
                        </div>
                    </div>

                    <!-- Email Settings (.env) -->
                    <div class="space-y-4">
                        <h3 class="text-md font-medium text-gray-900">Email Settings (SMTP)</h3>
                        <p class="text-sm text-gray-500">These settings are saved directly to the .env file.</p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">SMTP Host</label>
                                <input type="text" name="mail_host" value="<?php echo htmlspecialchars(EnvLoader::get('MAIL_HOST', '')); ?>"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">SMTP Port</label>
                                <input type="number" name="mail_port" value="<?php echo htmlspecialchars(EnvLoader::get('MAIL_PORT', '587')); ?>"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">SMTP Username</label>
                                <input type="text" name="mail_username" value="<?php echo htmlspecialchars(EnvLoader::get('MAIL_USERNAME', '')); ?>"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">SMTP Password</label>
                                <input type="password" name="mail_password" value="<?php echo !empty(EnvLoader::get('MAIL_PASSWORD')) ? '********' : ''; ?>"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                             <div>
                                <label class="block text-sm font-medium text-gray-700">Encryption</label>
                                <select name="mail_encryption" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option value="tls" <?php echo EnvLoader::get('MAIL_ENCRYPTION') === 'tls' ? 'selected' : ''; ?>>TLS</option>
                                    <option value="ssl" <?php echo EnvLoader::get('MAIL_ENCRYPTION') === 'ssl' ? 'selected' : ''; ?>>SSL</option>
                                    <option value="" <?php echo EnvLoader::get('MAIL_ENCRYPTION') === '' ? 'selected' : ''; ?>>None</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">From Address</label>
                                <input type="email" name="mail_from_address" value="<?php echo htmlspecialchars(EnvLoader::get('MAIL_FROM_ADDRESS', '')); ?>"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">From Name</label>
                                <input type="text" name="mail_from_name" value="<?php echo htmlspecialchars(str_replace('"', '', EnvLoader::get('MAIL_FROM_NAME', ''))); ?>"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 pt-6">
                        <button type="submit"
                            class="px-6 py-2 bg-blue-600 text-white rounded-md font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            <i class="fas fa-save mr-2"></i>Save Settings
                        </button>
                    </div>
                </form>
            </div>

            <!-- System Actions -->
            <div class="bg-white rounded-lg shadow mt-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">System Actions</h2>
                </div>

                <div class="p-6 space-y-4">
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <h3 class="text-sm font-medium text-gray-900">Clear System Cache</h3>
                            <p class="text-sm text-gray-500">Clear cached data to refresh system performance</p>
                        </div>
                        <form method="POST" class="inline">
                            <input type="hidden" name="action" value="clear_cache">
                            <input type="hidden" name="csrf_token"
                                value="<?php echo htmlspecialchars(generateCSRFToken(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
                            <button type="submit"
                                class="px-4 py-2 bg-yellow-600 text-white rounded-md text-sm font-medium hover:bg-yellow-700">
                                <i class="fas fa-broom mr-1"></i>Clear Cache
                            </button>
                        </form>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-red-50 rounded-lg">
                        <div>
                            <h3 class="text-sm font-medium text-red-900">Reset to Defaults</h3>
                            <p class="text-sm text-red-700">Reset all settings to system defaults</p>
                        </div>
                        <button onclick="confirmReset()"
                            class="px-4 py-2 bg-red-600 text-white rounded-md text-sm font-medium hover:bg-red-700">
                            <i class="fas fa-undo mr-1"></i>Reset Settings
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Information Sidebar -->
        <div class="space-y-6">
            <!-- System Info -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">System Information</h2>
                </div>
                <div class="p-6 space-y-3">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">PHP Version:</span>
                        <span
                            class="text-sm font-medium"><?php echo htmlspecialchars($systemInfo['php_version'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Database:</span>
                        <span
                            class="text-sm font-medium"><?php echo htmlspecialchars(substr($systemInfo['database_version'], 0, 20)); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Total Users:</span>
                        <span
                            class="text-sm font-medium"><?php echo number_format($systemInfo['total_users']); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Total Courses:</span>
                        <span
                            class="text-sm font-medium"><?php echo number_format($systemInfo['total_courses']); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Server:</span>
                        <span
                            class="text-sm font-medium"><?php echo htmlspecialchars(substr($systemInfo['server_software'], 0, 20)); ?></span>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Quick Actions</h2>
                </div>
                <div class="p-6 space-y-3">
                    <a href="users.php"
                        class="block w-full text-left px-4 py-2 text-sm text-gray-700 bg-gray-50 rounded-md hover:bg-gray-100">
                        <i class="fas fa-users mr-2"></i>Manage Users
                    </a>
                    <a href="courses.php"
                        class="block w-full text-left px-4 py-2 text-sm text-gray-700 bg-gray-50 rounded-md hover:bg-gray-100">
                        <i class="fas fa-book mr-2"></i>Manage Courses
                    </a>
                    <a href="reports.php"
                        class="block w-full text-left px-4 py-2 text-sm text-gray-700 bg-gray-50 rounded-md hover:bg-gray-100">
                        <i class="fas fa-chart-bar mr-2"></i>View Reports
                    </a>
                    <a href="audit_logs.php"
                        class="block w-full text-left px-4 py-2 text-sm text-gray-700 bg-gray-50 rounded-md hover:bg-gray-100">
                        <i class="fas fa-history mr-2"></i>Audit Logs
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmReset() {
        if (confirm('Are you sure you want to reset all system settings to their default values? This action cannot be undone.')) {
            const form = document.createElement('form');
            form.method = 'POST';
            const csrfToken = document.querySelector('input[name="csrf_token"]')?.value || '';
            form.innerHTML = `
            <input type="hidden" name="action" value="reset_to_defaults">
            <input type="hidden" name="confirm_reset" value="1">
            <input type="hidden" name="csrf_token" value="${csrfToken}">
        `;
            document.body.appendChild(form);
            form.submit();
        }
    }
</script>

<?php require_once '../includes/footer.php'; ?>
