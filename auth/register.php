<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// auth/register.php

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/pwa.php';

// Safe require helper
function safeRequire($file) {
    if (file_exists($file)) {
        require_once $file;
    }
}

// Additional specific requires that bootstrap might not cover or are specific to registration
safeRequire(__DIR__ . '/../includes/email_functions.php');
safeRequire(__DIR__ . '/../includes/subscription_functions.php');
// auth and csrf are already in bootstrap, but re-including via require_once is harmless.
safeRequire(__DIR__ . '/../includes/auth.php');

$db = function_exists('getDB') ? getDB() : null;
if (!$db) {
    require_once __DIR__ . '/../config/db.php'; // Fallback
    $db = function_exists('getDB') ? getDB() : null;
}

// Initialize session if needed (Bootstrap does it, but redundant check is fine)
try {
    if (class_exists('SessionManager') && session_status() === PHP_SESSION_NONE) {
        SessionManager::initialize();
    }
} catch (Exception $e) {
    error_log('register.php session init: ' . $e->getMessage());
}

// Load Controller
require_once __DIR__ . '/../includes/controllers/register_controller.php';

$registerNextTarget = function_exists('getAuthNextTarget') ? getAuthNextTarget(null, false) : null;
$loginPageUrl = function_exists('buildAuthUrlWithNext') ? buildAuthUrlWithNext('login.php', $registerNextTarget) : 'login.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(getAppPageTitle('Register'), ENT_QUOTES); ?></title>
    <?php renderPwaHeadTags(function_exists('getAppBrandName') ? getAppBrandName() : 'EduBasic'); ?>
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/site-fonts.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/vendor/fontawesome/css/all.min.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/tailwind-public.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/dark-mode.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/auth-surfaces.css', '../'), ENT_QUOTES); ?>">
    <script src="<?php echo htmlspecialchars(asset_relative_url('assets/js/theme-core.js', '../'), ENT_QUOTES); ?>"></script>
    <style>
        .brand-icon { background: linear-gradient(135deg, #047857, #0f766e 55%, #2563eb); }
        @keyframes pulse-ring { 0% { transform: scale(0.9); opacity: 1; } 100% { transform: scale(1.3); opacity: 0; } }
        .pulse-ring::before { content: ''; position: absolute; inset: -6px; border-radius: 50%; border: 3px solid rgba(16, 185, 129, 0.26); animation: pulse-ring 2s infinite; }
        .field-input:focus {
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.12);
            border-color: rgba(5, 150, 105, 0.6);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 transition-colors duration-300 dark:bg-slate-900 dark:text-slate-100">
    <!-- Theme Toggle -->
    <div class="absolute top-4 right-4 z-50">
        <button id="theme-toggle" class="auth-theme-toggle p-3 rounded-full shadow-lg text-gray-800 dark:text-gray-200 hover:scale-105 transition-transform">
            <i class="fas fa-sun hidden dark:block text-amber-500 text-lg"></i>
            <i class="fas fa-moon block dark:hidden text-slate-600 text-lg"></i>
        </button>
    </div>
    <div class="w-full max-w-2xl flex flex-col gap-4">
    <div data-announcement-slot="auth_banner" data-announcement-limit="2"></div>
    <div class="auth-surface-card rounded-2xl shadow-xl w-full max-w-2xl p-8 dark:bg-slate-800 dark:border dark:border-slate-700">
        <div class="text-center mb-8">
            <div class="auth-kicker mx-auto mb-4">
                <i class="fas fa-user-shield"></i>
                <span>Student onboarding</span>
            </div>
            <div class="relative mx-auto brand-icon text-white w-16 h-16 rounded-full flex items-center justify-center mb-4 pulse-ring">
                <i class="fas fa-user-plus text-2xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Create Account</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">Set up your student account, verify your email, and continue straight into learning.</p>
        </div>

        <?php if ($success): ?>
            <div class="auth-notice success mb-6">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    <span><?php echo htmlspecialchars($success, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                </div>
                <div class="mt-3">
                    <a href="<?php echo htmlspecialchars($loginPageUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" class="auth-primary-btn inline-flex items-center px-4 py-2 rounded-md transition">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Login Now
                    </a>
                </div>
            </div>
        <?php elseif (!$allowRegistration): ?>
            <!-- Registration Disabled - Show proper message page -->
            <div class="text-center py-8">
                <div class="auth-surface-icon auth-surface-icon--danger mx-auto mb-6">
                    <i class="fas fa-ban text-3xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Registration Currently Unavailable</h2>
                <div class="auth-panel error mb-6">
                    <div class="flex items-start justify-center mb-4">
                        <i class="fas fa-info-circle text-xl mr-3 mt-1"></i>
                        <div class="text-left">
                            <h3 class="text-lg font-semibold mb-2">Registration Disabled</h3>
                            <p class="mb-3">
                                New user registration is currently disabled by the administrator.
                                This may be temporary while we update our systems or manage capacity.
                            </p>
                            <p class="text-sm">
                                If you need access to the platform, please contact the administrator or support team.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="space-y-3">
                    <a href="<?php echo htmlspecialchars($loginPageUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" class="auth-primary-btn inline-flex items-center justify-center w-full font-semibold py-3 px-6 rounded-lg transition duration-300">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Already Have an Account? Sign In
                    </a>
                    <div class="text-sm text-gray-600 dark:text-gray-400 mt-4">
                        <p>Need help? Contact support at:</p>
                        <p class="font-medium text-emerald-700 dark:text-emerald-300 mt-1">
                            <?php
                            try {
                                $supportEmail = function_exists('getSystemSetting') ? getSystemSetting('support_email', 'support@eduplatform.com') : 'support@eduplatform.com';
                                echo htmlspecialchars($supportEmail, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                            } catch (Exception $e) {
                                echo 'support@eduplatform.com';
                            }
                            ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($allowRegistration && !$success): ?>
            <!-- Show registration form when registration is enabled and not showing success message -->
            <?php if ($error): ?>
                <!-- Show error message if there's an error -->
                <div class="bg-red-50 text-red-700 p-3 rounded-lg mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <span><?php echo htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST" autocomplete="off">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
                <input type="hidden" name="next" value="<?php echo htmlspecialchars($registerNextTarget ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">

                <?php
                // Check if subscription system is enabled
                $subscriptionSystemEnabled = function_exists('isSubscriptionSystemEnabled') ? isSubscriptionSystemEnabled() : false;

                if ($subscriptionSystemEnabled) {
                    // Get available subscription plans
                    $plans = function_exists('getSubscriptionPlans') ? getSubscriptionPlans() : [];
                    $hasPaymentMethods = function_exists('hasActivePaymentMethods') ? hasActivePaymentMethods() : false;
                    $subscriptionRequiredForRegistration = function_exists('getSystemSetting')
                        ? (getSystemSetting('subscription_required_for_registration', 'false') === 'true')
                        : false;
                    $singleFreePlan = null;
                    if (count($plans) === 1) {
                        $candidatePlan = $plans[0];
                        if ((float) ($candidatePlan['price'] ?? 0) <= 0) {
                            $singleFreePlan = $candidatePlan;
                        }
                    }
                } else {
                    $plans = [];
                    $hasPaymentMethods = false;
                    $subscriptionRequiredForRegistration = false;
                    $singleFreePlan = null;
                }
                ?>

                <?php if ($subscriptionSystemEnabled): ?>
                    <!-- Subscription Plan Selection -->
                    <div class="mb-6">
                        <?php if ($singleFreePlan): ?>
                            <input type="hidden" name="subscription_plan" value="<?php echo (int) ($singleFreePlan['id'] ?? 0); ?>">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Starter Access Included</h3>
                            <div class="p-4 border border-blue-200 bg-blue-50 rounded-xl">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <div class="font-semibold text-blue-900"><?php echo htmlspecialchars($singleFreePlan['name'] ?? 'Free Access', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></div>
                                        <p class="text-sm text-blue-800 mt-1">
                                            <?php echo htmlspecialchars($singleFreePlan['description'] ?? 'Your account will start on the current free plan.', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                        </p>
                                        <p class="text-xs text-blue-700 mt-2">
                                            <?php if ($subscriptionRequiredForRegistration): ?>
                                                We selected the only available plan automatically so you can finish registration faster.
                                            <?php else: ?>
                                                We will start you on this free plan. You can change it later from your subscription page.
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <div class="text-2xl font-bold text-blue-700">FREE</div>
                                        <div class="text-xs text-blue-700">
                                            <?php echo (int) ($singleFreePlan['duration_days'] ?? 0) > 0 ? 'for ' . (int) $singleFreePlan['duration_days'] . ' days' : 'active access'; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Choose Your Subscription Plan</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                <?php foreach ($plans as $plan): ?>
                                    <label class="relative">
                                        <input type="radio" name="subscription_plan" value="<?php echo $plan['id']; ?>"
                                               class="sr-only peer" <?php echo ($allowRegistration && $subscriptionRequiredForRegistration) ? 'required' : ''; ?>
                                               <?php echo (isset($_POST['subscription_plan']) && $_POST['subscription_plan'] == $plan['id']) ? 'checked' : ''; ?>
                                               <?php echo !$allowRegistration ? 'disabled' : ''; ?>>
                                        <div class="p-4 border-2 border-gray-200 rounded-lg <?php echo $allowRegistration ? 'cursor-pointer hover:border-gray-300' : 'opacity-50 cursor-not-allowed'; ?> peer-checked:border-blue-500 peer-checked:bg-blue-50 transition-all duration-200">
                                            <div class="flex items-center justify-between mb-2">
                                                <h4 class="font-semibold text-gray-800 dark:text-gray-200"><?php echo htmlspecialchars($plan['name'] ?? 'Unnamed Plan', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h4>
                                                <div class="text-right">
                                                    <div class="text-2xl font-bold text-blue-600">
                                                        <?php
                                                        $displayCurrency = function_exists('getDisplayCurrency') ? getDisplayCurrency($plan['currency'] ?? null) : ($plan['currency'] ?? 'SAR');
                                                        echo $plan['price'] > 0 ? formatCurrency($plan['price'], $displayCurrency) : 'FREE';
                                                        ?>
                                                    </div>
                                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                                        <?php echo $plan['duration_days'] == 365 ? 'per year' : ($plan['duration_days'] == 30 ? 'per month' : 'for ' . $plan['duration_days'] . ' days'); ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-2"><?php echo htmlspecialchars($plan['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                                <strong>Features:</strong> <?php echo isset($plan['max_courses']) && $plan['max_courses'] !== null ? ((int) $plan['max_courses'] < 0 ? 'Unlimited enrollments' : ((int) $plan['max_courses'] === 0 ? 'No new enrollments' : 'Enroll in up to ' . (int) $plan['max_courses'] . ' courses')) : 'Full access'; ?>
                                                <?php if ($plan['price'] > 0 && !$hasPaymentMethods): ?>
                                                    <br><span class="text-orange-600 font-medium">Paid checkout unavailable unless a full discount code is applied</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </label>
                                <?php endforeach; ?>
                            </div>

                            <?php if (!$subscriptionRequiredForRegistration): ?>
                                <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">
                                    Selecting a plan is optional. You can register first and subscribe later.
                                </p>
                            <?php endif; ?>

                            <?php if (!$hasPaymentMethods): ?>
                                <div class="mt-4 p-4 bg-orange-50 border border-orange-200 rounded-lg">
                                    <div class="flex items-start">
                                        <i class="fas fa-info-circle text-orange-500 mt-0.5 mr-3"></i>
                                        <div>
                                            <h4 class="text-sm font-medium text-orange-800">Payment System Unavailable</h4>
                                            <p class="text-sm text-orange-700 mt-1">
                                                No live payment methods are currently configured. Users can continue with free plans or with a valid full discount code that reduces the price to zero.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <!-- Hidden input for subscription plan when system is disabled (defaults to 0) -->
                    <input type="hidden" name="subscription_plan" value="0">
                <?php endif; ?>

                <?php if ($subscriptionSystemEnabled && !empty($plans)): ?>
                    <div class="mb-6">
                        <label for="promotion_code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Discount or Free Code</label>
                        <div class="flex flex-col sm:flex-row gap-2">
                            <div class="relative flex-1">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-ticket-alt text-gray-400"></i>
                                </div>
                                <input
                                    type="text"
                                    id="promotion_code"
                                    name="promotion_code"
                                    class="w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white dark:bg-slate-700 dark:text-white dark:placeholder-gray-400 <?php echo !$allowRegistration ? 'opacity-50 cursor-not-allowed' : ''; ?>"
                                    placeholder="Enter code if you have one"
                                    value="<?php echo isset($_POST['promotion_code']) ? htmlspecialchars($_POST['promotion_code'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : ''; ?>"
                                    <?php echo !$allowRegistration ? 'disabled' : ''; ?>
                                >
                            </div>
                            <button
                                type="button"
                                id="apply-promotion-button"
                                class="shrink-0 px-4 py-3 bg-slate-900 hover:bg-slate-800 text-white font-semibold rounded-lg transition disabled:opacity-60 disabled:cursor-not-allowed"
                                <?php echo !$allowRegistration ? 'disabled' : ''; ?>
                            >
                                Apply Code
                            </button>
                        </div>
                        <div id="promotion-feedback" class="hidden mt-3 rounded-lg border px-4 py-3 text-sm"></div>
                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                            Select your plan first, then use Apply Code to check it immediately. Final validation still happens securely when you submit registration.
                        </p>
                    </div>
                <?php endif; ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="first_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">First Name</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400"></i>
                            </div>
                            <input type="text" id="first_name" name="first_name" class="w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white dark:bg-slate-700 dark:text-white dark:placeholder-gray-400 <?php echo !$allowRegistration ? 'opacity-50 cursor-not-allowed' : ''; ?>" placeholder="Enter your first name" value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : ''; ?>" <?php echo !$allowRegistration ? 'disabled' : 'required'; ?>>
                        </div>
                    </div>

                    <div>
                        <label for="last_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Last Name</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400"></i>
                            </div>
                            <input type="text" id="last_name" name="last_name" class="w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white dark:bg-slate-700 dark:text-white dark:placeholder-gray-400 <?php echo !$allowRegistration ? 'opacity-50 cursor-not-allowed' : ''; ?>" placeholder="Enter your last name" value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : ''; ?>" <?php echo !$allowRegistration ? 'disabled' : 'required'; ?>>
                        </div>
                    </div>

                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Username</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user-tag text-gray-400"></i>
                            </div>
                            <input type="text" id="username" name="username" class="w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white dark:bg-slate-700 dark:text-white dark:placeholder-gray-400 <?php echo !$allowRegistration ? 'opacity-50 cursor-not-allowed' : ''; ?>" placeholder="Choose a username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : ''; ?>" <?php echo !$allowRegistration ? 'disabled' : 'required'; ?>>
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email Address</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400"></i>
                            </div>
                            <input type="email" id="email" name="email" class="w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white dark:bg-slate-700 dark:text-white dark:placeholder-gray-400 <?php echo !$allowRegistration ? 'opacity-50 cursor-not-allowed' : ''; ?>" placeholder="Enter your email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : ''; ?>" <?php echo !$allowRegistration ? 'disabled' : 'required'; ?>>
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" id="password" name="password" class="w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white dark:bg-slate-700 dark:text-white dark:placeholder-gray-400 <?php echo !$allowRegistration ? 'opacity-50 cursor-not-allowed' : ''; ?>" placeholder="Create a password" <?php echo !$allowRegistration ? 'disabled' : 'required'; ?>>
                        </div>
                    </div>

                    <div>
                        <label for="confirm_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Confirm Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" id="confirm_password" name="confirm_password" class="w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white dark:bg-slate-700 dark:text-white dark:placeholder-gray-400 <?php echo !$allowRegistration ? 'opacity-50 cursor-not-allowed' : ''; ?>" placeholder="Confirm your password" <?php echo !$allowRegistration ? 'disabled' : 'required'; ?>>
                        </div>
                    </div>
                </div>

                <button type="submit" class="auth-primary-btn w-full font-semibold py-3.5 px-4 rounded-xl transition duration-300 flex items-center justify-center shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    <i class="fas fa-user-plus mr-2"></i>
                    Create Account
                </button>
            </form>

            <div class="mt-6 text-center space-y-3">
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Already have an account?
                    <a href="<?php echo htmlspecialchars($loginPageUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" class="text-emerald-700 dark:text-emerald-300 hover:text-emerald-800 dark:hover:text-emerald-200 font-medium">Sign in</a>
                </p>
                <div class="pt-2">
                    <a href="../index.php" class="auth-secondary-btn inline-flex items-center px-6 py-3 font-semibold rounded-xl transition duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                        <i class="fas fa-home mr-2"></i>
                        Back to Home
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
    <script nonce="<?php echo function_exists('cspNonceAttr') ? cspNonceAttr() : ''; ?>">
        document.addEventListener('DOMContentLoaded', function() {
            try {
                const themeBtn = document.getElementById('theme-toggle');
                themeBtn?.addEventListener('click', () => {
                    if (window.EduTheme && typeof window.EduTheme.toggle === 'function') {
                        window.EduTheme.toggle(true);
                    }
                });

                if (window.EduTheme) {
                    if (typeof window.EduTheme.init === 'function') {
                        window.EduTheme.init();
                    } else if (typeof window.EduTheme.ensureBodySync === 'function') {
                        window.EduTheme.ensureBodySync();
                    }
                }
            } catch (error) {
                console.warn('Theme initialization skipped:', error);
            }

            const promotionInput = document.getElementById('promotion_code');
            const promotionButton = document.getElementById('apply-promotion-button');
            const promotionFeedback = document.getElementById('promotion-feedback');
            const csrfInput = document.querySelector('input[name="csrf_token"]');
            const emailInput = document.getElementById('email');
            const planInputs = Array.from(document.querySelectorAll('input[name="subscription_plan"]'));

            function getSelectedPlanId() {
                const checkedPlan = planInputs.find((input) => input.checked);
                if (checkedPlan) {
                    return checkedPlan.value;
                }
                const hiddenPlan = document.querySelector('input[name="subscription_plan"][type="hidden"]');
                return hiddenPlan ? hiddenPlan.value : '';
            }

            function renderPromotionFeedback(type, message) {
                if (!promotionFeedback) return;
                promotionFeedback.classList.remove('hidden', 'border-emerald-200', 'bg-emerald-50', 'text-emerald-800', 'border-red-200', 'bg-red-50', 'text-red-700', 'border-blue-200', 'bg-blue-50', 'text-blue-800');
                if (type === 'success') {
                    promotionFeedback.classList.add('border-emerald-200', 'bg-emerald-50', 'text-emerald-800');
                } else if (type === 'error') {
                    promotionFeedback.classList.add('border-red-200', 'bg-red-50', 'text-red-700');
                } else {
                    promotionFeedback.classList.add('border-blue-200', 'bg-blue-50', 'text-blue-800');
                }
                promotionFeedback.innerHTML = message;
                promotionFeedback.classList.remove('hidden');
            }

            function clearPromotionFeedback() {
                if (!promotionFeedback) return;
                promotionFeedback.classList.add('hidden');
                promotionFeedback.innerHTML = '';
            }

            planInputs.forEach((input) => {
                input.addEventListener('change', clearPromotionFeedback);
            });
            promotionInput?.addEventListener('input', clearPromotionFeedback);
            emailInput?.addEventListener('input', clearPromotionFeedback);

            promotionButton?.addEventListener('click', async function () {
                const code = promotionInput?.value.trim() || '';
                const planId = getSelectedPlanId();
                const csrfToken = csrfInput?.value || '';
                const email = emailInput?.value.trim() || '';

                if (!planId) {
                    renderPromotionFeedback('error', 'Select a subscription plan before applying a code.');
                    return;
                }

                if (!code) {
                    renderPromotionFeedback('error', 'Enter a discount code first.');
                    return;
                }

                promotionButton.disabled = true;
                const originalLabel = promotionButton.textContent;
                promotionButton.textContent = 'Checking...';

                try {
                    const response = await fetch('validate_promotion_code.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: new URLSearchParams({
                            csrf_token: csrfToken,
                            promotion_code: code,
                            plan_id: planId,
                            email: email
                        }).toString()
                    });

                    const payload = await response.json().catch(() => ({ success: false, error: 'Invalid server response.' }));
                    if (!payload.success) {
                        renderPromotionFeedback('error', payload.error || 'This code could not be applied.');
                        return;
                    }

                    const data = payload.data || {};
                    const details = [
                        `<div class="font-semibold">${data.message || 'Code applied successfully.'}</div>`,
                        `<div class="mt-2">Original: <strong>${data.original_amount_formatted || ''}</strong></div>`,
                        `<div>Discount: <strong>-${data.discount_amount_formatted || ''}</strong></div>`,
                        `<div>New total: <strong>${data.final_amount_formatted || ''}</strong></div>`
                    ];

                    if (data.is_free) {
                        details.push('<div class="mt-2 text-emerald-700 font-medium">This code makes the registration free. Payment will be skipped after email verification.</div>');
                    }

                    renderPromotionFeedback('success', details.join(''));
                } catch (error) {
                    renderPromotionFeedback('error', 'Could not check the code right now. Please try again.');
                } finally {
                    promotionButton.disabled = false;
                    promotionButton.textContent = originalLabel;
                }
            });
        });
    </script>
    <script nonce="<?php echo function_exists('cspNonceAttr') ? cspNonceAttr() : ''; ?>">
        window.EduAnnouncementsConfig = {
            endpoint: '../public_announcements.php'
        };
    </script>
    <script src="<?php echo htmlspecialchars(asset_relative_url('assets/js/public-announcements.js', '../'), ENT_QUOTES); ?>"></script>
</html>
