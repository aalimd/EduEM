<?php
require_once '../includes/auth.php';
require_once '../includes/two_factor.php';
require_once '../includes/validation.php';
$user = getCurrentUser();
// Admin can access all mentor functions
if (!$user || ($user['role'] !== 'mentor' && $user['role'] !== 'admin')) {
    $redirects = [
        'admin' => '../admin/dashboard.php',
        'instructor' => '../instructor/dashboard.php',
        'supervisor' => '../supervisor/dashboard.php',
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
$canChangeTwoFactor = true;

// Get CSRF token
$csrf_token = generateCSRFToken();

// Get full user information
try {
    $db = getDB();
    $stmt = $db->prepare("SELECT id, username, email, first_name, last_name, role, two_factor_enabled FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    if ($user) {
        $canChangeTwoFactor = TwoFactorAuth::canUserChangePreference($db, (int) $_SESSION['user_id']);
    }
} catch (PDOException $e) {
    $error = "Error loading profile information.";
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Security validation failed. Please try again.';
    } elseif (isset($_POST['action'])) {
        try {
            $db = getDB();

            switch ($_POST['action']) {
                case 'update_profile':
                    $first_name = trim($_POST['first_name']);
                    $last_name = trim($_POST['last_name']);
                    $email = trim($_POST['email']);

                    // Validate input
                    if (!empty($first_name) && !empty($last_name) && !empty($email)) {
                        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            // Check if email is already used by another user
                            $stmt = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
                            $stmt->execute([$email, $_SESSION['user_id']]);
                            if (!$stmt->fetch()) {
                                // Check if email changed and verification is required
                                $emailChanged = ($email !== ($user['email'] ?? ''));
                                $verificationRequired = getSystemSetting('email_verification_required', '1') === '1';

                                if ($emailChanged && $verificationRequired) {
                                    $stmt = $db->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ?, email_verified = 0, is_active = 0 WHERE id = ?");
                                    $stmt->execute([$first_name, $last_name, $email, $_SESSION['user_id']]);

                                    // Update session
                                    $_SESSION['first_name'] = $first_name;
                                    $_SESSION['last_name'] = $last_name;
                                    $_SESSION['email'] = $email;
                                    $_SESSION['email_verified'] = 0;

                                    // Force verification
                                    $_SESSION['verification_user_id'] = $_SESSION['user_id'];
                                    $_SESSION['login_message'] = 'Email changed. Please verify your new email address.';
                                    header('Location: ../auth/verify_email.php');
                                    exit;
                                } else {
                                    // Update user information
                                    $stmt = $db->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ? WHERE id = ?");
                                    $stmt->execute([$first_name, $last_name, $email, $_SESSION['user_id']]);

                                    $success = "Profile updated successfully.";

                                    // Update session variables
                                    $_SESSION['first_name'] = $first_name;
                                    $_SESSION['last_name'] = $last_name;
                                }

                                // Refresh user data
                                $stmt = $db->prepare("SELECT id, username, email, first_name, last_name, role FROM users WHERE id = ?");
                                $stmt->execute([$_SESSION['user_id']]);
                                $user = $stmt->fetch();
                            } else {
                                $error = "Email is already used by another user.";
                            }
                        } else {
                            $error = "Please enter a valid email address.";
                        }
                    } else {
                        $error = "All fields are required.";
                    }
                    break;

                case 'change_password':
                    $current_password = $_POST['current_password'];
                    $new_password = $_POST['new_password'];
                    $confirm_password = $_POST['confirm_password'];

                    // Validate input
                    if (!empty($current_password) && !empty($new_password) && !empty($confirm_password)) {
                        if (validatePassword($new_password)) {
                            if ($new_password === $confirm_password) {
                                // Verify current password
                                $stmt = $db->prepare("SELECT password FROM users WHERE id = ?");
                                $stmt->execute([$_SESSION['user_id']]);
                                $user_data = $stmt->fetch();

                                if ($user_data && password_verify($current_password, $user_data['password'])) {
                                    // Hash new password
                                    $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);

                                    // Update password
                                    $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
                                    $stmt->execute([$hashedPassword, $_SESSION['user_id']]);

                                    $success = "Password changed successfully.";
                                } else {
                                    $error = "Current password is incorrect.";
                                }
                            } else {
                                $error = "New passwords do not match.";
                            }
                        } else {
                            $error = "New password must be at least 8 characters and include uppercase, lowercase, and a number.";
                        }
                    } else {
                        $error = "All password fields are required.";
                    }
                    break;


                case 'toggle_2fa':
                    try {
                        if (!$canChangeTwoFactor) {
                            $error = 'Two-Factor Authentication changes are locked by administrator.';
                        } else {
                            $enable = isset($_POST['enable_2fa']) && $_POST['enable_2fa'] === '1';
                            if (TwoFactorAuth::setEnabled($db, $user['id'], $enable)) {
                                $status = $enable ? 'enabled' : 'disabled';
                                $success = "Two-Factor Authentication has been {$status}.";

                                // Refresh user data
                                $stmt = $db->prepare("SELECT id, username, email, first_name, last_name, role, two_factor_enabled FROM users WHERE id = ?");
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
                    break;
            }
        } catch (PDOException $e) {
            $error = "Error updating profile.";
        }
    }
}

require_once '../includes/header.php';
?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Edit Profile</h2>
        </div>

        <?php if (isset($success)): ?>
            <div class="bg-green-50 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-green-800">
                            <?php echo htmlspecialchars($success); ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="bg-red-50 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-red-800">
                            <?php echo htmlspecialchars($error); ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" class="p-6">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
            <input type="hidden" name="action" value="update_profile">
            <div class="space-y-4">
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                    <input type="text" id="username" name="username"
                        value="<?php echo htmlspecialchars($user['username']); ?>" disabled
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none bg-gray-100">
                    <p class="mt-1 text-sm text-gray-500">Username cannot be changed.</p>
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>"
                        required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="first_name" class="block text-sm font-medium text-gray-700">First Name</label>
                        <input type="text" id="first_name" name="first_name"
                            value="<?php echo htmlspecialchars($user['first_name']); ?>" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label for="last_name" class="block text-sm font-medium text-gray-700">Last Name</label>
                        <input type="text" id="last_name" name="last_name"
                            value="<?php echo htmlspecialchars($user['last_name']); ?>" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                    <input type="text" id="role" name="role"
                        value="<?php echo ucfirst(htmlspecialchars($user['role'])); ?>" disabled
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none bg-gray-100">
                </div>
            </div>

            <div class="mt-6">
                <button type="submit"
                    class="px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none">
                    Update Profile
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Change Password</h2>
        </div>

        <form method="POST" class="p-6">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
            <input type="hidden" name="action" value="change_password">
            <div class="space-y-4">
                <div>
                    <label for="current_password" class="block text-sm font-medium text-gray-700">Current
                        Password</label>
                    <input type="password" id="current_password" name="current_password" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label for="new_password" class="block text-sm font-medium text-gray-700">New Password</label>
                    <input type="password" id="new_password" name="new_password" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <p class="mt-1 text-sm text-gray-500">At least 6 characters long.</p>
                </div>

                <div>
                    <label for="confirm_password" class="block text-sm font-medium text-gray-700">Confirm New
                        Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <div class="mt-6">
                <button type="submit"
                    class="px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none">
                    Change Password
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Two-Factor Authentication Section -->
<div class="mt-6 bg-white rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
        <div class="flex items-center">
            <div class="bg-indigo-100 p-2 rounded-full mr-3">
                <i class="fas fa-shield-alt text-indigo-600 text-lg"></i>
            </div>
            <h2 class="text-lg font-medium text-gray-900">Two-Factor Authentication</h2>
        </div>
        <span
            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?php echo ($user['two_factor_enabled'] ?? 0) ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'; ?>">
            <?php echo ($user['two_factor_enabled'] ?? 0) ? 'Enabled' : 'Disabled'; ?>
        </span>
    </div>

    <div class="p-6">
        <div class="flex items-start justify-between">
            <div class="max-w-xl">
                <p class="text-gray-600 mb-4">
                    Add an extra layer of security to your account by enabling email-based verification. When enabled,
                    you will be required to enter a code sent to your email address each time you login.
                </p>
                <?php if ($user['two_factor_enabled'] ?? 0): ?>
                    <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-green-400"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-green-700">
                                    Your account is currently protected with Two-Factor Authentication.
                                </p>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-yellow-700">
                                    Two-Factor Authentication is currently disabled. We recommend enabling it for better
                                    security.
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($canChangeTwoFactor): ?>
            <form method="POST" class="ml-6 flex-shrink-0">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                <input type="hidden" name="action" value="toggle_2fa">
                <?php if ($user['two_factor_enabled'] ?? 0): ?>
                    <input type="hidden" name="enable_2fa" value="0">
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        Disable 2FA
                    </button>
                <?php else: ?>
                    <input type="hidden" name="enable_2fa" value="1">
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Enable 2FA
                    </button>
                <?php endif; ?>
            </form>
            <?php else: ?>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                <i class="fas fa-lock mr-1"></i>Locked by administrator
            </span>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>
