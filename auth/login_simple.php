<?php
// Simple login page - no complex dependencies
// Note: Session will be initialized by SessionManager::initialize() later
require_once __DIR__ . '/../includes/system_settings.php';

// Handle login
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Rate limiting for login attempts
    require_once '../includes/security.php';
    $clientIP = getClientIP();
    $rateLimitKey = "login_attempt_{$clientIP}";
    
    if (!checkRateLimit($rateLimitKey, 5, 300)) { // 5 attempts per 5 minutes
        $error = 'Too many login attempts. Please try again in 5 minutes.';
        error_log("Rate limit exceeded for IP: {$clientIP}");
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        // Simple validation
        if (empty($username) || empty($password)) {
            $error = 'Please enter both username and password';
        } else {
            // Try to authenticate against basic users
            try {
            if (file_exists('../config/env.php')) {
                require_once '../config/env.php';
                require_once '../includes/session_manager.php';
                require_once '../includes/auth.php';

                SessionManager::initialize();
                require_once '../includes/csrf.php';
                
                // Validate CSRF token
                if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
                    $error = 'Security check failed. Please refresh the page and try again.';
                } else {
                    $db = getDB();
                    if (!$db) {
                        throw new Exception('Database connection unavailable');
                    }

                    // Check credentials - MUST include password field
                    $userFields = 'id, username, email, password, first_name, last_name, role, is_active, email_verified, admin_approved, subscription_status';
                    $sharedColumnAvailable = function_exists('ensureUsersSharedAccountColumn')
                        ? ensureUsersSharedAccountColumn($db)
                        : false;
                    if ($sharedColumnAvailable) {
                        $userFields .= ', is_shared_account';
                    }
                    $stmt = $db->prepare("SELECT {$userFields} FROM users WHERE username = ? OR email = ? LIMIT 1");
                    $stmt->execute([$username, $username]);
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($user && !$sharedColumnAvailable) {
                        $user['is_shared_account'] = 0;
                    }

                    if ($user && password_verify($password, $user['password'])) {
                        // Check if user is fully activated
                        if (!$user['email_verified']) {
                            $error = 'Please verify your email address before logging in.';
                        } elseif (!$user['admin_approved']) {
                            $subscriptionStatus = strtolower((string) ($user['subscription_status'] ?? 'none'));
                            $adminApprovalRequired = getSystemSetting('admin_activation_enabled', '1') === '1';
                            if ($subscriptionStatus === 'pending') {
                                $error = 'Your account setup is still waiting for payment or subscription review.';
                            } elseif (!$adminApprovalRequired && (int) ($user['is_active'] ?? 0) === 1) {
                                $error = 'Your account setup is finishing. Please try signing in again in a moment.';
                            } else {
                                $error = 'Your account setup is still pending review.';
                            }
                        } elseif (!$user['is_active']) {
                            $subscriptionStatus = strtolower((string) ($user['subscription_status'] ?? 'none'));
                            $error = $subscriptionStatus === 'pending'
                                ? 'Your subscription is still pending activation.'
                                : 'Account is deactivated. Please contact administrator.';
                        } else {
                            require_once __DIR__ . '/../includes/two_factor.php';
                            if (TwoFactorAuth::isRequiredForUser($db, (int) $user['id'])) {
                                $codeSent = false;
                                $code = TwoFactorAuth::generateAndStoreCode($db, $user['id']);
                                if ($code) {
                                    try {
                                        $codeSent = TwoFactorAuth::sendCode($user['email'], $user['first_name'], $code);
                                    } catch (Exception $e) {
                                        error_log("2FA email send failed during simple login: " . $e->getMessage());
                                    }
                                }

                                $_SESSION['2fa_pending_user_id'] = $user['id'];
                                $_SESSION['2fa_email_sent'] = $codeSent;
                                $_SESSION['2fa_pending_time'] = time();

                                session_write_close();
                                header('Location: verify_2fa.php');
                                exit;
                            }

                            // Use SessionManager for secure login
                            SessionManager::login($user);

                            $target = function_exists('getRoleDashboardPath')
                                ? getRoleDashboardPath($user['role'] ?? '')
                                : null;
                            if ($target === null) {
                                // Redirect based on role
                                $redirects = [
                                    'admin' => '../admin/dashboard.php',
                                    'supervisor' => '../supervisor/dashboard.php',
                                    'mentor' => '../mentor/dashboard.php',
                                    'student' => '../student/dashboard.php'
                                ];
                                $target = $redirects[$user['role']] ?? '../student/dashboard.php';
                            }

                            if (function_exists('isBetaAcknowledgementRequired') && isBetaAcknowledgementRequired()) {
                                if (!hasUserAcknowledgedBetaNotice((int) ($user['id'] ?? 0))) {
                                    $_SESSION['beta_ack_redirect_after'] = $target;
                                    header('Location: beta_acknowledgement.php');
                                    exit;
                                }
                            }

                            header('Location: ' . $target);
                            exit;
                        }
                    } else {
                        $error = 'Invalid username or password';
                        // Log failed login attempt
                        logSecurityEvent('login_failed', [
                            'username' => $username,
                            'ip' => $clientIP
                        ]);
                    }
                }
            } else {
                $error = 'Configuration file not found. Please contact administrator.';
            }
        } catch (Exception $e) {
            error_log('Login error: ' . $e->getMessage());
            $error = 'Login system temporarily unavailable. Please try again later.';
        }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(getAppPageTitle('Login'), ENT_QUOTES); ?></title>
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/site-fonts.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/vendor/fontawesome/css/all.min.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/tailwind-public.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/dark-mode.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/auth-surfaces.css', '../'), ENT_QUOTES); ?>">
    <script src="<?php echo htmlspecialchars(asset_relative_url('assets/js/theme-core.js', '../'), ENT_QUOTES); ?>"></script>
</head>
<body class="min-h-screen transition-colors duration-300 dark:bg-slate-900 dark:text-slate-100">
    <div class="absolute top-4 right-4 z-50">
        <button id="theme-toggle" class="auth-theme-toggle p-3 rounded-full shadow-lg text-gray-800 dark:text-gray-200 hover:scale-105 transition-transform">
            <i class="fas fa-sun hidden dark:block text-amber-500 text-lg"></i>
            <i class="fas fa-moon block dark:hidden text-slate-600 text-lg"></i>
        </button>
    </div>
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div>
                <div class="auth-kicker mx-auto mb-4">
                    <i class="fas fa-shield-heart"></i>
                    <span>Fallback sign in</span>
                </div>
                <div class="mx-auto w-16 h-16 rounded-full flex items-center justify-center text-white" style="background: linear-gradient(135deg, #047857, #0f766e 55%, #2563eb);">
                    <i class="fas fa-graduation-cap text-white text-2xl"></i>
                </div>
                <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900 dark:text-white">
                    Sign in to <?php echo htmlspecialchars(getAppBrandName(), ENT_QUOTES); ?>
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600 dark:text-gray-400">
                    Access your learning dashboard
                </p>
            </div>

            <?php if ($error): ?>
            <div class="auth-panel error">
                <div class="flex">
                    <i class="fas fa-exclamation-circle text-xl mr-3"></i>
                    <div>
                        <p class="font-medium">Login Failed</p>
                        <p class="text-sm mt-1"><?php echo htmlspecialchars($error); ?></p>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($success): ?>
            <div class="auth-panel success">
                <div class="flex">
                    <i class="fas fa-check-circle text-xl mr-3"></i>
                    <div>
                        <p class="font-medium">Success!</p>
                        <p class="text-sm mt-1"><?php echo htmlspecialchars($success); ?></p>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <form class="auth-surface-card mt-8 space-y-6 p-8 rounded-2xl" method="POST">
                <?php
                // Generate CSRF token
                $csrfToken = '';
                if (file_exists('../includes/csrf.php')) {
                    require_once '../includes/csrf.php';
                    if (function_exists('generateCSRFToken')) {
                        if (!isset($_SESSION['csrf_token']) || empty($_SESSION['csrf_token'])) {
                            generateCSRFToken();
                        }
                        $csrfToken = $_SESSION['csrf_token'] ?? '';
                    }
                }
                if (empty($csrfToken)) {
                    // Fallback token generation
                    if (!isset($_SESSION['csrf_token'])) {
                        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                    }
                    $csrfToken = $_SESSION['csrf_token'];
                }
                echo '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($csrfToken) . '">';
                ?>
                <div class="rounded-md shadow-sm -space-y-px">
                    <div>
                        <label for="username" class="sr-only">Username</label>
                        <input id="username" name="username" type="text" required
                               class="auth-focus-input appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 dark:text-white dark:bg-slate-700 rounded-t-md focus:outline-none focus:z-10 sm:text-sm"
                               placeholder="Username">
                    </div>
                    <div>
                        <label for="password" class="sr-only">Password</label>
                        <input id="password" name="password" type="password" required
                               class="auth-focus-input appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 dark:text-white dark:bg-slate-700 rounded-b-md focus:outline-none focus:z-10 sm:text-sm"
                               placeholder="Password">
                    </div>
                </div>

                <div>
                    <button type="submit"
                            class="auth-primary-btn group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md focus:outline-none">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <i class="fas fa-lock text-emerald-200 group-hover:text-white"></i>
                        </span>
                        Sign in
                    </button>
                </div>

                <div class="text-center">
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Don't have an account?
                        <a href="register.php" class="text-emerald-700 dark:text-emerald-300 hover:text-emerald-800 dark:hover:text-emerald-200 font-medium">Create one</a>
                    </p>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">
                        <a href="reset_password.php" class="text-emerald-700 dark:text-emerald-300 hover:text-emerald-800 dark:hover:text-emerald-200 font-medium">Forgot your password?</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
    <script>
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
        });
    </script>
</body>
</html>
