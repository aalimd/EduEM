<?php
// Simple login page - no complex dependencies
// Note: Session will be initialized by SessionManager::initialize() later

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
    <title>Login - Edu EM Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div>
                <div class="mx-auto w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-graduation-cap text-white text-2xl"></i>
                </div>
                <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                    Sign in to Edu EM Platform
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Access your learning dashboard
                </p>
            </div>

            <?php if ($error): ?>
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex">
                    <i class="fas fa-exclamation-circle text-red-600 text-xl mr-3"></i>
                    <div>
                        <p class="text-red-800 font-medium">Login Failed</p>
                        <p class="text-red-700 text-sm mt-1"><?php echo htmlspecialchars($error); ?></p>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($success): ?>
            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex">
                    <i class="fas fa-check-circle text-green-600 text-xl mr-3"></i>
                    <div>
                        <p class="text-green-800 font-medium">Success!</p>
                        <p class="text-green-700 text-sm mt-1"><?php echo htmlspecialchars($success); ?></p>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <form class="mt-8 space-y-6" method="POST">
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
                               class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                               placeholder="Username">
                    </div>
                    <div>
                        <label for="password" class="sr-only">Password</label>
                        <input id="password" name="password" type="password" required
                               class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-b-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                               placeholder="Password">
                    </div>
                </div>

                <div>
                    <button type="submit"
                            class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <i class="fas fa-lock text-blue-500 group-hover:text-blue-400"></i>
                        </span>
                        Sign in
                    </button>
                </div>

                <div class="text-center">
                    <p class="text-sm text-gray-600">
                        Don't have an account?
                        <a href="register.php" class="text-blue-600 hover:text-blue-800 font-medium">Create one</a>
                    </p>
                    <p class="text-sm text-gray-600 mt-2">
                        <a href="reset_password.php" class="text-blue-600 hover:text-blue-800 font-medium">Forgot your password?</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
