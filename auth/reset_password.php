<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Password Reset Page
 * Allows users to reset their password using a reset token
 * Redesigned to match login/register page styling
 */

// Use full bootstrap so EduBasic classes, error handler, and sessions match login.
// (Previously this page skipped bootstrap → Class not found on rate-limit / CSRF helpers.)
require_once dirname(__FILE__) . '/../bootstrap.php';
require_once dirname(__FILE__) . '/../includes/security.php';
require_once dirname(__FILE__) . '/../config/db.php';
require_once dirname(__FILE__) . '/../includes/email_functions.php';
require_once dirname(__FILE__) . '/../includes/asset_helpers.php';

SessionManager::initialize();

// Generate CSRF token once and store it
if (!isset($_SESSION['csrf_token']) || empty($_SESSION['csrf_token'])) {
    generateCSRFToken();
}
$csrfToken = $_SESSION['csrf_token'];

if (SessionManager::isLoggedIn()) {
    header('Location: ../student/dashboard.php');
    exit;
}

$error = '';
$success = '';
// Token may arrive via email link (GET) or hidden field on POST (must not drop it).
$token = trim((string) ($_GET['token'] ?? $_POST['token'] ?? ''));
$showForm = false;
$resetRequestId = 0;
$userId = null;
$userEmail = null;
$userName = null;

if (!function_exists('storePasswordResetToken')) {
    /**
     * Always store bcrypt/argon hash — never plaintext tokens in DB.
     */
    function storePasswordResetToken(string $token): string
    {
        return 'hash:' . password_hash($token, PASSWORD_DEFAULT);
    }
}

if (!function_exists('passwordResetTokenMatches')) {
    function passwordResetTokenMatches(string $submittedToken, string $storedToken): bool
    {
        if ($submittedToken === '' || $storedToken === '') {
            return false;
        }

        // Preferred: password_hash storage
        if (str_starts_with($storedToken, 'hash:')) {
            return password_verify($submittedToken, substr($storedToken, 5));
        }

        // Legacy plaintext rows (migrate away on use — never write plain again)
        return hash_equals($storedToken, $submittedToken);
    }
}

if (!function_exists('edubasicResetLog')) {
    function edubasicResetLog(string $message): void
    {
        if (class_exists(\EduBasic\Security\Secrets::class)) {
            \EduBasic\Security\Secrets::log($message);
            return;
        }
        error_log($message);
    }
}

if (!function_exists('findValidPasswordResetRequest')) {
    function findValidPasswordResetRequest(PDO $db, string $submittedToken)
    {
        $baseSql = "SELECT pr.id AS reset_id, pr.token AS stored_token, u.id, u.email, u.first_name, pr.created_at
                    FROM password_resets pr
                    JOIN users u ON pr.user_id = u.id
                    WHERE pr.used = 0
                    AND pr.expires_at > NOW()
                    AND u.is_active = 1
                    AND u.email_verified = 1";

        $stmt = $db->prepare($baseSql . " AND pr.token = ? LIMIT 1");
        $stmt->execute([$submittedToken]);
        $directMatch = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($directMatch && passwordResetTokenMatches($submittedToken, (string) ($directMatch['stored_token'] ?? ''))) {
            return $directMatch;
        }

        // Bound CPU cost of hash verification (DoS protection): only recent candidates.
        $stmt = $db->query($baseSql . " AND pr.token LIKE 'hash:%' ORDER BY pr.created_at DESC LIMIT 50");
        if (!$stmt) {
            return null;
        }

        while ($candidate = $stmt->fetch(PDO::FETCH_ASSOC)) {
            if (passwordResetTokenMatches($submittedToken, (string) ($candidate['stored_token'] ?? ''))) {
                return $candidate;
            }
        }

        return null;
    }
}

// Verify token and get user info
if (!empty($token)) {
    try {
        // Rate-limit token probing by IP
        $clientIP = function_exists('getClientIP') ? getClientIP() : ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        $tokenRateLimited = function_exists('checkRateLimit')
            && !checkRateLimit('password_reset_token_' . md5((string) $clientIP), 20, 900);

        if ($tokenRateLimited) {
            $error = 'Too many reset attempts. Please try again later.';
        } else {
            $db = getDB();
            if (!$db) {
                throw new Exception('Database connection unavailable');
            }

            $resetRequest = findValidPasswordResetRequest($db, $token);

            if ($resetRequest) {
                $resetRequestId = (int) ($resetRequest['reset_id'] ?? 0);
                $userId = $resetRequest['id'];
                $userEmail = $resetRequest['email'];
                $userName = $resetRequest['first_name'];
                $showForm = true;
            } else {
                $error = 'Invalid or expired password reset link. Please request a new one.';
            }
        }
    } catch (Throwable $e) {
        edubasicResetLog('Password reset verification error: ' . $e->getMessage());
        $error = 'An error occurred. Please try again.';
    }
}

// Handle password reset form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_password'])) {
    // CSRF validation
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Security validation failed. Please try again.';
    } else {
        $newPassword = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($newPassword) || empty($confirmPassword)) {
            $error = 'Please fill in all fields.';
        } elseif (strlen($newPassword) < 8) {
            $error = 'Password must be at least 8 characters long.';
        } elseif ($newPassword !== $confirmPassword) {
            $error = 'Passwords do not match.';
        } elseif (!isset($userId) || (int) $userId <= 0 || $resetRequestId <= 0) {
            $error = 'Invalid reset request.';
        } else {
            try {
                $db = getDB();
                if (!$db) {
                    throw new Exception('Database connection unavailable');
                }

                // Hash the new password (Argon2id when available — login must accept it via verifyPassword)
                if (!function_exists('hashPassword')) {
                    require_once __DIR__ . '/../includes/security.php';
                }
                $hashedPassword = function_exists('hashPassword')
                    ? hashPassword($newPassword)
                    : password_hash($newPassword, PASSWORD_DEFAULT);
                if (!is_string($hashedPassword) || $hashedPassword === '') {
                    throw new Exception('Failed to hash new password');
                }
                // Sanity: stored hash must be verifiable with the same password
                if (!password_verify($newPassword, $hashedPassword)) {
                    throw new Exception('Password hash self-check failed');
                }

                $db->beginTransaction();

                // Update user password
                $stmt = $db->prepare("UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?");
                $stmt->execute([$hashedPassword, $userId]);
                if ($stmt->rowCount() < 1) {
                    // id might still match with identical hash; verify row exists
                    $check = $db->prepare('SELECT password FROM users WHERE id = ? LIMIT 1');
                    $check->execute([$userId]);
                    $row = $check->fetch(PDO::FETCH_ASSOC);
                    if (!$row || !password_verify($newPassword, (string) ($row['password'] ?? ''))) {
                        throw new Exception('Password update did not persist');
                    }
                }

                // Mark reset token as used
                $stmt = $db->prepare("UPDATE password_resets SET used = 1, used_at = NOW() WHERE id = ? AND user_id = ? AND used = 0");
                $stmt->execute([$resetRequestId, $userId]);
                $db->commit();

                // Log without email / tokens
                edubasicResetLog('Password reset successful for user_id=' . (int) $userId);

                $success = 'Your password has been successfully reset. You can now log in with your new password.';
                $showForm = false;

            } catch (Throwable $e) {
                if (isset($db) && $db instanceof PDO && $db->inTransaction()) {
                    $db->rollBack();
                }
                edubasicResetLog('Password reset error: ' . $e->getMessage());
                $error = 'An error occurred while resetting your password. Please try again.';
            }
        }
    }
}

// Handle password reset request form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_reset'])) {
    // CSRF validation
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Security validation failed. Please try again.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $clientIP = function_exists('getClientIP') ? getClientIP() : ($_SERVER['REMOTE_ADDR'] ?? 'unknown');

        if (empty($email)) {
            $error = 'Please enter your email address.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } elseif (function_exists('checkRateLimit') && !checkRateLimit('password_reset_ip_' . md5((string) $clientIP), 5, 900)) {
            $error = 'Too many password reset requests from your network. Please wait 15 minutes before trying again.';
        } elseif (function_exists('checkRateLimit') && !checkRateLimit('password_reset_email_' . md5(strtolower($email)), 3, 900)) {
            $error = 'Too many password reset requests for this account. Please wait 15 minutes before trying again.';
        } else {
            try {
                $db = getDB();
                if (!$db) {
                    throw new Exception('Database connection unavailable');
                }

                // Rate limiting: Check for recent reset requests from this email
                $stmt = $db->prepare("SELECT COUNT(*) as recent_requests FROM password_resets pr
                                     JOIN users u ON pr.user_id = u.id
                                     WHERE u.email = ? AND pr.created_at > DATE_SUB(NOW(), INTERVAL 5 MINUTE)");
                $stmt->execute([$email]);
                $rateCheck = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($rateCheck && $rateCheck['recent_requests'] >= 3) {
                    $error = 'Too many password reset requests. Please wait 15 minutes before trying again.';
                } else {
                    // Check if user exists and is active
                    $stmt = $db->prepare("SELECT id, first_name, email FROM users WHERE email = ? AND is_active = 1 AND email_verified = 1");
                    $stmt->execute([$email]);
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);

                    // Always the same public message (no account enumeration).
                    $publicMsg = 'If an account with that email address exists, password reset instructions have been sent.';

                    if ($user) {
                        // Generate reset token (plain only lives for email send; DB stores hash only)
                        $resetToken = bin2hex(random_bytes(32));
                        $storedResetToken = storePasswordResetToken($resetToken);

                        // Invalidate any prior unused reset links before issuing a new one.
                        $db->beginTransaction();
                        $stmt = $db->prepare("UPDATE password_resets SET used = 1, used_at = NOW() WHERE user_id = ? AND used = 0");
                        $stmt->execute([$user['id']]);

                        $stmt = $db->prepare("INSERT INTO password_resets (user_id, token, expires_at, created_at)
                                             VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR), NOW())");
                        $stmt->execute([$user['id'], $storedResetToken]);
                        $db->commit();

                        // Multi-provider send (Resend → SNDR → Zepto → SMTP) inside sendEmail
                        $sent = function_exists('sendPasswordResetEmail')
                            && sendPasswordResetEmail($user['email'], $user['first_name'], $resetToken);
                        unset($resetToken);

                        if ($sent) {
                            edubasicResetLog('Password reset email sent user_id=' . (int) $user['id'] . ' ip=' . $clientIP);
                        } else {
                            $mailHint = function_exists('edubasicMailLastError') ? edubasicMailLastError() : '';
                            edubasicResetLog('Password reset email failed user_id=' . (int) $user['id'] . ' reason=' . $mailHint);
                        }
                        // Never tell the browser whether the account exists or mail failed.
                        $success = $publicMsg;
                    } else {
                        $masked = class_exists(\EduBasic\Security\Secrets::class)
                            ? \EduBasic\Security\Secrets::maskEmail($email)
                            : '[email]';
                        edubasicResetLog('Password reset for unknown/inactive account ' . $masked . ' ip=' . $clientIP);
                        $success = $publicMsg;
                    }
                }

            } catch (Throwable $e) {
                if (isset($db) && $db instanceof PDO && $db->inTransaction()) {
                    $db->rollBack();
                }
                edubasicResetLog('Password reset request error: ' . $e->getMessage());
                $error = 'An error occurred. Please try again.';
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
    <title><?php echo htmlspecialchars(getAppPageTitle('Reset Password'), ENT_QUOTES); ?></title>
    <?php if (function_exists('renderFaviconTags')) { renderFaviconTags(); } ?>

    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/site-fonts.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/vendor/fontawesome/css/all.min.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/tailwind-public.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/dark-mode.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/auth-surfaces.css', '../'), ENT_QUOTES); ?>">
    <script src="<?php echo htmlspecialchars(asset_relative_url('assets/js/theme-core.js', '../'), ENT_QUOTES); ?>"></script>
    <style>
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
            border: 3px solid rgba(16, 185, 129, 0.24);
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
        <div class="auth-surface-card rounded-2xl shadow-xl w-full max-w-md p-8">
        <div class="text-center mb-8">
            <div class="auth-kicker mx-auto mb-4">
                <i class="fas fa-key-skeleton"></i>
                <span>Password recovery</span>
            </div>
            <div
                class="relative mx-auto brand-icon text-white w-16 h-16 rounded-full flex items-center justify-center mb-4 pulse-ring">
                <i class="fas fa-key text-2xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Reset Password</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">
                <?php echo $showForm ? 'Enter your new password' : 'Enter your email to reset password'; ?>
            </p>
        </div>

        <?php if ($error): ?>
            <div class="auth-notice error">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <span><?php echo htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="auth-notice success">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    <span><?php echo htmlspecialchars($success, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                </div>
                <?php if (str_contains($success, 'has been successfully reset')): ?>
                    <div class="mt-4">
                        <a href="login.php"
                            class="inline-flex items-center px-4 py-2 auth-primary-btn rounded-md transition">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            Login Now
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        <?php elseif ($showForm): ?>
            <!-- Password Reset Form -->
            <form method="POST" action="<?php echo htmlspecialchars(
                'reset_password.php' . ($token !== '' ? ('?token=' . rawurlencode($token)) : ''),
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            ); ?>" autocomplete="off" id="resetForm">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
                <input type="hidden" name="reset_password" value="1">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
                <input type="hidden" name="reset_request_id" value="<?php echo (int) $resetRequestId; ?>">

                <div class="mb-5">
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">New
                        Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input type="password" id="password" name="password"
                            class="auth-focus-input w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-slate-600 rounded-lg outline-none transition bg-white dark:bg-slate-700 dark:text-white dark:placeholder-gray-400"
                            placeholder="Enter your new password" minlength="8" required>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Minimum 8 characters</p>
                </div>

                <div class="mb-6">
                    <label for="confirm_password"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Confirm New
                        Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input type="password" id="confirm_password" name="confirm_password"
                            class="auth-focus-input w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-slate-600 rounded-lg outline-none transition bg-white dark:bg-slate-700 dark:text-white dark:placeholder-gray-400"
                            placeholder="Confirm your new password" required>
                    </div>
                </div>

                <button type="submit"
                    class="auth-primary-btn w-full font-semibold py-3.5 px-4 rounded-xl transition duration-300 flex items-center justify-center shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    <i class="fas fa-key mr-2"></i>
                    Reset Password
                </button>
            </form>
        <?php else: ?>
            <!-- Password Reset Request Form -->
            <form method="POST" autocomplete="off" id="requestForm">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
                <input type="hidden" name="request_reset" value="1">

                <div class="mb-6">
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email
                        Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input type="email" id="email" name="email"
                            class="auth-focus-input w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-slate-600 rounded-lg outline-none transition bg-white dark:bg-slate-700 dark:text-white dark:placeholder-gray-400"
                            placeholder="Enter your email address"
                            value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : ''; ?>" required>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">We'll send you a link to reset your password
                    </p>
                </div>

                <button type="submit"
                    class="auth-primary-btn w-full font-semibold py-3.5 px-4 rounded-xl transition duration-300 flex items-center justify-center shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    <i class="fas fa-paper-plane mr-2"></i>
                    Send Reset Link
                </button>
            </form>
        <?php endif; ?>

        <div class="mt-6 text-center space-y-3">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Remember your password?
                <a href="login.php"
                    class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-medium">Sign
                    in</a>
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

        // Password confirmation validation
        const confirmPasswordInput = document.getElementById('confirm_password');
        const passwordInput = document.getElementById('password');

        if (confirmPasswordInput && passwordInput) {
            confirmPasswordInput.addEventListener('input', function () {
                const password = passwordInput.value;
                const confirmPassword = this.value;

                if (password !== confirmPassword) {
                    this.setCustomValidity('Passwords do not match');
                } else {
                    this.setCustomValidity('');
                }
            });

            passwordInput.addEventListener('input', function () {
                if (confirmPasswordInput.value) {
                    if (this.value !== confirmPasswordInput.value) {
                        confirmPasswordInput.setCustomValidity('Passwords do not match');
                    } else {
                        confirmPasswordInput.setCustomValidity('');
                    }
                }
            });
        }
    </script>
    <script nonce="<?php echo function_exists('cspNonceAttr') ? cspNonceAttr() : ''; ?>">
        window.EduAnnouncementsConfig = {
            endpoint: '../public_announcements.php'
        };
    </script>
    <script src="<?php echo htmlspecialchars(asset_relative_url('assets/js/public-announcements.js', '../'), ENT_QUOTES); ?>"></script>
</body>

</html>
