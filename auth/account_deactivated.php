<?php
// Account deactivated page for users whose accounts have been deactivated
require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../includes/hostinger_compatibility.php';
require_once __DIR__ . '/../includes/session_manager.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../config/db.php';

SessionManager::initialize();

if (!SessionManager::isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_support'])) {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Security validation failed. Please refresh the page and try again.';
    } else {
        try {
            $db = getDB();
            if (!$db) {
                throw new Exception('Database connection unavailable');
            }

            $userId = $_SESSION['user_id'];

            // Get user details
            $stmt = $db->prepare("SELECT email, first_name, last_name FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch();

            if ($user) {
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
                    $subject = 'Account Reactivation Request - User Needs Help';
                    $userName = $user['first_name'] . ' ' . $user['last_name'];

                    $adminBody = "<p>A user reported their account is deactivated.</p>
                        <p><strong>Name:</strong> " . htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') . "</p>
                        <p><strong>Email:</strong> " . htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') . "</p>
                        <p><strong>User ID:</strong> {$userId}</p>
                        <p>Please review the account status and respond.</p>";
                    $message = function_exists('buildEmailLayout')
                        ? buildEmailLayout('Account Reactivation Request', 'Admin Notification', $adminBody, '', '', '#dc2626', 'Account reactivation request')
                        : $adminBody;

                    $emailSent = false;
                    foreach ($adminEmails as $adminEmail) {
                        if (function_exists('sendEmail') && sendEmail($adminEmail, $subject, $message)) {
                            $emailSent = true;
                        }
                    }

                    if ($emailSent) {
                        $success = 'Request sent to administrators. They will contact you soon.';
                    } else {
                        $error = 'Could not send request. Please contact support directly.';
                    }
                } else {
                    $error = 'No administrators found. Please contact support directly.';
                }
            } else {
                $error = 'User not found. Please contact support.';
            }
    } catch (Exception $e) {
        $error = 'Failed to send request. Please try again later.';
        error_log("Account reactivation request error: " . $e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Deactivated - Edu EM Platform</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #f0f4f8 0%, #e2e8f0 100%); }
        .deactivated-card { backdrop-filter: blur(10px); background: rgba(255, 255, 255, 0.85); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="deactivated-card rounded-2xl shadow-xl w-full max-w-md p-8">
        <div class="text-center mb-8">
            <div class="mx-auto bg-red-100 text-red-600 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-times-circle text-2xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-800">Account Deactivated</h1>
            <p class="text-gray-600 mt-2">Your account has been deactivated</p>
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

        <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-6">
            <div class="flex items-start">
                <i class="fas fa-exclamation-triangle text-red-500 mt-1 mr-3"></i>
                <div>
                    <h3 class="font-semibold mb-2">Account Deactivated</h3>
                    <p class="text-sm">Your account has been deactivated and you cannot access the platform at this time.</p>
                </div>
            </div>
        </div>

        <div class="bg-blue-50 text-blue-700 p-4 rounded-lg mb-6">
            <div class="flex items-start">
                <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                <div>
                    <h3 class="font-semibold mb-2">Possible reasons:</h3>
                    <ul class="text-sm list-disc list-inside space-y-1">
                        <li>Administrative decision</li>
                        <li>Violation of terms of service</li>
                        <li>Security concerns</li>
                        <li>Account suspension</li>
                    </ul>
                </div>
            </div>
        </div>

        <form method="POST" class="text-center">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            <button type="submit" name="contact_support" value="1"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-300 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-envelope mr-2"></i>
                Contact Support
            </button>
        </form>

        <div class="text-center">
            <a href="logout.php" class="text-sm text-gray-500 hover:text-gray-700">
                <i class="fas fa-sign-out-alt mr-1"></i> Sign Out
            </a>
        </div>
    </div>
</body>
</html>
