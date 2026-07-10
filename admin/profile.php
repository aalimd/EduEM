<?php
require_once '../includes/auth.php';
require_once '../includes/two_factor.php';
require_once '../includes/validation.php';
checkRole('admin');

$pageTitle = 'My Profile';

$user = getCurrentUser();
$twoFactorEnabled = false;
$canChangeTwoFactor = true;
$success = null;
$error = null;

// Get full user information BEFORE any HTML output (so redirects work).
try {
    $db = getDB();
    $stmt = $db->prepare("SELECT id, username, email, first_name, last_name, role, two_factor_enabled FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $fetchedUser = $stmt->fetch();

    // SAFEGUARD: Only overwrite if fetch succeeded
    if ($fetchedUser) {
        $user = $fetchedUser;
        $twoFactorEnabled = (int) ($user['two_factor_enabled'] ?? 0) === 1;
        $canChangeTwoFactor = TwoFactorAuth::canUserChangePreference($db, (int) $_SESSION['user_id']);
        // Auto-repair session if email is missing
        if (!isset($_SESSION['email']) && !empty($user['email'])) {
            $_SESSION['email'] = $user['email'];
        }
    } else {
        // Fetch failed, fall back to session user (which might have email now)
        // If not, at least we don't lose the other data
        $user = getCurrentUser();
        error_log("Admin Profile: DB Fetch failed for user " . $_SESSION['user_id']);
    }
} catch (PDOException $e) {
    $error = "Error loading profile information.";
}

// Handle form submissions before header.php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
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
                    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
                        $error = 'Security check failed. Please try again.';
                    } elseif (!$canChangeTwoFactor) {
                        $error = 'Two-Factor Authentication changes are locked by administrator.';
                    } else {
                        $enable = isset($_POST['two_factor_enabled']) && $_POST['two_factor_enabled'] === '1';
                        if (TwoFactorAuth::setEnabled($db, $_SESSION['user_id'], $enable)) {
                            $twoFactorEnabled = $enable;
                            $success = $enable ? 'Two-Factor Authentication has been enabled.' : 'Two-Factor Authentication has been disabled.';
                        } else {
                            $error = 'Failed to update Two-Factor Authentication setting.';
                        }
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

<!-- Two-Factor Authentication Card -->
<div class="mt-6 bg-white rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-medium text-gray-900">
            <i class="fas fa-shield-alt text-indigo-500 mr-2"></i>Two-Factor Authentication
        </h2>
    </div>
    <div class="p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div
                    class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center <?php echo $twoFactorEnabled ? 'bg-green-100' : 'bg-indigo-100'; ?>">
                    <i
                        class="fas fa-shield-alt text-lg <?php echo $twoFactorEnabled ? 'text-green-600' : 'text-indigo-600'; ?>"></i>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-900">Email Verification Code</h3>
                    <p class="text-sm text-gray-500 mt-0.5">
                        <?php echo $twoFactorEnabled
                            ? '<span class="text-green-600 font-medium"><i class="fas fa-check-circle mr-1"></i>Enabled</span> — a code is sent to your email on each login'
                            : 'Add an extra layer of security by requiring an email code on login'; ?>
                    </p>
                </div>
            </div>
            <?php if ($canChangeTwoFactor): ?>
            <form method="POST" class="ml-4 flex-shrink-0">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                <input type="hidden" name="action" value="toggle_2fa">
                <input type="hidden" name="two_factor_enabled" value="<?php echo $twoFactorEnabled ? '0' : '1'; ?>">
                <button type="submit" class="px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white <?php echo $twoFactorEnabled
                    ? 'bg-gray-500 hover:bg-gray-600'
                    : 'bg-indigo-600 hover:bg-indigo-700'; ?> focus:outline-none transition-colors">
                    <i class="fas <?php echo $twoFactorEnabled ? 'fa-toggle-off' : 'fa-toggle-on'; ?> mr-1"></i>
                    <?php echo $twoFactorEnabled ? 'Disable 2FA' : 'Enable 2FA'; ?>
                </button>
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
