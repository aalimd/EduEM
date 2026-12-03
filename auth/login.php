<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// Enhanced login controller: uses secure session manager, CSRF validation, and env-based configuration.
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/pwa.php';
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

if (!function_exists('resolvePendingRegistrationRecoveryState')) {
    function resolvePendingRegistrationRecoveryState($db, $submittedIdentifier)
    {
        $pendingRegistrationId = (int) ($_SESSION['pending_registration_id'] ?? 0);
        if ($pendingRegistrationId <= 0 || !$db) {
            return null;
        }

        try {
            $stmt = $db->prepare("
                SELECT id, username, email, first_name, verification_expires_at
                FROM pending_registrations
                WHERE id = ?
                LIMIT 1
            ");
            $stmt->execute([$pendingRegistrationId]);
            $pending = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$pending) {
                if (function_exists('clearPendingRegistrationSession')) {
                    clearPendingRegistrationSession();
                }
                return null;
            }

            $identifier = strtolower(trim((string) $submittedIdentifier));
            $email = strtolower(trim((string) ($pending['email'] ?? '')));
            $username = strtolower(trim((string) ($pending['username'] ?? '')));
            if ($identifier === '' || ($identifier !== $email && $identifier !== $username)) {
                return null;
            }

            $expiresAt = (string) ($pending['verification_expires_at'] ?? '');
            $isExpired = $expiresAt !== '' && strtotime($expiresAt) < time();
            if ($isExpired && function_exists('clearPendingRegistrationSession')) {
                clearPendingRegistrationSession();
            }

            return [
                'first_name' => (string) ($pending['first_name'] ?? ''),
                'masked_email' => function_exists('maskEmailAddress') ? maskEmailAddress($pending['email'] ?? '') : '',
                'expires_at' => $expiresAt,
                'is_expired' => $isExpired,
            ];
        } catch (Throwable $e) {
            error_log('Pending registration recovery lookup failed: ' . $e->getMessage());
            return null;
        }
    }
}

// Generate CSRF token once and store it
if (!isset($_SESSION['csrf_token']) || empty($_SESSION['csrf_token'])) {
    generateCSRFToken();
}
$csrfToken = $_SESSION['csrf_token'];
$loginNextTarget = function_exists('getAuthNextTarget') ? getAuthNextTarget(null, false) : null;
$pendingRecovery = null;
$sessionNotice = isset($_SESSION['login_message']) ? (string) $_SESSION['login_message'] : '';
$sessionNoticeType = isset($_SESSION['login_message_type']) ? (string) $_SESSION['login_message_type'] : 'info';
unset($_SESSION['login_message'], $_SESSION['login_message_type']);

// Prevent redirect loops by checking redirect depth
if (isset($_GET['redirect_depth']) && (int) $_GET['redirect_depth'] > 3) {
    $error = 'Too many redirects detected. Please try again.';
    error_log("Login: Too many redirects detected");
}

if (SessionManager::isLoggedIn()) {
    $currentUser = SessionManager::getCurrentUser();

    $target = null;
    $redirectUrl = function_exists('getAuthNextTarget') ? getAuthNextTarget(null, false) : $loginNextTarget;
    if ($redirectUrl && !str_contains($redirectUrl, '/auth/login.php') && !str_contains($redirectUrl, '/auth/verify_2fa.php')) {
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
            header('Location: ' . (function_exists('buildAuthUrlWithNext') ? buildAuthUrlWithNext('beta_acknowledgement.php', $target) : 'beta_acknowledgement.php'));
            exit;
        }
    }

    if (function_exists('forgetAuthNextTarget')) {
        forgetAuthNextTarget();
    }
    header('Location: ' . $target);
    exit;
}

$error = $error ?? '';
$loginNextTarget = function_exists('getAuthNextTarget') ? getAuthNextTarget(null, false) : $loginNextTarget;
$verifyEmailUrl = function_exists('buildAuthUrlWithNext') ? buildAuthUrlWithNext('verify_email.php', $loginNextTarget) : 'verify_email.php';
$registerPageUrl = function_exists('buildAuthUrlWithNext') ? buildAuthUrlWithNext('register.php', $loginNextTarget) : 'register.php';
$refreshLoginUrl = function_exists('buildAuthUrlWithNext') ? buildAuthUrlWithNext('login.php', $loginNextTarget) : 'login.php';
$homePageUrl = '../index.php';

// Check for timeout cookie
if (isset($_COOKIE['session_timeout'])) {
    $error = 'Your session has expired due to inactivity. Please log in again.';
    // Clear the cookie
    if (function_exists('setSecureCookie')) {
        setSecureCookie('session_timeout', '', time() - 3600, '/', false);
    } else {
        setcookie('session_timeout', '', time() - 3600, '/');
    }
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
            $csrfToken = $_SESSION['csrf_token'] ?? $csrfToken;
        } elseif (validateCSRFToken($csrfToken)) {
            $csrfValid = true;
        } else {
            $error = 'Security check failed. Please refresh the page and try again.';
            error_log('Login CSRF validation failed for user: ' . ($_POST['username'] ?? 'unknown') .
                ' - IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
            // Don't count CSRF errors against rate limit - regenerate token instead
            regenerateCSRFToken();
            $csrfToken = $_SESSION['csrf_token'] ?? $csrfToken;
        }

        if ($csrfValid) {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            if (function_exists('rememberAuthNextTarget')) {
                $loginNextTarget = rememberAuthNextTarget($_POST['next'] ?? $loginNextTarget);
            }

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
                    // Match username exactly; email case-insensitive (common user mistake after reset).
                    $stmt = $db->prepare(
                        "SELECT {$userFields} FROM users WHERE username = ? OR email = ? OR LOWER(email) = LOWER(?) LIMIT 1"
                    );
                    $stmt->execute([$username, $username, $username]);
                    $user = $stmt->fetch();
                    if ($user && !$sharedColumnAvailable) {
                        $user['is_shared_account'] = 0;
                    }

                    // Accept bcrypt AND argon2id (hashPassword() prefers Argon2id on PHP 8.x).
                    // Previously only \$2[ayb]\$ was accepted, so after a password reset the
                    // Argon2id hash was swapped for a dummy bcrypt and login always failed.
                    $passwordHash = is_array($user) ? (string) ($user['password'] ?? '') : '';
                    $passwordOk = function_exists('verifyPassword')
                        ? verifyPassword($password, $passwordHash)
                        : ($passwordHash !== '' && password_verify($password, $passwordHash));

                    // Upgrade legacy bcrypt (or weaker params) to current Argon2id after successful login.
                    if ($user && $passwordOk && function_exists('upgradePasswordHashIfNeeded')) {
                        upgradePasswordHashIfNeeded($db, (int) $user['id'], $password, $passwordHash);
                    }

                    if ($user && $passwordOk) {
                        // Check email verification
                        if (!$user['email_verified']) {
                            $postVerificationTarget = function_exists('getAuthNextTarget')
                                ? getAuthNextTarget(
                                    function_exists('getRoleDashboardPath')
                                        ? getRoleDashboardPath($user['role'] ?? 'student')
                                        : '../student/dashboard.php',
                                    false
                                )
                                : $loginNextTarget;

                            if ($postVerificationTarget) {
                                $_SESSION['redirect_after_activation'] = $postVerificationTarget;
                            }

                            // Set verification session
                            $_SESSION['verification_user_id'] = $user['id'];
                            $_SESSION['verification_username'] = $user['username'];

                            // Show message and redirect
                            $_SESSION['login_message'] = 'Please verify your email address before logging in.';
                            $_SESSION['login_message_type'] = 'info';

                            // Ensure session data is saved before redirect
                            session_write_close();
                            header('Location: ' . (function_exists('buildAuthUrlWithNext')
                                ? buildAuthUrlWithNext('verify_email.php', $postVerificationTarget)
                                : 'verify_email.php'));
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
                                $challengeMethod = TwoFactorAuth::getChallengeMethod($db, (int) $user['id']);

                                // Store common pending state
                                $_SESSION['2fa_pending_user_id'] = $user['id'];
                                $_SESSION['2fa_method'] = $challengeMethod;
                                $_SESSION['2fa_pending_time'] = time();

                                // Preserve intended redirect so we can use it after 2FA
                                $pendingRedirect = function_exists('getAuthNextTarget') ? getAuthNextTarget(null, false) : $loginNextTarget;
                                if ($pendingRedirect) {
                                    $_SESSION['2fa_pending_redirect'] = $pendingRedirect;
                                }

                                if ($challengeMethod === 'totp') {
                                    $_SESSION['2fa_email_sent'] = true;
                                    session_write_close();
                                    header('Location: verify_2fa.php');
                                    exit;
                                }

                                // Email OTP challenge (default)
                                $codeSent = false;
                                $code = TwoFactorAuth::generateAndStoreCode($db, $user['id']);
                                if ($code) {
                                    try {
                                        $codeSent = TwoFactorAuth::sendCode($user['email'], $user['first_name'], $code);
                                    } catch (Exception $e) {
                                        error_log("2FA email send failed during login: " . $e->getMessage());
                                    }
                                }
                                $_SESSION['2fa_email_sent'] = $codeSent;

                                session_write_close();
                                header('Location: verify_2fa.php');
                                exit;
                            }
                            // ── End 2FA Check ──

                            SessionManager::login($user);

                            if (!empty($_POST['remember_me'])) {
                                $token = bin2hex(random_bytes(32));
                                $tokenHash = hash('sha256', $token);
                                $expiresAt = date('Y-m-d H:i:s', time() + 86400 * 30);
                                try {
                                    $stmt = $db->prepare("INSERT INTO persistent_tokens (user_id, token_hash, expires_at, created_at) VALUES (?, ?, ?, NOW())");
                                    $stmt->execute([$user['id'], $tokenHash, $expiresAt]);
                                    if (function_exists('setSecureCookie')) {
                                        setSecureCookie('persistent_token', $token, time() + 86400 * 30, '/', true);
                                    } else {
                                        setcookie('persistent_token', $token, time() + 86400 * 30, '/', '', !empty($_SERVER['HTTPS']), true);
                                    }
                                } catch (Throwable $e) {
                                    error_log('Failed to create persistent token: ' . $e->getMessage());
                                }
                            }

                            $redirectUrl = function_exists('getAuthNextTarget') ? getAuthNextTarget(null, false) : $loginNextTarget;

                            $target = null;
                            if ($redirectUrl && !str_contains($redirectUrl, '/auth/login.php') && !str_contains($redirectUrl, '/auth/verify_2fa.php')) {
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
                                    header('Location: ' . (function_exists('buildAuthUrlWithNext')
                                        ? buildAuthUrlWithNext('beta_acknowledgement.php', $target)
                                        : 'beta_acknowledgement.php'));
                                    exit;
                                }
                            }

                            if (function_exists('forgetAuthNextTarget')) {
                                forgetAuthNextTarget();
                            }
                            header('Location: ' . $target);
                            exit;
                        }
                    } else {
                        $pendingRecovery = resolvePendingRegistrationRecoveryState($db, $username);
                        if ($pendingRecovery) {
                            $error = '';
                        } else {
                            $error = 'Invalid username or password';
                            // Log failed login attempt
                            logSecurityEvent('login_failed', [
                                'username' => $username,
                                'ip' => $clientIP
                            ]);
                        }
                    }
                } catch (Throwable $e) {
                    $errorMessage = $e->getMessage();
                    if (class_exists(\EduBasic\Security\Secrets::class)) {
                        $errorMessage = \EduBasic\Security\Secrets::redact($errorMessage);
                        \EduBasic\Security\Secrets::log('Login error: ' . $errorMessage);
                    } else {
                        error_log('Login error: ' . $errorMessage);
                    }

                    // Show detailed error in debug mode, generic message in production
                    // Never surface raw DB/SMTP credentials even when APP_DEBUG is on.
                    if (EnvLoader::isDebug()) {
                        $error = 'Login error: ' . htmlspecialchars($errorMessage, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') .
                            ' (Check logs for details)';
                    } else {
                        $error = 'Login temporarily unavailable. Please try again later.';
                    }

                    // Log environment only — never DB host/user/password from config.
                    if (EnvLoader::isDebug()) {
                        error_log('Login context - Environment: ' . (EnvLoader::isLocal() ? 'local' : (EnvLoader::isHostinger() ? 'hostinger' : 'production')));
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
    <title><?php echo htmlspecialchars(getAppPageTitle('Login'), ENT_QUOTES); ?></title>
    <?php renderPwaHeadTags(function_exists('getAppBrandName') ? getAppBrandName() : 'EduBasic'); ?>
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/site-fonts.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/vendor/fontawesome/css/all.min.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/dark-mode.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/auth-surfaces.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/tailwind-public.css', '../'), ENT_QUOTES); ?>">
    <script src="<?php echo htmlspecialchars(asset_relative_url('assets/js/theme-core.js', '../'), ENT_QUOTES); ?>"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(1100px 520px at 12% -10%, rgba(16, 185, 129, 0.18), transparent 58%),
                radial-gradient(900px 420px at 88% 115%, rgba(59, 130, 246, 0.14), transparent 58%),
                linear-gradient(135deg, #f7faf7 0%, #edf5f0 46%, #eef4fb 100%);
        }

        .login-card {
            backdrop-filter: blur(14px);
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(148, 163, 184, 0.18);
            box-shadow: 0 28px 70px rgba(15, 23, 42, 0.12);
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        [data-theme="dark"] .login-card {
            background: rgba(15, 23, 42, 0.84);
            border: 1px solid rgba(71, 85, 105, 0.38);
            box-shadow: 0 30px 70px rgba(2, 6, 23, 0.45);
        }

        [data-theme="dark"] body {
            background:
                radial-gradient(950px 480px at 12% -10%, rgba(16, 185, 129, 0.16), transparent 58%),
                radial-gradient(850px 420px at 88% 115%, rgba(59, 130, 246, 0.14), transparent 58%),
                linear-gradient(135deg, #07111e 0%, #0f172a 46%, #13233c 100%);
        }

        .brand-icon {
            background: linear-gradient(135deg, #047857, #0f766e 55%, #2563eb);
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
            border: 3px solid rgba(16, 185, 129, 0.26);
            animation: pulse-ring 2s infinite;
        }

        .auth-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.45rem 0.8rem;
            border-radius: 999px;
            background: rgba(15, 118, 110, 0.08);
            color: #0f766e;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        [data-theme="dark"] .auth-kicker {
            background: rgba(16, 185, 129, 0.12);
            color: #6ee7b7;
        }

        .auth-notice {
            border-radius: 1rem;
            padding: 1rem 1rem 1rem 1.1rem;
            margin-bottom: 1rem;
            border: 1px solid transparent;
        }

        .auth-notice.info {
            background: rgba(59, 130, 246, 0.08);
            color: #1d4ed8;
            border-color: rgba(59, 130, 246, 0.14);
        }

        .auth-notice.success {
            background: rgba(16, 185, 129, 0.1);
            color: #047857;
            border-color: rgba(16, 185, 129, 0.18);
        }

        .auth-notice.error {
            background: rgba(239, 68, 68, 0.08);
            color: #b91c1c;
            border-color: rgba(239, 68, 68, 0.14);
        }

        .auth-notice.warning {
            background: rgba(245, 158, 11, 0.09);
            color: #b45309;
            border-color: rgba(245, 158, 11, 0.16);
        }

        [data-theme="dark"] .auth-notice.info {
            background: rgba(59, 130, 246, 0.12);
            color: #bfdbfe;
            border-color: rgba(59, 130, 246, 0.22);
        }

        [data-theme="dark"] .auth-notice.success {
            background: rgba(16, 185, 129, 0.14);
            color: #a7f3d0;
            border-color: rgba(16, 185, 129, 0.24);
        }

        [data-theme="dark"] .auth-notice.error {
            background: rgba(239, 68, 68, 0.14);
            color: #fecaca;
            border-color: rgba(239, 68, 68, 0.24);
        }

        [data-theme="dark"] .auth-notice.warning {
            background: rgba(245, 158, 11, 0.14);
            color: #fde68a;
            border-color: rgba(245, 158, 11, 0.24);
        }

        .field-input:focus {
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.12);
            border-color: rgba(5, 150, 105, 0.6);
        }
    </style>
</head>

<body
    class="min-h-screen flex items-center justify-center p-4 transition-colors duration-300 dark:bg-slate-900 dark:text-slate-100">
    <!-- Theme Toggle -->
    <div class="absolute top-4 right-4 z-50">
        <button id="theme-toggle"
            class="auth-theme-toggle p-3 rounded-full shadow-lg text-gray-800 dark:text-gray-200 hover:scale-105 transition-transform">
            <i class="fas fa-sun hidden dark:block text-amber-500 text-lg"></i>
            <i class="fas fa-moon block dark:hidden text-slate-600 text-lg"></i>
        </button>
    </div>
    <div class="w-full max-w-md flex flex-col gap-4">
    <div data-announcement-slot="auth_banner" data-announcement-limit="2"></div>
    <div class="login-card rounded-2xl shadow-xl w-full max-w-md p-8">
        <div class="text-center mb-8">
            <div class="auth-kicker mx-auto mb-4">
                <i class="fas fa-shield-heart"></i>
                <span>Secure Student Access</span>
            </div>
            <div
                class="relative mx-auto brand-icon text-white w-16 h-16 rounded-full flex items-center justify-center mb-4 pulse-ring">
                <i class="fas fa-graduation-cap text-2xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Welcome Back</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">Sign in to continue your courses, progress, and certificates.</p>
        </div>

        <?php if ($error): ?>
            <?php
            $isSecurityRecoveryError = str_contains($error, 'Security check failed')
                || str_contains($error, 'Security token missing');
            ?>
            <div class="auth-notice error" <?php echo $isSecurityRecoveryError ? 'data-csrf-recovery="true"' : ''; ?>>
                <div class="flex items-center mb-2">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <span><?php echo htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                </div>
                <?php if ($isSecurityRecoveryError): ?>
                    <p class="text-sm opacity-90">
                        We already refreshed the security token for this sign-in page. Enter your password again and try once more,
                        or reload the page for a clean restart.
                    </p>
                    <div class="mt-3 flex flex-wrap gap-3">
                        <a href="<?php echo htmlspecialchars($refreshLoginUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" data-csrf-refresh-btn
                            class="inline-flex items-center rounded-xl border border-red-200 bg-white/80 px-4 py-2 text-sm font-semibold text-red-700 shadow-sm transition hover:border-red-300 hover:bg-white dark:border-red-900/40 dark:bg-slate-800/70 dark:text-red-200">
                            <i class="fas fa-refresh mr-2"></i>
                            Reload page
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($sessionNotice !== ''): ?>
            <div class="auth-notice <?php echo htmlspecialchars(in_array($sessionNoticeType, ['info', 'success', 'warning', 'error'], true) ? $sessionNoticeType : 'info'); ?>">
                <div class="flex items-center mb-2">
                    <i class="fas fa-info-circle mr-2"></i>
                    <span><?php echo htmlspecialchars($sessionNotice, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($pendingRecovery): ?>
            <div class="auth-notice <?php echo $pendingRecovery['is_expired'] ? 'warning' : 'info'; ?>">
                <div class="flex items-start gap-3">
                    <i class="fas <?php echo $pendingRecovery['is_expired'] ? 'fa-hourglass-end' : 'fa-envelope-circle-check'; ?> mt-1"></i>
                    <div class="flex-1">
                        <?php if ($pendingRecovery['is_expired']): ?>
                            <div class="font-semibold">Your email verification session expired.</div>
                            <p class="mt-1 text-sm opacity-90">
                                This registration is still tied to <?php echo htmlspecialchars($pendingRecovery['masked_email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>, but the code has expired.
                                Start over to request a fresh verification code safely.
                            </p>
                            <div class="mt-4">
                                <a href="<?php echo htmlspecialchars($registerPageUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                                    class="inline-flex items-center rounded-xl bg-amber-500 px-4 py-2 font-semibold text-white shadow-sm transition hover:bg-amber-600">
                                    <i class="fas fa-rotate-left mr-2"></i>
                                    Start Over
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="font-semibold">Finish verifying your email to unlock your account.</div>
                            <p class="mt-1 text-sm opacity-90">
                                This browser already has a pending registration for <?php echo htmlspecialchars($pendingRecovery['masked_email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>.
                                We kept the message specific only for this session so we don’t expose account details publicly.
                            </p>
                            <div class="mt-4 flex flex-wrap gap-3">
                                <a href="<?php echo htmlspecialchars($verifyEmailUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                                    class="inline-flex items-center rounded-xl bg-emerald-600 px-4 py-2 font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                                    <i class="fas fa-arrow-right mr-2"></i>
                                    Continue Verification
                                </a>
                                <form method="POST" action="verify_email.php" class="inline-flex">
                                    <input type="hidden" name="action" value="resend_verification_code">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
                                    <input type="hidden" name="next" value="<?php echo htmlspecialchars($loginNextTarget ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
                                    <button type="submit"
                                        class="inline-flex items-center rounded-xl border border-emerald-200 bg-white/75 px-4 py-2 font-semibold text-emerald-700 shadow-sm transition hover:border-emerald-300 hover:bg-white dark:border-slate-600 dark:bg-slate-800/80 dark:text-emerald-200">
                                        <i class="fas fa-paper-plane mr-2"></i>
                                        Resend Code
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" autocomplete="off" id="loginForm">
            <input type="hidden" name="csrf_token" id="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
            <input type="hidden" name="next" value="<?php echo htmlspecialchars($loginNextTarget ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
            <div class="mb-5">
                <label for="username" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Username
                    or Email</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-user text-gray-400"></i>
                    </div>
                    <input type="text" id="username" name="username"
                        class="field-input w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-slate-600 rounded-lg outline-none transition bg-white dark:bg-slate-700 dark:text-white dark:placeholder-gray-400"
                        placeholder="Enter your username or email"
                        value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : ''; ?>"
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
                        class="field-input w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-slate-600 rounded-lg outline-none transition bg-white dark:bg-slate-700 dark:text-white dark:placeholder-gray-400"
                        placeholder="Enter your password" required>
                </div>

            </div>

            <div class="mb-4 flex items-center">
                <input type="checkbox" id="remember_me" name="remember_me" value="1"
                    class="h-4 w-4 text-emerald-600 focus:ring-emerald-500 border-gray-300 dark:border-slate-600 rounded bg-white dark:bg-slate-700">
                <label for="remember_me" class="ml-2 block text-sm text-gray-700 dark:text-gray-300 cursor-pointer select-none">
                    Remember me
                </label>
            </div>

            <button type="submit"
                class="auth-primary-btn w-full font-semibold py-3.5 px-4 rounded-xl transition duration-300 flex items-center justify-center shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                <i class="fas fa-sign-in-alt mr-2"></i>
                Sign In
            </button>
        </form>

        <div class="mt-6 text-center space-y-3">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                <a href="reset_password.php"
                    class="text-emerald-700 dark:text-emerald-300 hover:text-emerald-800 dark:hover:text-emerald-200 font-medium">Forgot
                    your
                    password?</a>
            </p>
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Don't have an account?
                <a href="<?php echo htmlspecialchars($registerPageUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                    class="text-emerald-700 dark:text-emerald-300 hover:text-emerald-800 dark:hover:text-emerald-200 font-medium">Create
                    one</a>
            </p>
            <div class="pt-2">
                <a href="<?php echo htmlspecialchars($homePageUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                    class="auth-secondary-btn inline-flex items-center px-6 py-3 font-semibold rounded-xl transition duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                    <i class="fas fa-home mr-2"></i>
                    Back to Home
                </a>
            </div>
        </div>
    </div>

    <script nonce="<?php echo function_exists('cspNonceAttr') ? cspNonceAttr() : ''; ?>">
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

    <script nonce="<?php echo function_exists('cspNonceAttr') ? cspNonceAttr() : ''; ?>">
        // Auto-refresh CSRF token every 45 minutes (before 1-hour expiry)
        let csrfRefreshInterval = null;

        function refreshCSRFToken(showMessage = true, trigger = null) {
            const fallbackUrl = <?php echo json_encode($refreshLoginUrl, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
            const recoveryNotice = document.querySelector('[data-csrf-recovery]');
            const csrfInput = document.getElementById('csrf_token');

            if (trigger) {
                trigger.setAttribute('aria-busy', 'true');
                trigger.classList.add('opacity-70', 'pointer-events-none');
            }

            // Generate new token via AJAX or refresh page
            fetch(fallbackUrl || window.location.href, {
                method: 'GET',
                credentials: 'same-origin',
                cache: 'no-store',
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

                    if (newToken && csrfInput) {
                        csrfInput.value = newToken;

                        if (showMessage) {
                            if (recoveryNotice) {
                                recoveryNotice.classList.remove('error');
                                recoveryNotice.classList.add('success');
                                recoveryNotice.innerHTML = `
                                    <div class="flex items-start gap-3">
                                        <i class="fas fa-check-circle mt-1"></i>
                                        <div>
                                            <div class="font-semibold">Security token refreshed.</div>
                                            <p class="mt-1 text-sm opacity-90">Your sign-in page is ready again. Enter your password and continue, or reload once more if you want a clean start.</p>
                                        </div>
                                    </div>
                                `;
                            }
                        }
                    } else {
                        window.location.href = fallbackUrl || window.location.href;
                    }
                })
                .catch(error => {
                    console.error('Failed to refresh CSRF token:', error);
                    window.location.href = fallbackUrl || window.location.href;
                })
                .finally(() => {
                    if (trigger) {
                        trigger.removeAttribute('aria-busy');
                        trigger.classList.remove('opacity-70', 'pointer-events-none');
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

        document.querySelectorAll('[data-csrf-refresh-btn]').forEach((button) => {
            button.addEventListener('click', function (event) {
                event.preventDefault();
                refreshCSRFToken(true, button);
            });
        });
    </script>
    <script nonce="<?php echo function_exists('cspNonceAttr') ? cspNonceAttr() : ''; ?>">
        window.EduAnnouncementsConfig = {
            endpoint: '../public_announcements.php'
        };
    </script>
    <script src="<?php echo htmlspecialchars(asset_relative_url('assets/js/public-announcements.js', '../'), ENT_QUOTES); ?>"></script>
    <?php renderPwaInstallUI(); ?>
</body>

</html>
