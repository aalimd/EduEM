<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// Pending approval page for users waiting for admin approval
require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../includes/hostinger_compatibility.php';
require_once __DIR__ . '/../includes/session_manager.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../config/db.php';

SessionManager::initialize();

if (!isset($_SESSION['csrf_token']) || empty($_SESSION['csrf_token'])) {
    generateCSRFToken();
}

if (!SessionManager::isLoggedIn()) {
    header('Location: login.php');
    exit;
}

if (SessionManager::isFullyActivated()) {
    // User is fully activated, redirect to dashboard
    $role = $_SESSION['role'];
    switch ($role) {
        case 'admin':
            header('Location: ../admin/dashboard.php');
            break;
        case 'supervisor':
            header('Location: ../supervisor/dashboard.php');
            break;
        case 'mentor':
            header('Location: ../mentor/dashboard.php');
            break;
        default:
            header('Location: ../student/dashboard.php');
    }
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['resend_request'])) {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Security validation failed. Please refresh the page and try again.';
    } elseif (!checkRateLimit('pending_approval_resend_' . (int) ($_SESSION['user_id'] ?? 0), 3, 3600)) {
        $error = 'Too many requests. Please wait before sending another reminder.';
    } else {
        try {
            $db = getDB();
            if (!$db) {
                throw new Exception('Database connection unavailable');
            }

            $userId = $_SESSION['user_id'];

            // Check if user needs admin approval
            $stmt = $db->prepare("SELECT admin_approved, email, first_name, last_name FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch();

            if ($user && !$user['admin_approved']) {
                // Send notification to admins
                require_once __DIR__ . '/../includes/email_functions.php';

                $adminEmails = [];
                $stmt = $db->prepare("SELECT email FROM users WHERE role = 'admin' AND is_active = 1");
                $stmt->execute();
                $admins = $stmt->fetchAll();

                foreach ($admins as $admin) {
                    $adminEmails[] = $admin['email'];
                }

                if (!empty($adminEmails)) {
                    $subject = 'New User Registration - Admin Approval Required';
                    $userName = $user['first_name'] . ' ' . $user['last_name'];

                    $adminBody = "<p>A new user registered and requires approval.</p>
                        <p><strong>Name:</strong> " . htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') . "</p>
                        <p><strong>Email:</strong> " . htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') . "</p>
                        <p><strong>User ID:</strong> {$userId}</p>
                        <p>Please review in the admin panel.</p>";
                    $message = function_exists('buildEmailLayout')
                        ? buildEmailLayout('Admin Approval Required', 'Admin Notification', $adminBody, '', '', '#16a34a', 'New user registration')
                        : $adminBody;

                    $emailSent = false;
                    foreach ($adminEmails as $adminEmail) {
                        if (function_exists('sendEmail') && sendEmail($adminEmail, $subject, $message)) {
                            $emailSent = true;
                        }
                    }

                    if ($emailSent) {
                        $success = 'Approval request sent to administrators. You will be notified once approved.';
                    } else {
                        $error = 'Could not send approval request. Please contact support.';
                    }
                } else {
                    $error = 'No administrators found. Please contact support directly.';
                }
            } else {
                $error = 'User is already approved or does not exist.';
            }
    } catch (Exception $e) {
        $error = 'Failed to send approval request. Please try again later.';
        error_log("Approval request error: " . $e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(getAppPageTitle('Pending Approval'), ENT_QUOTES); ?></title>
    <?php if (function_exists('renderFaviconTags')) { renderFaviconTags(); } ?>

    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/site-fonts.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/vendor/fontawesome/css/all.min.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/tailwind-public.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/dark-mode.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/auth-surfaces.css', '../'), ENT_QUOTES); ?>">
    <script src="<?php echo htmlspecialchars(asset_relative_url('assets/js/theme-core.js', '../'), ENT_QUOTES); ?>"></script>
    <style>
        .auth-state-lead {
            max-width: 31rem;
            margin: 0 auto;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 transition-colors duration-300 dark:bg-slate-900 dark:text-slate-100">
    <div class="absolute top-4 right-4 z-50">
        <button id="theme-toggle" class="auth-theme-toggle p-3 rounded-full shadow-lg text-gray-800 dark:text-gray-200 hover:scale-105 transition-transform">
            <i class="fas fa-sun hidden dark:block text-amber-500 text-lg"></i>
            <i class="fas fa-moon block dark:hidden text-slate-600 text-lg"></i>
        </button>
    </div>
    <div class="auth-surface-card rounded-2xl w-full max-w-xl p-8">
        <div class="text-center mb-8">
            <div class="auth-kicker mx-auto mb-4">
                <i class="fas fa-hourglass-half"></i>
                <span>Review queue</span>
            </div>
            <div class="auth-surface-icon auth-surface-icon--warning mx-auto mb-4">
                <i class="fas fa-clock text-2xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Account Pending Approval</h1>
            <p class="auth-state-lead text-gray-600 dark:text-gray-400 mt-2">Your registration is in the approval queue. We’ve kept the page clear so you always know the current status and next step.</p>
        </div>

        <?php if ($error): ?>
        <div class="auth-notice error mb-6 flex items-center">
            <i class="fas fa-exclamation-circle mr-2"></i>
            <?php echo htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
        </div>
        <?php endif; ?>

        <?php if ($success): ?>
        <div class="auth-notice success mb-6 flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            <?php echo htmlspecialchars($success, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
        </div>
        <?php endif; ?>

        <div class="auth-panel info mb-6">
            <div class="flex items-start">
                <i class="fas fa-info-circle mt-1 mr-3"></i>
                <div>
                    <h3 class="font-semibold mb-2">What's happening?</h3>
                    <p class="text-sm">Your account registration has been received and is currently being reviewed by our administrators. This process usually takes 24-48 hours.</p>
                </div>
            </div>
        </div>

        <div class="auth-panel warning mb-6">
            <div class="flex items-start">
                <i class="fas fa-lightbulb mt-1 mr-3"></i>
                <div>
                    <h3 class="font-semibold mb-2">What you can do:</h3>
                    <ul class="text-sm list-disc list-inside space-y-1">
                        <li>Check your email regularly for updates</li>
                        <li>Keep your contact information up to date</li>
                        <li>Contact support if you have urgent questions</li>
                    </ul>
                </div>
            </div>
        </div>

        <form method="POST" class="text-center">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            <button type="submit" name="resend_request" value="1"
                    class="auth-primary-btn font-semibold py-3 px-6 rounded-xl transition duration-300 flex items-center justify-center mx-auto">
                <i class="fas fa-paper-plane mr-2"></i>
                Send Another Request
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="login.php" class="text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300">
                <i class="fas fa-arrow-left mr-1"></i> Back to Login
            </a>
        </div>
    </div>

    <script nonce="<?php echo function_exists('cspNonceAttr') ? cspNonceAttr() : ''; ?>">
        // Auto-refresh every 30 seconds to check for approval status
        setTimeout(function() {
            location.reload();
        }, 30000);
    </script>
    <script nonce="<?php echo function_exists('cspNonceAttr') ? cspNonceAttr() : ''; ?>">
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
