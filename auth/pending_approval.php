<?php
// Pending approval page for users waiting for admin approval
require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../includes/hostinger_compatibility.php';
require_once __DIR__ . '/../includes/session_manager.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../config/db.php';

SessionManager::initialize();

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
    <title>Pending Approval - Edu EM Platform</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #f0f4f8 0%, #e2e8f0 100%); }
        .pending-card { backdrop-filter: blur(10px); background: rgba(255, 255, 255, 0.85); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="pending-card rounded-2xl shadow-xl w-full max-w-md p-8">
        <div class="text-center mb-8">
            <div class="mx-auto bg-yellow-100 text-yellow-600 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-clock text-2xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-800">Account Pending Approval</h1>
            <p class="text-gray-600 mt-2">Your account is being reviewed by our administrators</p>
        </div>

        <?php if ($error): ?>
        <div class="bg-red-50 text-red-700 p-3 rounded-lg mb-6 flex items-center">
            <i class="fas fa-exclamation-circle mr-2"></i>
            <?php echo htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>

        <?php if ($success): ?>
        <div class="bg-green-50 text-green-700 p-3 rounded-lg mb-6 flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            <?php echo htmlspecialchars($success); ?>
        </div>
        <?php endif; ?>

        <div class="bg-blue-50 text-blue-700 p-4 rounded-lg mb-6">
            <div class="flex items-start">
                <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                <div>
                    <h3 class="font-semibold mb-2">What's happening?</h3>
                    <p class="text-sm">Your account registration has been received and is currently being reviewed by our administrators. This process usually takes 24-48 hours.</p>
                </div>
            </div>
        </div>

        <div class="bg-yellow-50 text-yellow-700 p-4 rounded-lg mb-6">
            <div class="flex items-start">
                <i class="fas fa-lightbulb text-yellow-500 mt-1 mr-3"></i>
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
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-300 flex items-center justify-center mx-auto">
                <i class="fas fa-paper-plane mr-2"></i>
                Send Another Request
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="login.php" class="text-sm text-gray-500 hover:text-gray-700">
                <i class="fas fa-arrow-left mr-1"></i> Back to Login
            </a>
        </div>
    </div>

    <script>
        // Auto-refresh every 30 seconds to check for approval status
        setTimeout(function() {
            location.reload();
        }, 30000);
    </script>
</body>
</html>
