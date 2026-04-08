<?php
/**
 * Password Reset Page
 * Allows users to reset their password using a reset token
 * Redesigned to match login/register page styling
 */

require_once dirname(__FILE__) . '/../config/env.php';
require_once dirname(__FILE__) . '/../includes/hostinger_compatibility.php';
require_once dirname(__FILE__) . '/../includes/session_manager.php';
require_once dirname(__FILE__) . '/../includes/csrf.php';
require_once dirname(__FILE__) . '/../config/db.php';
require_once dirname(__FILE__) . '/../includes/email_functions.php';
require_once dirname(__FILE__) . '/../includes/error_handler.php';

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
$token = $_GET['token'] ?? '';
$showForm = false;

// Verify token and get user info
if (!empty($token)) {
    try {
        $db = getDB();
        if (!$db) {
            throw new Exception('Database connection unavailable');
        }

        $stmt = $db->prepare("SELECT u.id, u.email, u.first_name, pr.created_at
                             FROM password_resets pr
                             JOIN users u ON pr.user_id = u.id
                             WHERE pr.token = ? AND pr.used = 0 AND pr.expires_at > NOW()
                             AND u.is_active = 1 AND u.email_verified = 1");
        $stmt->execute([$token]);
        $resetRequest = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($resetRequest) {
            $userId = $resetRequest['id'];
            $userEmail = $resetRequest['email'];
            $userName = $resetRequest['first_name'];
            $showForm = true;
        } else {
            $error = 'Invalid or expired password reset link. Please request a new one.';
        }
    } catch (Throwable $e) {
        error_log("Password reset verification error: " . $e->getMessage());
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
        } elseif (!isset($userId)) {
            $error = 'Invalid reset request.';
        } else {
            try {
                $db = getDB();
                if (!$db) {
                    throw new Exception('Database connection unavailable');
                }

                // Hash the new password
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

                // Update user password
                $stmt = $db->prepare("UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?");
                $stmt->execute([$hashedPassword, $userId]);

                // Mark reset token as used
                $stmt = $db->prepare("UPDATE password_resets SET used = 1, used_at = NOW() WHERE token = ?");
                $stmt->execute([$token]);

                // Log the password reset
                error_log("Password reset successful for user ID: $userId");

                $success = 'Your password has been successfully reset. You can now log in with your new password.';
                $showForm = false;

            } catch (Throwable $e) {
                error_log("Password reset error: " . $e->getMessage());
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

                    if ($user) {
                        // Generate reset token
                        $resetToken = bin2hex(random_bytes(32));

                        // Invalidate any prior unused reset links before issuing a new one.
                        $db->beginTransaction();
                        $stmt = $db->prepare("UPDATE password_resets SET used = 1, used_at = NOW() WHERE user_id = ? AND used = 0");
                        $stmt->execute([$user['id']]);

                        $stmt = $db->prepare("INSERT INTO password_resets (user_id, token, expires_at, created_at)
                                             VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR), NOW())");
                        $stmt->execute([$user['id'], $resetToken]);
                        $db->commit();

                        // Send reset email
                        if (function_exists('sendPasswordResetEmail') && sendPasswordResetEmail($user['email'], $user['first_name'], $resetToken)) {
                            $success = 'Password reset instructions have been sent to your email address.';
                            error_log("Password reset requested for: $email from IP: $clientIP");
                        } else {
                            $error = 'Failed to send reset email. Please try again later.';
                            error_log("Failed to send password reset email to: $email");
                        }
                    } else {
                        // Don't reveal if email exists or not for security
                        $success = 'If an account with that email address exists, password reset instructions have been sent.';
                        error_log("Password reset attempted for non-existent/inactive email: $email from IP: $clientIP");
                    }
                }

            } catch (Throwable $e) {
                if (isset($db) && $db instanceof PDO && $db->inTransaction()) {
                    $db->rollBack();
                }
                error_log("Password reset request error: " . $e->getMessage());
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
    <title>Reset Password - Edu EM Platform</title>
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

        .reset-card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.85);
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        [data-theme="dark"] .reset-card {
            background: rgba(30, 41, 59, 0.85);
            /* slate-800 opacity 0.85 */
            border: 1px solid rgba(51, 65, 85, 0.5);
            /* slate-700 */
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
        <div class="reset-card rounded-2xl shadow-xl w-full max-w-md p-8">
        <div class="text-center mb-8">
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
            <div class="bg-red-50 text-red-700 p-3 rounded-lg mb-6">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="bg-green-50 text-green-700 p-3 rounded-lg mb-6">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    <span><?php echo htmlspecialchars($success); ?></span>
                </div>
                <?php if (strpos($success, 'has been successfully reset') !== false): ?>
                    <div class="mt-4">
                        <a href="login.php"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            Login Now
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        <?php elseif ($showForm): ?>
            <!-- Password Reset Form -->
            <form method="POST" autocomplete="off" id="resetForm">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                <input type="hidden" name="reset_password" value="1">

                <div class="mb-5">
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">New
                        Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input type="password" id="password" name="password"
                            class="w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white dark:bg-slate-700 dark:text-white dark:placeholder-gray-400"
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
                            class="w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white dark:bg-slate-700 dark:text-white dark:placeholder-gray-400"
                            placeholder="Confirm your new password" required>
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3.5 px-4 rounded-xl transition duration-300 flex items-center justify-center shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    <i class="fas fa-key mr-2"></i>
                    Reset Password
                </button>
            </form>
        <?php else: ?>
            <!-- Password Reset Request Form -->
            <form method="POST" autocomplete="off" id="requestForm">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                <input type="hidden" name="request_reset" value="1">

                <div class="mb-6">
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email
                        Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input type="email" id="email" name="email"
                            class="w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white dark:bg-slate-700 dark:text-white dark:placeholder-gray-400"
                            placeholder="Enter your email address"
                            value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">We'll send you a link to reset your password
                    </p>
                </div>

                <button type="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3.5 px-4 rounded-xl transition duration-300 flex items-center justify-center shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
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
    <script>
        window.EduAnnouncementsConfig = {
            endpoint: '../public_announcements.php'
        };
    </script>
    <script src="../assets/js/public-announcements.js"></script>
</body>

</html>
