<?php
/**
 * Two-Factor Authentication Verification Page
 * Users are redirected here after successful password entry if 2FA is enabled.
 */

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/two_factor.php';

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

    if (strpos($redirectUrl, '\\') !== false || strpos($redirectUrl, '//') === 0 || preg_match('/^[a-z][a-z0-9+.-]*:/i', $redirectUrl)) {
        return null;
    }

    if ($redirectUrl[0] !== '/') {
        return null;
    }

    return $redirectUrl;
}

// ── Guard: Only accessible if a 2FA challenge is pending ──
if (!isset($_SESSION['2fa_pending_user_id'])) {
    header('Location: login.php');
    exit;
}

$pendingUserId = (int) $_SESSION['2fa_pending_user_id'];
$emailWasSent = $_SESSION['2fa_email_sent'] ?? true; // default true for backward compat

// Safety: auto-expire the pending state after 10 minutes
if (isset($_SESSION['2fa_pending_time']) && (time() - $_SESSION['2fa_pending_time']) > 600) {
    unset($_SESSION['2fa_pending_user_id'], $_SESSION['2fa_pending_redirect'], $_SESSION['2fa_pending_time'], $_SESSION['2fa_email_sent']);
    $_SESSION['login_message'] = 'Your verification session has expired. Please log in again.';
    header('Location: login.php');
    exit;
}

$db = getDB();
if (!$db) {
    die('Database connection unavailable.');
}

// Generate CSRF token
if (!isset($_SESSION['csrf_token']) || empty($_SESSION['csrf_token'])) {
    generateCSRFToken();
}
$csrfToken = $_SESSION['csrf_token'];

$error = '';
$success = '';

// Ignore legacy resend links so refreshes cannot trigger a state change.
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && isset($_GET['resend'])) {
    header('Location: verify_2fa.php');
    exit;
}

// ── Handle Resend ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (($_POST['action'] ?? '') === 'resend_code')) {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Security check failed. Please refresh and try again.';
    } else {
    // Rate-limit resends
    require_once __DIR__ . '/../includes/security.php';
    $resendKey = "2fa_resend_{$pendingUserId}";
    if (!checkRateLimit($resendKey, 3, 300)) { // 3 resends per 5 minutes
        $error = 'Too many resend requests. Please wait a few minutes.';
    } else {
        // Re-fetch user details (email, first_name)
        $stmt = $db->prepare("SELECT email, first_name FROM users WHERE id = ?");
        $stmt->execute([$pendingUserId]);
        $userData = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($userData) {
            $code = TwoFactorAuth::generateAndStoreCode($db, $pendingUserId);
            if ($code && TwoFactorAuth::sendCode($userData['email'], $userData['first_name'], $code)) {
                $success = 'A new verification code has been sent to your email.';
            } else {
                $error = 'Failed to send verification code. Please try again.';
            }
        } else {
            $error = 'User not found.';
        }
    }
    // Redirect after resend to prevent accidental duplicate submissions on refresh
    if (empty($error)) {
        $_SESSION['2fa_resend_success'] = $success;
        header('Location: verify_2fa.php');
        exit;
    }
    }
}

// Pick up success message after resend redirect
if (isset($_SESSION['2fa_resend_success'])) {
    $success = $_SESSION['2fa_resend_success'];
    unset($_SESSION['2fa_resend_success']);
}

// ── Handle Form Submission ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (($_POST['action'] ?? 'verify_code') !== 'resend_code')) {
    // CSRF validation
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Security check failed. Please refresh and try again.';
    } else {
        $submittedCode = trim($_POST['verification_code'] ?? '');

        if (empty($submittedCode)) {
            $error = 'Please enter the verification code.';
        } elseif (!preg_match('/^[0-9]{6}$/', $submittedCode)) {
            $error = 'Verification code must be exactly 6 digits.';
        } else {
            $result = TwoFactorAuth::verifyCode($db, $pendingUserId, $submittedCode);

            if ($result['success']) {
                // ── Success: complete login ──
                $userFields = 'id, username, email, password, first_name, last_name, role, is_active, email_verified, admin_approved';
                $sharedColumnAvailable = function_exists('ensureUsersSharedAccountColumn')
                    ? ensureUsersSharedAccountColumn($db)
                    : false;
                if ($sharedColumnAvailable) {
                    $userFields .= ', is_shared_account';
                }
                $stmt = $db->prepare("SELECT {$userFields} FROM users WHERE id = ?");
                $stmt->execute([$pendingUserId]);
                $fullUser = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($fullUser && !$sharedColumnAvailable) {
                    $fullUser['is_shared_account'] = 0;
                }

                if ($fullUser) {
                    // Clean up pending state BEFORE login to avoid stale data
                    $redirect = sanitizeInternalRedirectTarget($_SESSION['2fa_pending_redirect'] ?? null);
                    unset(
                        $_SESSION['2fa_pending_user_id'],
                        $_SESSION['2fa_pending_redirect'],
                        $_SESSION['2fa_pending_time'],
                        $_SESSION['2fa_email_sent']
                    );

                    SessionManager::login($fullUser);

                    // Redirect to intended destination or role-based dashboard
                    $target = null;
                    if ($redirect && strpos($redirect, '/auth/login.php') === false && strpos($redirect, '/auth/verify_2fa.php') === false) {
                        $target = $redirect;
                    }
                    if ($target === null && function_exists('getRoleDashboardPath')) {
                        $target = getRoleDashboardPath($fullUser['role'] ?? '');
                    }
                    if ($target === null) {
                        $redirects = [
                            'admin' => '../admin/dashboard.php',
                            'instructor' => '../instructor/dashboard.php',
                            'supervisor' => '../supervisor/dashboard.php',
                            'mentor' => '../mentor/dashboard.php',
                            'student' => '../student/dashboard.php'
                        ];
                        $target = $redirects[$fullUser['role']] ?? '../student/dashboard.php';
                    }

                    if (function_exists('isBetaAcknowledgementRequired') && isBetaAcknowledgementRequired()) {
                        if (!hasUserAcknowledgedBetaNotice((int) ($fullUser['id'] ?? 0))) {
                            $_SESSION['beta_ack_redirect_after'] = $target;
                            header('Location: beta_acknowledgement.php');
                            exit;
                        }
                    }

                    header('Location: ' . $target);
                    exit;
                } else {
                    $error = 'User not found. Please try logging in again.';
                    unset($_SESSION['2fa_pending_user_id'], $_SESSION['2fa_pending_redirect'], $_SESSION['2fa_pending_time'], $_SESSION['2fa_email_sent']);
                }
            } else {
                $error = $result['error'];
            }
        }
    }
}

// Get masked email for display
$maskedEmail = '';
try {
    $stmt = $db->prepare("SELECT email FROM users WHERE id = ?");
    $stmt->execute([$pendingUserId]);
    $emailRow = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($emailRow) {
        $email = $emailRow['email'];
        $parts = explode('@', $email);
        if (count($parts) === 2) {
            $name = $parts[0];
            $domain = $parts[1];
            $maskedName = substr($name, 0, 2) . str_repeat('•', max(strlen($name) - 2, 0));
            $maskedEmail = $maskedName . '@' . $domain;
        } else {
            $maskedEmail = '•••@•••';
        }
    }
} catch (Exception $e) {
    $maskedEmail = '•••@•••';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two-Factor Verification - Edu EM Platform</title>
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

        [data-theme="dark"] body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }

        .verify-card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.85);
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        [data-theme="dark"] .verify-card {
            background: rgba(30, 41, 59, 0.85);
            /* slate-800 opacity 0.85 */
            border: 1px solid rgba(51, 65, 85, 0.5);
            /* slate-700 */
        }

        .code-input {
            font-size: 1.75rem;
            letter-spacing: 0.75rem;
            text-align: center;
            font-weight: 700;
        }

        .shield-icon {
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
        <div class="verify-card rounded-2xl shadow-xl w-full max-w-md p-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <div
                class="relative mx-auto shield-icon text-white w-16 h-16 rounded-full flex items-center justify-center mb-4 pulse-ring">
                <i class="fas fa-shield-alt text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Two-Factor Verification</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-2 text-sm">
                Enter the 6-digit code sent to<br>
                <span class="font-semibold text-gray-700 dark:text-gray-300">
                    <?php echo htmlspecialchars($maskedEmail); ?>
                </span>
            </p>
        </div>

        <!-- Alerts -->
        <?php if ($error): ?>
            <div class="bg-red-50 text-red-700 p-3 rounded-lg mb-6 flex items-center text-sm">
                <i class="fas fa-exclamation-circle mr-2 flex-shrink-0"></i>
                <span>
                    <?php echo htmlspecialchars($error); ?>
                </span>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="bg-green-50 text-green-700 p-3 rounded-lg mb-6 flex items-center text-sm">
                <i class="fas fa-check-circle mr-2 flex-shrink-0"></i>
                <span>
                    <?php echo htmlspecialchars($success); ?>
                </span>
            </div>
        <?php endif; ?>

        <?php if (!$emailWasSent && empty($error) && empty($success)): ?>
            <div class="bg-amber-50 text-amber-700 p-3 rounded-lg mb-6 flex items-start text-sm">
                <i class="fas fa-exclamation-triangle mr-2 mt-0.5 flex-shrink-0"></i>
                <span>
                    The verification email could not be delivered. Click
                    <button form="twoFactorResendForm" type="submit" class="font-semibold underline hover:text-amber-900">Resend Code</button>
                    to try again.
                </span>
            </div>
        <?php endif; ?>

        <!-- Verification Form -->
        <form method="POST" autocomplete="off" id="verifyForm">
            <input type="hidden" name="action" value="verify_code">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
            <div class="mb-6">
                <label for="verification_code"
                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Verification
                    Code</label>
                <input type="text" id="verification_code" name="verification_code"
                    class="code-input w-full py-4 border-2 border-gray-200 dark:border-slate-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white dark:bg-slate-700 dark:text-white dark:placeholder-gray-400"
                    placeholder="000000" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" required autofocus>
                <p class="text-xs text-gray-400 mt-2 text-center">
                    <i class="fas fa-clock mr-1"></i>
                    Code expires in
                    <?php echo TwoFactorAuth::CODE_EXPIRY_MINUTES; ?> minutes
                </p>
            </div>

            <button type="submit"
                class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3.5 px-4 rounded-xl transition duration-300 flex items-center justify-center shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                <i class="fas fa-check-circle mr-2"></i>
                Verify & Sign In
            </button>
        </form>

        <!-- Actions -->
        <div class="mt-6 text-center space-y-3">
            <form method="POST" id="twoFactorResendForm" class="inline-flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                <input type="hidden" name="action" value="resend_code">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                <span>Didn't receive the code?</span>
                <button type="submit"
                    class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-medium">
                    Resend Code
                </button>
            </form>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                <a href="login.php"
                    class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300">
                    <i class="fas fa-arrow-left mr-1"></i>Back to Login
                </a>
            </p>
        </div>
        </div>
    </div>

    <script>
        // Auto-submit when 6 digits are entered
        const codeInput = document.getElementById('verification_code');
        codeInput.addEventListener('input', function () {
            // Only allow digits
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length === 6) {
                // Small delay so user sees the last digit
                setTimeout(() => document.getElementById('verifyForm').submit(), 200);
            }
        });

        // Paste support — extract digits from pasted text
        codeInput.addEventListener('paste', function (e) {
            e.preventDefault();
            const pasted = (e.clipboardData || window.clipboardData).getData('text');
            const digits = pasted.replace(/[^0-9]/g, '').substring(0, 6);
            this.value = digits;
            if (digits.length === 6) {
                setTimeout(() => document.getElementById('verifyForm').submit(), 200);
            }
        });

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
        window.EduAnnouncementsConfig = {
            endpoint: '../public_announcements.php'
        };
    </script>
    <script src="../assets/js/public-announcements.js"></script>
</body>

</html>
