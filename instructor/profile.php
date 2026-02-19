<?php
/**
 * Instructor Profile Management
 * Allow instructors to manage their profile information
 */

// CRITICAL: Load essential files first
require_once '../config/env.php';
require_once '../includes/session_manager.php';
require_once '../includes/auth.php';
require_once '../includes/two_factor.php';
require_once '../includes/two_factor.php';
require_once '../includes/validation.php';

SessionManager::initialize();

// Get user first, then check role
$user = getCurrentUser();

// Admin can access all instructor functions
if (!$user || ($user['role'] !== 'instructor' && $user['role'] !== 'admin')) {
    $redirects = [
        'admin' => '../admin/dashboard.php',
        'supervisor' => '../supervisor/dashboard.php',
        'mentor' => '../mentor/dashboard.php',
        'student' => '../student/dashboard.php'
    ];
    $target = $redirects[$user['role'] ?? 'student'] ?? '../student/dashboard.php';
    header('Location: ' . $target);
    exit;
}

// Enforce full account activation before rendering anything
requireFullActivation();

$pageTitle = 'My Profile';

$user = getCurrentUser();

// Get CSRF token
$csrf_token = generateCSRFToken();

$db = getDB();
$error = '';
$success = '';
$canChangeTwoFactor = true;

// Get full user information
try {
    $stmt = $db->prepare("SELECT id, username, email, first_name, last_name, role, password, created_at, two_factor_enabled FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $fetchedUser = $stmt->fetch();

    if ($fetchedUser) {
        $user = $fetchedUser;
        $canChangeTwoFactor = TwoFactorAuth::canUserChangePreference($db, (int) $_SESSION['user_id']);
    } else {
        $error = "User profile not found.";
        $user = [
            'id' => '',
            'username' => '',
            'email' => '',
            'first_name' => '',
            'last_name' => '',
            'role' => '',
            'created_at' => null
        ];
    }
} catch (PDOException $e) {
    error_log("Database error in instructor profile: " . $e->getMessage());
    $error = "Unable to load profile information. Please try again later.";
    $user = [
        'id' => '',
        'username' => '',
        'email' => '',
        'first_name' => '',
        'last_name' => '',
        'role' => '',
        'created_at' => null
    ];
}

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Security validation failed. Please try again.';
    } elseif (isset($_POST['action'])) {
        if ($_POST['action'] === 'update_profile') {
            $first_name = trim($_POST['first_name']);
            $last_name = trim($_POST['last_name']);
            $email = trim($_POST['email']);

            if (empty($first_name) || empty($last_name) || empty($email)) {
                $error = 'All fields are required.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Please enter a valid email address.';
            } else {
                try {
                    // Check if email changed and verification is required
                    $emailChanged = ($email !== ($user['email'] ?? ''));
                    $verificationRequired = getSystemSetting('email_verification_required', '1') === '1';

                    if ($emailChanged && $verificationRequired) {
                        $stmt = $db->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ?, email_verified = 0, is_active = 0 WHERE id = ?");
                        $stmt->execute([$first_name, $last_name, $email, $user['id'] ?? 0]);

                        // Update session
                        $_SESSION['first_name'] = $first_name;
                        $_SESSION['last_name'] = $last_name;
                        $_SESSION['email'] = $email;
                        $_SESSION['email_verified'] = 0;

                        // Force verification
                        $_SESSION['verification_user_id'] = $user['id'] ?? 0;
                        $_SESSION['login_message'] = 'Email changed. Please verify your new email address.';
                        header('Location: ../auth/verify_email.php');
                        exit;
                    } else {
                        $stmt = $db->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ? WHERE id = ?");
                        $stmt->execute([$first_name, $last_name, $email, $user['id'] ?? 0]);
                        $success = 'Profile updated successfully.';
                        // Update session data
                        $_SESSION['first_name'] = $first_name;
                        $_SESSION['last_name'] = $last_name;
                        $user = getCurrentUser(); // Refresh user data
                    }
                } catch (Exception $e) {
                    error_log("Error updating instructor profile: " . $e->getMessage());
                    $error = 'Failed to update profile. Please try again.';
                }
            }
        } elseif ($_POST['action'] === 'change_password') {
            $current_password = $_POST['current_password'];
            $new_password = $_POST['new_password'];
            $confirm_password = $_POST['confirm_password'];

            if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
                $error = 'All password fields are required.';
            } elseif ($new_password !== $confirm_password) {
                $error = 'New passwords do not match.';
            } elseif (!validatePassword($new_password)) {
                $error = 'Password must be at least 8 characters and include uppercase, lowercase, and a number.';
            } elseif (!isset($user['password']) || !password_verify($current_password, $user['password'])) {
                $error = 'Current password is incorrect.';
            } else {
                try {
                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                    $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $stmt->execute([$hashed_password, $user['id'] ?? 0]);
                    $success = 'Password changed successfully.';
                } catch (Exception $e) {
                    error_log("Error changing instructor password: " . $e->getMessage());
                    $error = 'Failed to change password. Please try again.';
                }
            }
        } elseif ($_POST['action'] === 'toggle_2fa') {
            try {
                if (!$canChangeTwoFactor) {
                    $error = 'Two-Factor Authentication changes are locked by administrator.';
                } else {
                    $enable = isset($_POST['enable_2fa']) && $_POST['enable_2fa'] === '1';
                    if (TwoFactorAuth::setEnabled($db, $user['id'], $enable)) {
                        $status = $enable ? 'enabled' : 'disabled';
                        $success = "Two-Factor Authentication has been {$status}.";
                        // Refresh user data
                        $stmt = $db->prepare("SELECT id, username, email, first_name, last_name, role, password, created_at, two_factor_enabled FROM users WHERE id = ?");
                        $stmt->execute([$_SESSION['user_id']]);
                        if ($updatedUser = $stmt->fetch()) {
                            $user = $updatedUser;
                        }
                    } else {
                        $error = 'Failed to update 2FA settings.';
                    }
                }
            } catch (Exception $e) {
                error_log("Error toggling 2FA: " . $e->getMessage());
                $error = 'An error occurred. Please try again.';
            }
        }
    }

}

require_once '../includes/header.php';
?>

<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">My Profile</h1>
        <p class="text-gray-600 mt-2">Manage your account information and settings</p>
    </div>

    <?php if ($error): ?>
        <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-6 flex items-center">
            <i class="fas fa-exclamation-circle mr-2"></i>
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-6 flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Profile Information -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Profile Information</h2>

                <form method="POST" class="space-y-6">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                    <input type="hidden" name="action" value="update_profile">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="first_name" class="block text-sm font-medium text-gray-700">First Name</label>
                            <input type="text" name="first_name" id="first_name"
                                value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                required>
                        </div>

                        <div>
                            <label for="last_name" class="block text-sm font-medium text-gray-700">Last Name</label>
                            <input type="text" name="last_name" id="last_name"
                                value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                required>
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                        <input type="email" name="email" id="email"
                            value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Username</label>
                        <div
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 bg-gray-50 text-gray-500">
                            <?php echo htmlspecialchars($user['username'] ?? ''); ?>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Username cannot be changed</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Role</label>
                        <div
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 bg-gray-50 text-gray-500 capitalize">
                            <?php echo htmlspecialchars($user['role'] ?? ''); ?>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                            <i class="fas fa-save mr-2"></i>Update Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Password Change -->
        <div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Change Password</h2>

                <form method="POST" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                    <input type="hidden" name="action" value="change_password">

                    <div>
                        <label for="current_password" class="block text-sm font-medium text-gray-700">Current
                            Password</label>
                        <input type="password" name="current_password" id="current_password"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            required>
                    </div>

                    <div>
                        <label for="new_password" class="block text-sm font-medium text-gray-700">New Password</label>
                        <input type="password" name="new_password" id="new_password"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            required>
                        <p class="text-xs text-gray-500 mt-1">Minimum 8 characters</p>
                    </div>

                    <div>
                        <label for="confirm_password" class="block text-sm font-medium text-gray-700">Confirm New
                            Password</label>
                        <input type="password" name="confirm_password" id="confirm_password"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            required>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium">
                            <i class="fas fa-key mr-2"></i>Change Password
                        </button>
                    </div>
                </form>
            </div>

            <!-- Account Statistics -->
            <div class="bg-white rounded-lg shadow-md p-6 mt-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Account Statistics</h2>

                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Member Since</span>
                        <span
                            class="text-sm font-medium text-gray-900"><?php echo $user['created_at'] ? date('M j, Y', strtotime($user['created_at'])) : 'Never'; ?></span>
                    </div>

                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Account Status</span>
                        <span
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo ($user['is_active'] ?? 1) ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                            <?php echo ($user['is_active'] ?? 1) ? 'Active' : 'Inactive'; ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Two-Factor Authentication -->
            <div class="bg-white rounded-lg shadow-md p-6 mt-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center">
                        <div class="bg-indigo-100 p-2 rounded-full mr-3">
                            <i class="fas fa-shield-alt text-indigo-600 text-xl"></i>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900">Two-Factor Auth</h2>
                    </div>
                </div>

                <p class="text-gray-600 text-sm mb-6">
                    Add an extra layer of security to your account by enabling email-based verification.
                </p>

                <div class="flex items-center justify-between bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <div class="flex items-center">
                        <div
                            class="<?php echo ($user['two_factor_enabled'] ?? 0) ? 'bg-green-500' : 'bg-gray-300'; ?> w-3 h-3 rounded-full mr-2">
                        </div>
                        <span class="text-sm font-medium text-gray-700">
                            <?php echo ($user['two_factor_enabled'] ?? 0) ? 'Enabled' : 'Disabled'; ?>
                        </span>
                    </div>

                    <?php if ($canChangeTwoFactor): ?>
                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                        <input type="hidden" name="action" value="toggle_2fa">
                        <?php if ($user['two_factor_enabled'] ?? 0): ?>
                            <input type="hidden" name="enable_2fa" value="0">
                            <button type="submit"
                                class="text-red-600 hover:text-red-800 text-sm font-medium focus:outline-none">
                                Disable
                            </button>
                        <?php else: ?>
                            <input type="hidden" name="enable_2fa" value="1">
                            <button type="submit"
                                class="text-indigo-600 hover:text-indigo-800 text-sm font-medium focus:outline-none">
                                Enable
                            </button>
                        <?php endif; ?>
                    </form>
                    <?php else: ?>
                    <span class="text-xs font-medium text-orange-700 bg-orange-100 px-2 py-1 rounded">
                        <i class="fas fa-lock mr-1"></i>Locked by administrator
                    </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
