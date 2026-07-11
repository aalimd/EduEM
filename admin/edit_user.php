<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Edit User Page - Simple and reliable alternative to modal
 */

require_once '../includes/auth.php';
checkRole('admin');

require_once '../includes/audit_log.php';

$user = getCurrentUser();
$db = getDB();
$csrfToken = generateCSRFToken();
$twoFactorColumnAvailable = false;
$canChangeTwoFactorColumnAvailable = false;
if ($db) {
    try {
        $columnStmt = $db->query("SHOW COLUMNS FROM users LIKE 'two_factor_enabled'");
        $twoFactorColumnAvailable = (bool) $columnStmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log('Edit user: failed to detect two_factor_enabled column - ' . $e->getMessage());
        $twoFactorColumnAvailable = false;
    }

    try {
        if (function_exists('ensureUsersCanChangeTwoFactorColumn')) {
            $canChangeTwoFactorColumnAvailable = ensureUsersCanChangeTwoFactorColumn($db);
        } else {
            $columnStmt = $db->query("SHOW COLUMNS FROM users LIKE 'can_change_2fa'");
            $canChangeTwoFactorColumnAvailable = (bool) $columnStmt->fetch(PDO::FETCH_ASSOC);
        }
    } catch (Exception $e) {
        error_log('Edit user: failed to detect can_change_2fa column - ' . $e->getMessage());
        $canChangeTwoFactorColumnAvailable = false;
    }
}

// Get user ID from URL
$userId = (int)($_GET['id'] ?? 0);

if (!$userId) {
    header('Location: users.php');
    exit;
}

// Get user data
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$userData = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$userData) {
    $error_message = 'User not found';
} else {
    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
        // CSRF protection
        if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
            $error_message = 'Security validation failed. Please try again.';
        } else {
            try {
                switch ($_POST['action']) {
                case 'update_user':
                    $username = trim($_POST['username']);
                    $email = trim($_POST['email']);
                    $firstName = trim($_POST['first_name']);
                    $lastName = trim($_POST['last_name']);
                    $role = $_POST['role'];
                    $accountType = $_POST['account_type'] ?? ((($userData['is_shared_account'] ?? 0) ? 'shared' : 'normal'));
                    $isActive = isset($_POST['is_active']) ? 1 : 0;
                    $emailVerified = isset($_POST['email_verified']) ? 1 : 0;
                    $adminApproved = isset($_POST['admin_approved']) ? 1 : 0;
                    $twoFactorEnabled = isset($_POST['two_factor_enabled']) ? 1 : 0;
                    $canChangeEmail = isset($_POST['can_change_email']) ? 1 : 0;
                    $canChangePassword = isset($_POST['can_change_password']) ? 1 : 0;
                    $canChangeTwoFactor = isset($_POST['can_change_2fa']) ? 1 : 0;

                    // Validate input
                    if (empty($username) || empty($email)) {
                        throw new Exception('Username and email are required');
                    }

                    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        throw new Exception('Invalid email address');
                    }
                    $allowedRoles = ['student', 'instructor', 'mentor', 'supervisor', 'admin'];
                    if (!in_array($role, $allowedRoles, true)) {
                        throw new Exception('Invalid role specified');
                    }
                    $allowedAccountTypes = ['normal', 'shared'];
                    if (!in_array($accountType, $allowedAccountTypes, true)) {
                        throw new Exception('Invalid account type specified');
                    }
                    $isSharedAccount = $accountType === 'shared' ? 1 : 0;

                    // Check if username or email already exists (excluding current user)
                    $stmt = $db->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
                    $stmt->execute([$username, $email, $userId]);
                    if ($stmt->fetchColumn() !== false) {
                        throw new Exception('Username or email already exists');
                    }

                    // Update user
                    $sharedColumnAvailable = function_exists('ensureUsersSharedAccountColumn')
                        ? ensureUsersSharedAccountColumn($db)
                        : false;
                    if (!$sharedColumnAvailable && $isSharedAccount === 1) {
                        throw new Exception('Shared account type is unavailable until database migration is applied.');
                    }

                    $updateSql = "
                        UPDATE users
                        SET username = ?, email = ?, first_name = ?, last_name = ?, role = ?
                    ";
                    $updateParams = [$username, $email, $firstName, $lastName, $role];

                    if ($sharedColumnAvailable) {
                        $updateSql .= ", is_shared_account = ?";
                        $updateParams[] = $isSharedAccount;
                    }

                    if ($twoFactorColumnAvailable) {
                        $updateSql .= ", two_factor_enabled = ?";
                        $updateParams[] = $twoFactorEnabled;
                    }

                    if ($canChangeTwoFactorColumnAvailable) {
                        $updateSql .= ", can_change_2fa = ?";
                        $updateParams[] = $canChangeTwoFactor;
                    }

                    $updateSql .= ", is_active = ?, email_verified = ?, admin_approved = ?, can_change_email = ?, can_change_password = ?, updated_at = NOW() WHERE id = ?";
                    $updateParams[] = $isActive;
                    $updateParams[] = $emailVerified;
                    $updateParams[] = $adminApproved;
                    $updateParams[] = $canChangeEmail;
                    $updateParams[] = $canChangePassword;
                    $updateParams[] = $userId;

                    $stmt = $db->prepare($updateSql);
                    $stmt->execute($updateParams);

                    // Log the action
                    require_once '../includes/audit_log.php';
                    AuditLog::logUserAction('user_updated', $userId, [
                        'changes' => 'Profile information updated'
                    ]);

                    $success_message = 'User updated successfully';
                    break;

                case 'change_password':
                    $newPassword = trim($_POST['new_password']);
                    $confirmPassword = trim($_POST['confirm_password']);

                    // Validate password
                    if (empty($newPassword)) {
                        throw new Exception('New password is required');
                    }

                    if (strlen($newPassword) < 8) {
                        throw new Exception('Password must be at least 8 characters long');
                    }

                    if ($newPassword !== $confirmPassword) {
                        throw new Exception('Passwords do not match');
                    }

                    // Check password strength
                    $hasUppercase = preg_match('/[A-Z]/', $newPassword);
                    $hasLowercase = preg_match('/[a-z]/', $newPassword);
                    $hasNumbers = preg_match('/[0-9]/', $newPassword);
                    $hasSpecialChars = preg_match('/[!@#$%^&*()_+\-=\[\]{};\':"\\|,.<>\/?]/', $newPassword);

                    if (!$hasUppercase || !$hasLowercase || !$hasNumbers) {
                        throw new Exception('Password must contain at least one uppercase letter, one lowercase letter, and one number');
                    }

                    // Hash and update password (same pipeline as login / reset)
                    $hashedPassword = function_exists('hashPassword')
                        ? hashPassword($newPassword)
                        : password_hash($newPassword, PASSWORD_DEFAULT);
                    if (!is_string($hashedPassword) || $hashedPassword === '') {
                        throw new Exception('Failed to hash password');
                    }
                    $stmt = $db->prepare("UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?");
                    $stmt->execute([$hashedPassword, $userId]);

                    // Log the action
                    require_once '../includes/audit_log.php';
                    AuditLog::logUserAction('password_changed', $userId, [
                        'changed_by' => $user['id'],
                        'method' => 'admin_reset'
                    ]);

                    $success_message = 'Password changed successfully';
                    break;
            }
        } catch (Exception $e) {
            $error_message = ($e instanceof PDOException)
                ? 'Database operation failed. Please try again.'
                : $e->getMessage();
            error_log("User update error: " . $e->getMessage());
        }
        }
    }

    // Refresh user data after update
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $userData = $stmt->fetch(PDO::FETCH_ASSOC);
}

$pageTitle = 'Edit User';
require_once '../includes/header.php';
?>

<div class="max-w-2xl mx-auto px-4 py-8">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <h1 class="text-3xl font-bold text-gray-800"><?php echo $pageTitle; ?></h1>
            <a href="users.php" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
                <i class="fas fa-arrow-left mr-2"></i>Back to Users
            </a>
        </div>
        <p class="text-gray-600 mt-2">Edit user information and permissions</p>
    </div>

    <?php if (isset($success_message)): ?>
    <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-6 flex items-center">
        <i class="fas fa-check-circle mr-2"></i>
        <?php echo htmlspecialchars($success_message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
    </div>
    <?php endif; ?>

    <?php if (isset($error_message)): ?>
    <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-6 flex items-center">
        <i class="fas fa-exclamation-circle mr-2"></i>
        <?php echo htmlspecialchars($error_message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
    </div>
    <?php endif; ?>

    <?php if ($userData): ?>
    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" class="space-y-6">
            <input type="hidden" name="action" value="update_user">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Username</label>
                    <input type="text" name="username" value="<?php echo htmlspecialchars($userData['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" required
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($userData['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" required
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">First Name</label>
                    <input type="text" name="first_name" value="<?php echo htmlspecialchars($userData['first_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" required
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Last Name</label>
                    <input type="text" name="last_name" value="<?php echo htmlspecialchars($userData['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" required
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Role</label>
                <select name="role" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="student" <?php echo $userData['role'] === 'student' ? 'selected' : ''; ?>>Student</option>
                    <option value="instructor" <?php echo $userData['role'] === 'instructor' ? 'selected' : ''; ?>>Instructor</option>
                    <option value="mentor" <?php echo $userData['role'] === 'mentor' ? 'selected' : ''; ?>>Mentor</option>
                    <option value="supervisor" <?php echo $userData['role'] === 'supervisor' ? 'selected' : ''; ?>>Supervisor</option>
                    <option value="admin" <?php echo $userData['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Account Type</label>
                <select name="account_type" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="normal" <?php echo empty($userData['is_shared_account']) ? 'selected' : ''; ?>>Normal</option>
                    <option value="shared" <?php echo !empty($userData['is_shared_account']) ? 'selected' : ''; ?>>Shared</option>
                </select>
            </div>

            <div class="flex items-center space-x-6">
                <div class="flex items-center">
                    <input type="checkbox" name="is_active" id="is_active" value="1" <?php echo $userData['is_active'] ? 'checked' : ''; ?>
                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="is_active" class="ml-2 block text-sm text-gray-900">
                        Active (Can Login)
                    </label>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="email_verified" id="email_verified" value="1" <?php echo $userData['email_verified'] ? 'checked' : ''; ?>
                        class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                    <label for="email_verified" class="ml-2 block text-sm text-gray-900">
                        Email Verified
                    </label>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="admin_approved" id="admin_approved" value="1" <?php echo $userData['admin_approved'] ? 'checked' : ''; ?>
                        class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded">
                    <label for="admin_approved" class="ml-2 block text-sm text-gray-900">
                        Admin Approved
                    </label>
                </div>

                <?php if ($twoFactorColumnAvailable): ?>
                <div class="flex items-center">
                    <input type="checkbox" name="two_factor_enabled" id="two_factor_enabled" value="1" <?php echo !empty($userData['two_factor_enabled']) ? 'checked' : ''; ?>
                        class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                    <label for="two_factor_enabled" class="ml-2 block text-sm text-gray-900">
                        Two-Factor Enabled
                    </label>
                </div>
                <?php endif; ?>
            </div>

            <!-- Profile Lock Settings -->
            <div class="mt-6 pt-6 border-t border-gray-200">
                <h4 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                    <i class="fas fa-lock text-orange-500"></i>
                    Profile Lock Settings
                </h4>
                
                <div class="space-y-3">
                    <div class="flex items-center">
                        <input type="checkbox" name="can_change_email" id="can_change_email" value="1" 
                               <?php echo ($userData['can_change_email'] ?? 1) ? 'checked' : ''; ?>
                               class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                        <label for="can_change_email" class="ml-2 block text-sm text-gray-900">
                            <span class="font-medium">Allow Email Change</span>
                            <span class="text-gray-500 text-xs block">User can update their email address</span>
                        </label>
                    </div>
                    
                    <div class="flex items-center">
                        <input type="checkbox" name="can_change_password" id="can_change_password" value="1"
                               <?php echo ($userData['can_change_password'] ?? 1) ? 'checked' : ''; ?>
                               class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                        <label for="can_change_password" class="ml-2 block text-sm text-gray-900">
                            <span class="font-medium">Allow Password Change</span>
                            <span class="text-gray-500 text-xs block">User can change their password</span>
                        </label>
                    </div>

                    <?php if ($canChangeTwoFactorColumnAvailable): ?>
                    <div class="flex items-center">
                        <input type="checkbox" name="can_change_2fa" id="can_change_2fa" value="1"
                               <?php echo ($userData['can_change_2fa'] ?? 1) ? 'checked' : ''; ?>
                               class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                        <label for="can_change_2fa" class="ml-2 block text-sm text-gray-900">
                            <span class="font-medium">Allow 2FA Change</span>
                            <span class="text-gray-500 text-xs block">User can enable or disable two-factor authentication</span>
                        </label>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-6 border-t border-gray-200">
                <a href="users.php" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700">
                    Update User
                </button>
            </div>
        </form>
    </div>

    <!-- Password Change Section -->
    <div class="bg-white rounded-lg shadow mt-6 p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Change Password</h3>
        <form method="POST" class="space-y-4">
            <input type="hidden" name="action" value="change_password">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">New Password</label>
                    <input type="password" name="new_password" required
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Enter new password" minlength="8">
                    <p class="text-xs text-gray-500 mt-1">Minimum 8 characters, must include uppercase, lowercase, and number</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Confirm New Password</label>
                    <input type="password" name="confirm_password" required
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Confirm new password" minlength="8">
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md hover:bg-red-700">
                    <i class="fas fa-key mr-2"></i>Change Password
                </button>
            </div>
        </form>
    </div>

    <!-- User Information -->
    <div class="bg-white rounded-lg shadow mt-6 p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">User Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div>
                <span class="font-medium text-gray-500">User ID:</span>
                <span class="ml-2"><?php echo $userData['id']; ?></span>
            </div>
            <div>
                <span class="font-medium text-gray-500">Created:</span>
                <span class="ml-2"><?php echo date('M j, Y H:i', strtotime($userData['created_at'])); ?></span>
            </div>
            <div>
                <span class="font-medium text-gray-500">Last Updated:</span>
                <span class="ml-2"><?php echo $userData['updated_at'] ? date('M j, Y H:i', strtotime($userData['updated_at'])) : 'Never'; ?></span>
            </div>
            <div>
                <span class="font-medium text-gray-500">Email Verified:</span>
                <span class="ml-2"><?php echo $userData['email_verified'] ? '<i class="fas fa-check text-green-500"></i> Yes' : '<i class="fas fa-times text-red-500"></i> No'; ?></span>
            </div>
            <div>
                <span class="font-medium text-gray-500">Admin Approved:</span>
                <span class="ml-2"><?php echo $userData['admin_approved'] ? '<i class="fas fa-check text-green-500"></i> Yes' : '<i class="fas fa-times text-red-500"></i> No'; ?></span>
            </div>
        </div>
    </div>

    <?php else: ?>
    <div class="bg-red-50 text-red-700 p-4 rounded-lg">
        <i class="fas fa-exclamation-circle mr-2"></i>
        User not found or access denied.
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
