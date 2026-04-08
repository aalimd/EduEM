<?php
// Enhanced login controller: uses secure session manager, CSRF validation, and env-based configuration.
require_once __DIR__ . '/../bootstrap.php';
// Database connection is already handled in bootstrap via getDB() normally, but login has legacy direct includes.
// We'll keep DB include if it's not in bootstrap yet, but bootstrap DOES include it (or at least env).
// Bootstrap includes: env, error_handler, hostinger_compatibility, session_manager, auth, csrf.
// It also has the redirect logic we need.

// Check maintenance mode is done in bootstrap too, but we might need specific logic here?
// Bootstrap checks maintenance mode but allows admin pages. Login page SHOULD be allowed.
// Let's rely on bootstrap for the core stuff.
require_once __DIR__ . '/../config/db.php'; // Explicitly keep for now to avoid breaking if bootstrap doesn't load it globally consistently yet.

$maintenanceMode = function_exists('getSystemSetting') && getSystemSetting('maintenance_mode', '0') === '1';
// Check maintenance mode (allow login page and admin access)
if ($maintenanceMode) {
    // Allow admins to login during maintenance
    if (SessionManager::isLoggedIn()) {
        $user = SessionManager::getCurrentUser();
        if ($user && isset($user['role']) && $user['role'] === 'admin') {
            // Admin can proceed to login
        } else {
            // Non-admin users should see maintenance page
            header('Location: maintenance.php');
            exit;
        }
    }
    // Allow access to login page itself (so admins can login)
}

/**
 * Allow only safe same-origin application redirects.
 */
function sanitizeInternalRedirectTarget($redirectUrl)
{
    if (!is_string($redirectUrl)) {
        return null;
    }

    $redirectUrl = trim($redirectUrl);
    if ($redirectUrl === '' || strlen($redirectUrl) > 2048) {
        return null;
    }

    if (preg_match('/[\x00-\x1F\x7F]/', $redirectUrl)) {
        return null;
    }

    // Support absolute URLs only when they point to the current host.
    if (filter_var($redirectUrl, FILTER_VALIDATE_URL)) {
        $parts = parse_url($redirectUrl);
        if (!$parts) {
            return null;
        }

        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        if ($scheme !== 'http' && $scheme !== 'https') {
            return null;
        }

        $requestHost = parse_url('//' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST);
        $targetHost = strtolower((string) ($parts['host'] ?? ''));
        if ($targetHost === '' || strtolower((string) $requestHost) !== $targetHost) {
            return null;
        }

        $path = (string) ($parts['path'] ?? '/');
        $query = isset($parts['query']) ? ('?' . $parts['query']) : '';
        $fragment = isset($parts['fragment']) ? ('#' . $parts['fragment']) : '';
        $redirectUrl = $path . $query . $fragment;
    }

    // Block protocol-relative and scheme-prefixed payloads.
    if (strpos($redirectUrl, '\\') !== false || strpos($redirectUrl, '//') === 0 || preg_match('/^[a-z][a-z0-9+.-]*:/i', $redirectUrl)) {
        return null;
    }

    // Require absolute path within this app.
    if ($redirectUrl[0] !== '/') {
        return null;
    }

    return $redirectUrl;
}

// Generate CSRF token once and store it
if (!isset($_SESSION['csrf_token']) || empty($_SESSION['csrf_token'])) {
    generateCSRFToken();
}
$csrfToken = $_SESSION['csrf_token'];

// Prevent redirect loops by checking redirect depth
if (isset($_GET['redirect_depth']) && (int) $_GET['redirect_depth'] > 3) {
    $error = 'Too many redirects detected. Please try again.';
    error_log("Login: Too many redirects detected");
}

if (SessionManager::isLoggedIn()) {
    $currentUser = SessionManager::getCurrentUser();

    // Check if there's a redirect parameter and use it
    $redirectUrl = null;
    if (isset($_GET['redirect']) && !empty($_GET['redirect'])) {
        $redirectUrl = sanitizeInternalRedirectTarget($_GET['redirect']);
    }

    $target = null;
    if ($redirectUrl && strpos($redirectUrl, '/auth/login.php') === false && strpos($redirectUrl, '/auth/verify_2fa.php') === false) {
        $target = $redirectUrl;
    }

    $role = $_SESSION['role'] ?? '';
    if ($target === null && function_exists('getRoleDashboardPath')) {
        $target = getRoleDashboardPath($role);
    }
    if ($target === null) {
        $redirects = [
            'admin' => '../admin/dashboard.php',
            'instructor' => '../instructor/dashboard.php',
            'supervisor' => '../supervisor/dashboard.php',
            'mentor' => '../mentor/dashboard.php',
            'student' => '../student/dashboard.php'
        ];
        $target = $redirects[$role] ?? '../student/dashboard.php';
    }

    if ($currentUser && function_exists('isBetaAcknowledgementRequired') && isBetaAcknowledgementRequired()) {
        if (!hasUserAcknowledgedBetaNotice((int) ($currentUser['id'] ?? 0))) {
            $_SESSION['beta_ack_redirect_after'] = $target;
            header('Location: beta_acknowledgement.php');
            exit;
        }
    }

    header('Location: ' . $target);
    exit;
}

$error = $error ?? '';

// Check for timeout cookie
if (isset($_COOKIE['session_timeout'])) {
    $error = 'Your session has expired due to inactivity. Please log in again.';
    // Clear the cookie
    setcookie('session_timeout', '', time() - 3600, '/');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Rate limiting for login attempts
    require_once __DIR__ . '/../includes/security.php';
    $clientIP = getClientIP();
    $rateLimitKey = "login_attempt_{$clientIP}";

    // Check rate limit first (10 attempts per 5 minutes)
    if (!checkRateLimit($rateLimitKey, 10, 300)) {
        $error = 'Too many login attempts. Please try again in 5 minutes.';
        error_log("Rate limit exceeded for IP: {$clientIP}");
    } else {
        // Enhanced CSRF validation with fallback
        $csrfValid = false;
        $csrfToken = $_POST['csrf_token'] ?? '';

        if (empty($csrfToken)) {
            $error = 'Security token missing. Please refresh the page and try again.';
            // Don't count CSRF errors against rate limit - regenerate token instead
            regenerateCSRFToken();
        } elseif (validateCSRFToken($csrfToken)) {
            $csrfValid = true;
        } else {
            $error = 'Security check failed. Please refresh the page and try again.';
            error_log('Login CSRF validation failed for user: ' . ($_POST['username'] ?? 'unknown') .
                ' - IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
            // Don't count CSRF errors against rate limit - regenerate token instead
            regenerateCSRFToken();
        }

        if ($csrfValid) {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($username === '' || $password === '') {
                $error = 'Please fill in all fields';
            } else {
                try {
                    $db = getDB();
                    if (!$db) {
                        throw new Exception('Database connection unavailable');
                    }

                    $userFields = 'id, username, email, password, first_name, last_name, role, is_active, email_verified, admin_approved, subscription_status';
                    $sharedColumnAvailable = function_exists('ensureUsersSharedAccountColumn')
                        ? ensureUsersSharedAccountColumn($db)
                        : false;
                    if ($sharedColumnAvailable) {
                        $userFields .= ', is_shared_account';
                    }
                    $stmt = $db->prepare("SELECT {$userFields} FROM users WHERE username = ? OR email = ? LIMIT 1");
                    $stmt->execute([$username, $username]);
                    $user = $stmt->fetch();
                    if ($user && !$sharedColumnAvailable) {
                        $user['is_shared_account'] = 0;
                    }

                    if ($user && password_verify($password, $user['password'])) {
                        // Check email verification
                        if (!$user['email_verified']) {
                            // Store current URL for redirect after verification
                            $_SESSION['redirect_after_activation'] = $_SERVER['REQUEST_URI'] ?? '../student/dashboard.php';

                            // Set verification session
                            $_SESSION['verification_user_id'] = $user['id'];
                            $_SESSION['verification_username'] = $user['username'];

                            // Show message and redirect
                            $_SESSION['login_message'] = 'Please verify your email address before logging in.';

                            // Ensure session data is saved before redirect
                            session_write_close();
                            header('Location: verify_email.php');
                            exit;
                        }

                        // Check admin approval
                        if (!$user['admin_approved']) {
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
                            // Successful login - reset rate limit for this IP
                            resetRateLimit($rateLimitKey);

                            // ── Two-Factor Authentication Check ──
                            require_once __DIR__ . '/../includes/two_factor.php';
                            if (TwoFactorAuth::isRequiredForUser($db, (int) $user['id'])) {
                                // Generate and send 2FA code (non-blocking: failures are caught)
                                $codeSent = false;
                                $code = TwoFactorAuth::generateAndStoreCode($db, $user['id']);
                                if ($code) {
                                    try {
                                        $codeSent = TwoFactorAuth::sendCode($user['email'], $user['first_name'], $code);
                                    } catch (Exception $e) {
                                        error_log("2FA email send failed during login: " . $e->getMessage());
                                    }
                                }

                                // Store pending state — do NOT call SessionManager::login() yet
                                $_SESSION['2fa_pending_user_id'] = $user['id'];
                                $_SESSION['2fa_email_sent'] = $codeSent;
                                $_SESSION['2fa_pending_time'] = time();

                                // Preserve intended redirect so we can use it after 2FA
                                $pendingRedirect = null;
                                if (isset($_GET['redirect']) && !empty($_GET['redirect'])) {
                                    $pendingRedirect = sanitizeInternalRedirectTarget($_GET['redirect']);
                                }
                                if ($pendingRedirect) {
                                    $_SESSION['2fa_pending_redirect'] = $pendingRedirect;
                                }

                                session_write_close();
                                header('Location: verify_2fa.php');
                                exit;
                            }
                            // ── End 2FA Check ──

                            SessionManager::login($user);

                            // Check if there's a redirect parameter and use it
                            $redirectUrl = null;
                            if (isset($_GET['redirect']) && !empty($_GET['redirect'])) {
                                $redirectUrl = sanitizeInternalRedirectTarget($_GET['redirect']);
                            }

                            $target = null;
                            if ($redirectUrl && strpos($redirectUrl, '/auth/login.php') === false && strpos($redirectUrl, '/auth/verify_2fa.php') === false) {
                                $target = $redirectUrl;
                            }
                            if ($target === null && function_exists('getRoleDashboardPath')) {
                                $target = getRoleDashboardPath($user['role'] ?? '');
                            }
                            if ($target === null) {
                                $redirects = [
                                    'admin' => '../admin/dashboard.php',
                                    'instructor' => '../instructor/dashboard.php',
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
                } catch (Throwable $e) {
                    $errorMessage = $e->getMessage();
                    error_log('Login error: ' . $errorMessage);
                    error_log('Login error trace: ' . $e->getTraceAsString());

                    // Show detailed error in debug mode, generic message in production
                    if (EnvLoader::isDebug()) {
                        $error = 'Login error: ' . htmlspecialchars($errorMessage) .
                            ' (Check logs for details)';
                    } else {
                        $error = 'Login temporarily unavailable. Please try again later.';
                    }

                    // Log additional context
                    if (EnvLoader::isDebug()) {
                        error_log('Login context - DB_HOST: ' . (defined('DB_HOST') ? DB_HOST : 'not set') .
                            ', Environment: ' . (EnvLoader::isLocal() ? 'local' : (EnvLoader::isHostinger() ? 'hostinger' : 'production')));
                    }
                }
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: ['class', '[data-theme="dark"]'],
            theme: {
                extend: {
                    colors: {
                        dark: {
                            bg: '#0f172a',    // slate-900
                            surface: '#1e293b', // slate-800
                            border: '#334155',  // slate-700
                        }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="../assets/css/dark-mode.css">
    <script src="../assets/js/theme-core.js"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f0f4f8 0%, #e2e8f0 100%);
        }

        .login-card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.85);
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        [data-theme="dark"] .login-card {
            background: rgba(30, 41, 59, 0.85);
            /* slate-800 opacity 0.85 */
            border: 1px solid rgba(51, 65, 85, 0.5);
            /* slate-700 */
        }

        [data-theme="dark"] body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }

        .brand-icon {
            background: linear-gradient(135deg, #1e40af, #3b82f6);
        }

        @keyframes pulse-ring {
            0% {
                transform: scale(0.9);
                opacity: 1;
            }

            100% {
                transform: scale(1.3);
                opacity: 0;
            }
        }

        .pulse-ring::before {
            content: '';
            position: absolute;
            inset: -6px;
            border-radius: 50%;
            border: 3px solid rgba(59, 130, 246, 0.4);
            animation: pulse-ring 2s infinite;
        }
    </style>
</head>

<body
    class="min-h-screen flex items-center justify-center p-4 transition-colors duration-300 dark:bg-slate-900 dark:text-slate-100">
    <!-- Theme Toggle -->
    <div class="absolute top-4 right-4 z-50">
        <button id="theme-toggle"
            class="p-3 rounded-full bg-white/80 dark:bg-slate-800/80 shadow-lg text-gray-800 dark:text-gray-200 hover:scale-105 transition-transform backdrop-blur-sm border border-gray-200 dark:border-slate-700">
            <i class="fas fa-sun hidden dark:block text-amber-500 text-lg"></i>
            <i class="fas fa-moon block dark:hidden text-slate-600 text-lg"></i>
        </button>
    </div>
    <div class="w-full max-w-md flex flex-col gap-4">
    <div data-announcement-slot="auth_banner" data-announcement-limit="2"></div>
    <div class="login-card rounded-2xl shadow-xl w-full max-w-md p-8">
        <div class="text-center mb-8">
            <div
                class="relative mx-auto brand-icon text-white w-16 h-16 rounded-full flex items-center justify-center mb-4 pulse-ring">
                <i class="fas fa-graduation-cap text-2xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Edu EM Platform</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">Sign in to your account</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-50 text-red-700 p-3 rounded-lg mb-6">
                <div class="flex items-center mb-2">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
                <?php if (strpos($error, 'Security check failed') !== false): ?>
                    <button type="button" onclick="refreshCSRFToken()"
                        class="text-sm bg-red-100 hover:bg-red-200 text-red-800 px-3 py-1 rounded transition">
                        <i class="fas fa-refresh mr-1"></i>Refresh and Retry
                    </button>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['login_message'])): ?>
            <div class="bg-blue-50 text-blue-700 p-3 rounded-lg mb-6">
                <div class="flex items-center mb-2">
                    <i class="fas fa-info-circle mr-2"></i>
                    <span><?php echo htmlspecialchars($_SESSION['login_message']); ?></span>
                </div>
            </div>
            <?php unset($_SESSION['login_message']); ?>
        <?php endif; ?>

        <form method="POST" autocomplete="off" id="loginForm">
            <input type="hidden" name="csrf_token" id="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
            <div class="mb-5">
                <label for="username" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Username
                    or Email</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-user text-gray-400"></i>
                    </div>
                    <input type="text" id="username" name="username"
                        class="w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white dark:bg-slate-700 dark:text-white dark:placeholder-gray-400"
                        placeholder="Enter your username or email"
                        value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                        required>
                </div>
            </div>

            <div class="mb-6">
                <label for="password"
                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-lock text-gray-400"></i>
                    </div>
                    <input type="password" id="password" name="password"
                        class="w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white dark:bg-slate-700 dark:text-white dark:placeholder-gray-400"
                        placeholder="Enter your password" required>
                </div>

            </div>

            <button type="submit"
                class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3.5 px-4 rounded-xl transition duration-300 flex items-center justify-center shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                <i class="fas fa-sign-in-alt mr-2"></i>
                Sign In
            </button>
        </form>

        <div class="mt-6 text-center space-y-3">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                <a href="reset_password.php"
                    class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-medium">Forgot
                    your
                    password?</a>
            </p>
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Don't have an account?
                <a href="register.php"
                    class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-medium">Create
                    one</a>
            </p>
            <div class="pt-2">
                <a href="../index.php"
                    class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-gray-700 to-gray-800 hover:from-gray-800 hover:to-gray-900 text-white font-semibold rounded-xl transition duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                    <i class="fas fa-home mr-2"></i>
                    Back to Home
                </a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Theme Toggle Logic
            const themeBtn = document.getElementById('theme-toggle');
            themeBtn?.addEventListener('click', () => {
                if (window.EduTheme && typeof window.EduTheme.toggle === 'function') {
                    window.EduTheme.toggle(true);
                }
            });

            // Initialize theme
            if (window.EduTheme && typeof window.EduTheme.init === 'function') {
                window.EduTheme.init();
            } else if (window.EduTheme && typeof window.EduTheme.ensureBodySync === 'function') {
                window.EduTheme.ensureBodySync();
            }
        });
    </script>

    <script>
        // Auto-refresh CSRF token every 45 minutes (before 1-hour expiry)
        let csrfRefreshInterval = null;

        function refreshCSRFToken(showMessage = true) {
            // Generate new token via AJAX or refresh page
            fetch(window.location.href, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => response.text())
                .then(html => {
                    // Extract new CSRF token from the HTML
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newToken = doc.querySelector('#csrf_token')?.value;

                    if (newToken) {
                        document.getElementById('csrf_token').value = newToken;
                        console.log('CSRF token refreshed successfully');

                        if (showMessage) {
                            // Show success message
                            const errorDiv = document.querySelector('.bg-red-50');
                            if (errorDiv) {
                                errorDiv.innerHTML = `
                                <div class="flex items-center mb-2">
                                    <i class="fas fa-check-circle mr-2 text-green-600"></i>
                                    <span class="text-green-700">Security token refreshed. Please try logging in again.</span>
                                </div>
                            `;
                                errorDiv.className = 'bg-green-50 text-green-700 p-3 rounded-lg mb-6';
                            }
                        }
                    }
                })
                .catch(error => {
                    console.error('Failed to refresh CSRF token:', error);
                    if (showMessage) {
                        // Fallback: reload the page
                        window.location.reload();
                    }
                });
        }

        // Start auto-refresh timer (45 minutes = 2700000 ms)
        function startCSRFAutoRefresh() {
            // Clear any existing interval
            if (csrfRefreshInterval) {
                clearInterval(csrfRefreshInterval);
            }
            // Refresh every 45 minutes (silent refresh, no message)
            csrfRefreshInterval = setInterval(() => refreshCSRFToken(false), 45 * 60 * 1000);
        }

        // Start auto-refresh when page loads
        startCSRFAutoRefresh();

        // Also refresh when user focuses on the page after being away
        document.addEventListener('visibilitychange', function () {
            if (!document.hidden) {
                // Page became visible, refresh token silently
                refreshCSRFToken(false);
                startCSRFAutoRefresh();
            }
        });
    </script>
    <script>
        window.EduAnnouncementsConfig = {
            endpoint: '../public_announcements.php'
        };
    </script>
    <script src="../assets/js/public-announcements.js"></script>
</body>

</html>
