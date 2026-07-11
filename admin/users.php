<?php
/**
 * Admin User Management
 * Complete user administration interface
 */

require_once '../bootstrap.php';
checkRole('admin');

require_once '../includes/audit_log.php';
require_once '../includes/two_factor.php';

$pageTitle = 'User Management';
require_once '../includes/header.php';

$user = getCurrentUser();
$db = getDB();
$twoFactorMode = TwoFactorAuth::getGlobalMode();
$normalizeUserIds = static function ($values) {
    $ids = array_map('intval', is_array($values) ? $values : []);
    $ids = array_values(array_filter(array_unique($ids), static function ($id) {
        return $id > 0;
    }));
    return $ids;
};

// Handle form submissions
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error_message = 'Security validation failed. Please refresh the page and try again.';
    } else {
        try {
            switch ($_POST['action']) {
                case 'create_user':
                    // Create new user
                    $username = trim($_POST['username']);
                    $email = trim($_POST['email']);
                    $firstName = trim($_POST['first_name']);
                    $lastName = trim($_POST['last_name']);
                    $role = $_POST['role'];
                    $accountType = $_POST['account_type'] ?? 'normal';
                    $password = $_POST['password'];

                    // Validate role against whitelist
                    $allowedRoles = ['student', 'instructor', 'mentor', 'supervisor', 'admin'];
                    if (!in_array($role, $allowedRoles, true)) {
                        throw new Exception('Invalid role specified');
                    }
                    $allowedAccountTypes = ['normal', 'shared'];
                    if (!in_array($accountType, $allowedAccountTypes, true)) {
                        throw new Exception('Invalid account type specified');
                    }
                    $isSharedAccount = $accountType === 'shared' ? 1 : 0;

                    // Validate input
                    if (empty($username) || empty($email) || empty($password)) {
                        throw new Exception('All fields are required');
                    }

                    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        throw new Exception('Invalid email address');
                    }

                    if (strlen($password) < 6) {
                        throw new Exception('Password must be at least 6 characters');
                    }

                    // Check if username or email already exists
                    $stmt = $db->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
                    $stmt->execute([$username, $email]);
                    if ($stmt->fetchColumn() !== false) {
                        throw new Exception('Username or email already exists');
                    }

                    // Create user (same hash pipeline as login / reset)
                    $hashedPassword = function_exists('hashPassword')
                        ? hashPassword($password)
                        : password_hash($password, PASSWORD_DEFAULT);
                    $sharedColumnAvailable = function_exists('ensureUsersSharedAccountColumn')
                        ? ensureUsersSharedAccountColumn($db)
                        : false;
                    if (!$sharedColumnAvailable && $isSharedAccount === 1) {
                        throw new Exception('Shared account type is unavailable until database migration is applied.');
                    }
                    if ($sharedColumnAvailable) {
                        $stmt = $db->prepare("
                        INSERT INTO users (username, email, password, first_name, last_name, role, is_shared_account, is_active, email_verified, admin_approved, created_at)
                        VALUES (?, ?, ?, ?, ?, ?, ?, 1, 1, 1, NOW())
                    ");
                        $stmt->execute([$username, $email, $hashedPassword, $firstName, $lastName, $role, $isSharedAccount]);
                    } else {
                        $stmt = $db->prepare("
                        INSERT INTO users (username, email, password, first_name, last_name, role, is_active, email_verified, admin_approved, created_at)
                        VALUES (?, ?, ?, ?, ?, ?, 1, 1, 1, NOW())
                    ");
                        $stmt->execute([$username, $email, $hashedPassword, $firstName, $lastName, $role]);
                    }

                    $newUserId = $db->lastInsertId();

                    // Log the action
                    require_once '../includes/audit_log.php';
                    AuditLog::logUserAction('user_created', $newUserId, [
                        'username' => $username,
                        'email' => $email,
                        'role' => $role,
                        'account_type' => $accountType
                    ]);

                    $success_message = 'User created successfully';
                    break;

                case 'change_password':
                    $userId = (int) $_POST['user_id'];
                    $newPassword = trim($_POST['password']);
                    $confirmPassword = trim($_POST['confirm_password']);
                    if ($userId <= 0) {
                        throw new Exception('Invalid user ID');
                    }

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

                    if (!$hasUppercase || !$hasLowercase || !$hasNumbers) {
                        throw new Exception('Password must contain at least one uppercase letter, one lowercase letter, and one number');
                    }

                    // Hash and update password (Argon2id when available — login accepts all algos)
                    $hashedPassword = function_exists('hashPassword')
                        ? hashPassword($newPassword)
                        : password_hash($newPassword, PASSWORD_DEFAULT);
                    if (!is_string($hashedPassword) || $hashedPassword === '') {
                        throw new Exception('Failed to hash password');
                    }
                    $stmt = $db->prepare("UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?");
                    $stmt->execute([$hashedPassword, $userId]);
                    if ($stmt->rowCount() <= 0) {
                        throw new Exception('User not found or password unchanged');
                    }

                    // Log the action
                    require_once '../includes/audit_log.php';
                    AuditLog::logUserAction('password_changed', $userId, [
                        'changed_by' => $user['id'],
                        'method' => 'admin_reset'
                    ]);

                    $success_message = 'Password changed successfully for user ID: ' . $userId;
                    break;

                case 'update_user':
                    $userId = (int) $_POST['user_id'];
                    $username = trim($_POST['username']);
                    $email = trim($_POST['email']);
                    $firstName = trim($_POST['first_name']);
                    $lastName = trim($_POST['last_name']);
                    $role = $_POST['role'];
                    $isActive = isset($_POST['is_active']) ? 1 : 0;
                    if ($userId <= 0) {
                        throw new Exception('Invalid user ID');
                    }
                    $allowedRoles = ['student', 'instructor', 'mentor', 'supervisor', 'admin'];
                    if (!in_array($role, $allowedRoles, true)) {
                        throw new Exception('Invalid role specified');
                    }
                    if ($username === '' || $email === '') {
                        throw new Exception('Username and email are required');
                    }
                    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        throw new Exception('Invalid email address');
                    }

                    // Get old user data for audit log
                    $stmt = $db->prepare("SELECT username, email, first_name, last_name, role FROM users WHERE id = ?");
                    $stmt->execute([$userId]);
                    $oldUser = $stmt->fetch(PDO::FETCH_ASSOC);
                    if (!$oldUser) {
                        throw new Exception('User not found');
                    }

                    // Check if username/email is already used by another user
                    $stmt = $db->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
                    $stmt->execute([$username, $email, $userId]);
                    if ($stmt->fetch(PDO::FETCH_ASSOC)) {
                        throw new Exception('Username or email already exists');
                    }

                    // Update user
                    $stmt = $db->prepare("
                    UPDATE users
                    SET username = ?, email = ?, first_name = ?, last_name = ?, role = ?, is_active = ?, updated_at = NOW()
                    WHERE id = ?
                ");
                    $stmt->execute([$username, $email, $firstName, $lastName, $role, $isActive, $userId]);

                    // Log the action
                    AuditLog::logUserAction('user_updated', $userId, [
                        'changes' => 'Profile information updated'
                    ], $oldUser, [
                        'username' => $username,
                        'email' => $email,
                        'first_name' => $firstName,
                        'last_name' => $lastName,
                        'role' => $role
                    ]);

                    $success_message = 'User updated successfully';
                    break;

                case 'delete_user':
                    $userId = (int) $_POST['user_id'];
                    if ($userId <= 0) {
                        throw new Exception('Invalid user ID');
                    }

                    // Don't allow deleting yourself
                    if ($userId === $user['id']) {
                        throw new Exception('Cannot delete your own account');
                    }

                    // Get user data for audit log
                    $stmt = $db->prepare("SELECT username, email, role FROM users WHERE id = ?");
                    $stmt->execute([$userId]);
                    $userData = $stmt->fetch(PDO::FETCH_ASSOC);
                    if (!$userData) {
                        throw new Exception('User not found');
                    }

                    // Delete user
                    $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
                    $stmt->execute([$userId]);

                    // Log the action
                    AuditLog::logUserAction('user_deleted', $userId, [
                        'username' => $userData['username'],
                        'email' => $userData['email'],
                        'role' => $userData['role']
                    ]);

                    $success_message = 'User deleted successfully';
                    break;

                case 'bulk_activate':
                    $userIds = $normalizeUserIds($_POST['user_ids'] ?? []);
                    if (!empty($userIds)) {
                        $placeholders = str_repeat('?,', count($userIds) - 1) . '?';
                        $stmt = $db->prepare("UPDATE users SET is_active = 1 WHERE id IN ($placeholders)");
                        $stmt->execute($userIds);

                        AuditLog::logSystemAction('bulk_user_activation', $user['id'], [
                            'count' => count($userIds),
                            'user_ids' => $userIds
                        ]);

                        $success_message = count($userIds) . ' users activated successfully';
                    } else {
                        throw new Exception('No valid users selected');
                    }
                    break;

                case 'bulk_deactivate':
                    $userIds = $normalizeUserIds($_POST['user_ids'] ?? []);
                    if (!empty($userIds)) {
                        // Don't allow deactivating yourself
                        $userIds = array_values(array_filter($userIds, function ($id) use ($user) {
                            return (int) $id !== (int) $user['id'];
                        }));

                        if (!empty($userIds)) {
                            $placeholders = str_repeat('?,', count($userIds) - 1) . '?';
                            $stmt = $db->prepare("UPDATE users SET is_active = 0 WHERE id IN ($placeholders)");
                            $stmt->execute($userIds);

                            AuditLog::logSystemAction('bulk_user_deactivation', $user['id'], [
                                'count' => count($userIds),
                                'user_ids' => $userIds
                            ]);

                            $success_message = count($userIds) . ' users deactivated successfully';
                        } else {
                            throw new Exception('Cannot deactivate your own account');
                        }
                    } else {
                        throw new Exception('No valid users selected');
                    }
                    break;

                case 'set_two_factor_mode':
                    $requestedMode = strtolower(trim((string) ($_POST['two_factor_mode'] ?? TwoFactorAuth::MODE_PER_USER)));
                    $allowedModes = [TwoFactorAuth::MODE_PER_USER, TwoFactorAuth::MODE_ALL_ON, TwoFactorAuth::MODE_ALL_OFF];
                    if (!in_array($requestedMode, $allowedModes, true)) {
                        throw new Exception('Invalid 2FA mode selected.');
                    }

                    if (!TwoFactorAuth::setGlobalMode($requestedMode)) {
                        throw new Exception('Unable to update global 2FA mode.');
                    }

                    $twoFactorMode = $requestedMode;
                    AuditLog::logSystemAction('two_factor_mode_updated', $user['id'], [
                        'mode' => $requestedMode
                    ]);
                    $success_message = 'Global 2FA mode updated successfully.';
                    break;

                case 'set_user_2fa':
                    $targetUserId = (int) ($_POST['user_id'] ?? 0);
                    $targetValue = (string) ($_POST['two_factor_enabled'] ?? '');
                    if ($targetUserId <= 0 || !in_array($targetValue, ['0', '1'], true)) {
                        throw new Exception('Invalid user or 2FA value.');
                    }

                    $stmt = $db->prepare("SELECT id, username FROM users WHERE id = ? LIMIT 1");
                    $stmt->execute([$targetUserId]);
                    $targetUser = $stmt->fetch(PDO::FETCH_ASSOC);
                    if (!$targetUser) {
                        throw new Exception('User not found.');
                    }

                    $enableTwoFactor = $targetValue === '1';
                    if (!TwoFactorAuth::setEnabled($db, $targetUserId, $enableTwoFactor)) {
                        throw new Exception('Unable to update user 2FA setting.');
                    }

                    AuditLog::logUserAction(
                        $enableTwoFactor ? 'user_two_factor_enabled' : 'user_two_factor_disabled',
                        $targetUserId,
                        [
                            'target_username' => $targetUser['username'],
                            'updated_by' => $user['id']
                        ]
                    );

                    $success_message = '2FA ' . ($enableTwoFactor ? 'enabled' : 'disabled') . ' for user ' . $targetUser['username'] . '.';
                    break;

                case 'reset_enrollment':
                    require_once '../includes/progress_service.php';
                    $progressService = new ProgressService($db);

                    $targetUserId = (int) $_POST['user_id'];
                    $courseId = (int) $_POST['course_id'];

                    if (!$targetUserId || !$courseId) {
                        throw new Exception('Invalid user or course ID');
                    }

                    $result = $progressService->resetEnrollment($targetUserId, $courseId);

                    if ($result['success']) {
                        $success_message = 'Enrollment reset successfully.';
                    } else {
                        throw new Exception($result['message']);
                    }
                    break;

                case 'reset_all_enrollments':
                    require_once '../includes/progress_service.php';
                    $progressService = new ProgressService($db);
                    $targetUserId = (int) $_POST['user_id'];

                    if (!$targetUserId) {
                        throw new Exception('Invalid user ID');
                    }

                    // Get all enrollments
                    $enrollments = $progressService->getAllProgress($targetUserId);
                    $count = 0;
                    $failed = 0;

                    foreach ($enrollments as $enr) {
                        $result = $progressService->resetEnrollment($targetUserId, (int) $enr['course_id']);
                        if (!empty($result['success'])) {
                            $count++;
                        } else {
                            $failed++;
                        }
                    }

                    $success_message = "Enrollments reset: {$count} successful";
                    if ($failed > 0) {
                        $success_message .= ", {$failed} failed";
                    }
                    break;
            }
        } catch (Exception $e) {
            $error_message = ($e instanceof PDOException)
                ? 'Database operation failed. Please try again.'
                : $e->getMessage();
            error_log("User management error: " . $e->getMessage());
        }
    }
}

$twoFactorMode = TwoFactorAuth::getGlobalMode();

// Get filter parameters
$search = $_GET['search'] ?? '';
$roleFilter = $_GET['role'] ?? '';
$statusFilter = $_GET['status'] ?? '';
$page = (int) ($_GET['page'] ?? 1);
$page = max(1, $page);
$limit = 20;
$offset = ($page - 1) * $limit;

// Build query
$query = "SELECT SQL_CALC_FOUND_ROWS * FROM users WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (username LIKE ? OR email LIKE ? OR CONCAT(first_name, ' ', last_name) LIKE ?)";
    $searchParam = "%$search%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $params[] = $searchParam;
}

if (!empty($roleFilter)) {
    $query .= " AND role = ?";
    $params[] = $roleFilter;
}

if ($statusFilter !== '') {
    $query .= " AND is_active = ?";
    $params[] = (int) $statusFilter;
}

$query .= " ORDER BY created_at DESC LIMIT ? OFFSET ?";
$params[] = $limit;
$params[] = $offset;

// Get users
$stmt = $db->prepare($query);
$stmt->execute($params);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get total count
$stmt = $db->query("SELECT FOUND_ROWS() as total");
$totalUsers = (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['total'] ?? null);
$totalPages = ceil($totalUsers / $limit);

// Get user statistics
$stmt = $db->query("
    SELECT
        COUNT(*) as total,
        SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active,
        SUM(CASE WHEN role = 'student' THEN 1 ELSE 0 END) as students,
        SUM(CASE WHEN role = 'instructor' THEN 1 ELSE 0 END) as instructors,
        SUM(CASE WHEN role = 'mentor' THEN 1 ELSE 0 END) as mentors,
        SUM(CASE WHEN role = 'supervisor' THEN 1 ELSE 0 END) as supervisors,
        SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) as admins
    FROM users
");
$stats = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800"><?php echo $pageTitle; ?></h1>
        <p class="text-gray-600 mt-2">Manage users, roles, and permissions</p>
    </div>

    <?php if ($success_message): ?>
        <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-6 flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            <?php echo htmlspecialchars($success_message); ?>
        </div>
    <?php endif; ?>

    <?php if ($error_message): ?>
        <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-6 flex items-center">
            <i class="fas fa-exclamation-circle mr-2"></i>
            <?php echo htmlspecialchars($error_message); ?>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Two-Factor Authentication Control</h2>
            <p class="text-sm text-gray-500 mt-1">Set global 2FA behavior for all logins, then use per-user toggles when mode is set to per-user.</p>
        </div>
        <div class="px-6 py-4">
            <form method="POST" class="flex flex-wrap items-end gap-3">
                <input type="hidden" name="action" value="set_two_factor_mode">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                <div>
                    <label for="two_factor_mode" class="block text-sm font-medium text-gray-700 mb-1">Global 2FA Mode</label>
                    <select id="two_factor_mode" name="two_factor_mode"
                        class="px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="<?php echo TwoFactorAuth::MODE_PER_USER; ?>" <?php echo $twoFactorMode === TwoFactorAuth::MODE_PER_USER ? 'selected' : ''; ?>>Per-user control</option>
                        <option value="<?php echo TwoFactorAuth::MODE_ALL_ON; ?>" <?php echo $twoFactorMode === TwoFactorAuth::MODE_ALL_ON ? 'selected' : ''; ?>>Force ON for all users</option>
                        <option value="<?php echo TwoFactorAuth::MODE_ALL_OFF; ?>" <?php echo $twoFactorMode === TwoFactorAuth::MODE_ALL_OFF ? 'selected' : ''; ?>>Force OFF for all users</option>
                    </select>
                </div>
                <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700">
                    Save 2FA Mode
                </button>
            </form>
            <?php if ($twoFactorMode !== TwoFactorAuth::MODE_PER_USER): ?>
                <p class="mt-3 text-sm text-amber-700 bg-amber-50 border border-amber-200 rounded-md px-3 py-2">
                    Global override is active. Per-user 2FA toggles are stored but currently overridden by global mode.
                </p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                    <i class="fas fa-users text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Users</p>
                    <p class="text-2xl font-bold"><?php echo number_format($stats['total']); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                    <i class="fas fa-user-check text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Active Users</p>
                    <p class="text-2xl font-bold"><?php echo number_format($stats['active']); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                    <i class="fas fa-graduation-cap text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Students</p>
                    <p class="text-2xl font-bold"><?php echo number_format($stats['students']); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-orange-100 text-orange-600 mr-4">
                    <i class="fas fa-chalkboard-teacher text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Instructors</p>
                    <p class="text-2xl font-bold"><?php echo number_format($stats['instructors']); ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Actions -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <h2 class="text-lg font-medium text-gray-900">Users</h2>

                <div class="flex items-center gap-4">
                    <!-- Search -->
                    <form method="GET" class="flex items-center">
                        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                            placeholder="Search users..."
                            class="px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <input type="hidden" name="role" value="<?php echo htmlspecialchars($roleFilter); ?>">
                        <input type="hidden" name="status" value="<?php echo htmlspecialchars($statusFilter); ?>">
                        <button type="submit"
                            class="ml-2 px-4 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700">
                            <i class="fas fa-search mr-1"></i>Search
                        </button>
                    </form>

                    <!-- Create User Button -->
                    <button onclick="showCreateUserModal()"
                        class="px-4 py-2 bg-green-600 text-white rounded-md text-sm font-medium hover:bg-green-700">
                        <i class="fas fa-plus mr-1"></i>Add User
                    </button>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex flex-wrap items-center gap-4">
                <div class="flex items-center gap-2">
                    <label class="text-sm font-medium text-gray-700">Role:</label>
                    <select id="role-filter" class="px-3 py-1 border border-gray-300 rounded-md text-sm">
                        <option value="">All Roles</option>
                        <option value="student" <?php echo $roleFilter === 'student' ? 'selected' : ''; ?>>Student
                        </option>
                        <option value="instructor" <?php echo $roleFilter === 'instructor' ? 'selected' : ''; ?>>
                            Instructor</option>
                        <option value="mentor" <?php echo $roleFilter === 'mentor' ? 'selected' : ''; ?>>Mentor</option>
                        <option value="supervisor" <?php echo $roleFilter === 'supervisor' ? 'selected' : ''; ?>>
                            Supervisor</option>
                        <option value="admin" <?php echo $roleFilter === 'admin' ? 'selected' : ''; ?>>Admin</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <label class="text-sm font-medium text-gray-700">Status:</label>
                    <select id="status-filter" class="px-3 py-1 border border-gray-300 rounded-md text-sm">
                        <option value="">All Status</option>
                        <option value="1" <?php echo $statusFilter === '1' ? 'selected' : ''; ?>>Active</option>
                        <option value="0" <?php echo $statusFilter === '0' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>

                <button id="apply-filters"
                    class="px-3 py-1 bg-blue-600 text-white rounded-md text-sm hover:bg-blue-700">
                    Apply Filters
                </button>

                <?php if ($search || $roleFilter || $statusFilter): ?>
                    <a href="<?php echo basename($_SERVER['PHP_SELF']); ?>"
                        class="px-3 py-1 text-blue-600 hover:text-blue-800 text-sm">
                        <i class="fas fa-times mr-1"></i>Clear Filters
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-700">
                    Showing <?php echo ($offset + 1) . '-' . min($offset + $limit, $totalUsers); ?> of
                    <?php echo $totalUsers; ?> users
                </span>

                <!-- Bulk Actions -->
                <div class="flex items-center gap-2" id="bulk-actions" style="display: none;">
                    <button onclick="bulkAction('activate')"
                        class="px-3 py-1 bg-green-600 text-white rounded text-sm hover:bg-green-700">
                        Activate Selected
                    </button>
                    <button onclick="bulkAction('deactivate')"
                        class="px-3 py-1 bg-red-600 text-white rounded text-sm hover:bg-red-700">
                        Deactivate Selected
                    </button>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <input type="checkbox" id="select-all" class="rounded border-gray-300">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            2FA</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Joined</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($users as $userData): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="checkbox" class="user-checkbox rounded border-gray-300"
                                    value="<?php echo $userData['id']; ?>">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                                            <span class="text-sm font-medium text-gray-700">
                                                <?php echo strtoupper(substr($userData['first_name'], 0, 1) . substr($userData['last_name'], 0, 1)); ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            <?php echo htmlspecialchars($userData['first_name'] . ' ' . $userData['last_name']); ?>
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            <?php echo htmlspecialchars($userData['username']); ?> •
                                            <?php echo htmlspecialchars($userData['email']); ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                <?php
                                $roleColors = [
                                    'admin' => 'bg-red-100 text-red-800',
                                    'supervisor' => 'bg-purple-100 text-purple-800',
                                    'instructor' => 'bg-blue-100 text-blue-800',
                                    'mentor' => 'bg-green-100 text-green-800',
                                    'student' => 'bg-gray-100 text-gray-800'
                                ];
                                echo $roleColors[$userData['role']] ?? 'bg-gray-100 text-gray-800';
                                ?>">
                                    <?php echo ucfirst(htmlspecialchars($userData['role'])); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                <?php echo $userData['is_active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                    <i class="fas fa-<?php echo $userData['is_active'] ? 'check' : 'times'; ?> mr-1"></i>
                                    <?php echo $userData['is_active'] ? 'Active' : 'Inactive'; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php $user2faEnabled = !empty($userData['two_factor_enabled']); ?>
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $user2faEnabled ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700'; ?>">
                                    <i class="fas fa-shield-alt mr-1"></i>
                                    <?php echo $user2faEnabled ? 'Enabled' : 'Disabled'; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo date('M j, Y', strtotime($userData['created_at'])); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="edit_user.php?id=<?php echo $userData['id']; ?>"
                                        class="text-blue-600 hover:text-blue-900" title="Edit User">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button
                                        onclick="showPasswordChangeModal(<?php echo $userData['id']; ?>, '<?php echo htmlspecialchars($userData['username']); ?>')"
                                        class="text-purple-600 hover:text-purple-900" title="Change Password">
                                        <i class="fas fa-key"></i>
                                    </button>
                                    <form method="POST" class="inline">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                                        <input type="hidden" name="action" value="set_user_2fa">
                                        <input type="hidden" name="user_id" value="<?php echo (int) $userData['id']; ?>">
                                        <input type="hidden" name="two_factor_enabled" value="<?php echo !empty($userData['two_factor_enabled']) ? '0' : '1'; ?>">
                                        <button type="submit"
                                            class="<?php echo !empty($userData['two_factor_enabled']) ? 'text-orange-600 hover:text-orange-900' : 'text-emerald-600 hover:text-emerald-900'; ?>"
                                            title="<?php echo !empty($userData['two_factor_enabled']) ? 'Disable 2FA' : 'Enable 2FA'; ?>">
                                            <i class="fas fa-shield-alt"></i>
                                        </button>
                                    </form>
                                    <?php if ($userData['id'] !== $user['id']): ?>
                                        <button
                                            onclick="deleteUser(<?php echo $userData['id']; ?>, '<?php echo htmlspecialchars($userData['username']); ?>')"
                                            class="text-red-600 hover:text-red-900" title="Delete User">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    <?php endif; ?>
                                    <button
                                        onclick="showEnrollmentsModal(<?php echo $userData['id']; ?>, '<?php echo htmlspecialchars($userData['username']); ?>')"
                                        class="text-green-600 hover:text-green-900" title="Manage Enrollments">
                                        <i class="fas fa-book-open"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-700">
                        Page <?php echo $page; ?> of <?php echo $totalPages; ?>
                    </div>
                    <div class="flex items-center gap-2">
                        <?php if ($page > 1): ?>
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>"
                                class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">
                                Previous
                            </a>
                        <?php endif; ?>

                        <?php if ($page < $totalPages): ?>
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>"
                                class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">
                                Next
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Create User Modal -->
<div id="createUserModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Create New User</h3>
            <form method="POST" class="space-y-4">
                <input type="hidden" name="action" value="create_user">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">

                <div>
                    <label class="block text-sm font-medium text-gray-700">Username</label>
                    <input type="text" name="username" required
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" required
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">First Name</label>
                        <input type="text" name="first_name" required
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Last Name</label>
                        <input type="text" name="last_name" required
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Role</label>
                    <select name="role" required
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="student">Student</option>
                        <option value="instructor">Instructor</option>
                        <option value="mentor">Mentor</option>
                        <option value="supervisor">Supervisor</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Account Type</label>
                    <select name="account_type"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="normal" selected>Normal</option>
                        <option value="shared">Shared</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" name="password" required minlength="6"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <button type="button" onclick="hideCreateUserModal()"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700">
                        Create User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Modal functions
        function showCreateUserModal() {
            document.getElementById('createUserModal').classList.remove('hidden');
        }

        function hideCreateUserModal() {
            document.getElementById('createUserModal').classList.add('hidden');
        }

        // Make functions globally available
        window.showCreateUserModal = showCreateUserModal;
        window.hideCreateUserModal = hideCreateUserModal;

        // Filter functionality
        document.getElementById('apply-filters').addEventListener('click', function () {
            const roleFilter = document.getElementById('role-filter').value;
            const statusFilter = document.getElementById('status-filter').value;
            const searchValue = document.querySelector('input[name="search"]').value;

            // Build URL with parameters
            const params = new URLSearchParams();
            if (searchValue) params.append('search', searchValue);
            if (roleFilter) params.append('role', roleFilter);
            if (statusFilter) params.append('status', statusFilter);

            // Navigate to the filtered URL
            window.location.href = window.location.pathname + (params.toString() ? '?' + params.toString() : '');
        });

        // Bulk actions
        document.getElementById('select-all').addEventListener('change', function () {
            const checkboxes = document.querySelectorAll('.user-checkbox');
            checkboxes.forEach(cb => cb.checked = this.checked);

            updateBulkActions();
        });

        document.addEventListener('change', function (e) {
            if (e.target.classList.contains('user-checkbox')) {
                updateBulkActions();
            }
        });

        function updateBulkActions() {
            const checkedBoxes = document.querySelectorAll('.user-checkbox:checked');
            const bulkActions = document.getElementById('bulk-actions');
            if (bulkActions) {
                bulkActions.style.display = checkedBoxes.length > 0 ? 'flex' : 'none';
            }
        }

        // Password change modal functions
        window.showPasswordChangeModal = function (userId, username) {
            document.getElementById('password-change-user-id').value = userId;
            document.getElementById('password-change-username').textContent = 'User: ' + username;
            document.getElementById('passwordChangeModal').classList.remove('hidden');

            // Clear form
            document.getElementById('new_password').value = '';
            document.getElementById('confirm_password').value = '';

            // Focus on password field
            setTimeout(() => document.getElementById('new_password').focus(), 100);
        };

        window.hidePasswordChangeModal = function () {
            document.getElementById('passwordChangeModal').classList.add('hidden');
        };

        // Make functions globally available
        window.updateBulkActions = updateBulkActions;
        window.bulkAction = function (action) {
            const checkedBoxes = document.querySelectorAll('.user-checkbox:checked');
            if (checkedBoxes.length === 0) return;

            if (!confirm(`Are you sure you want to ${action} ${checkedBoxes.length} users?`)) return;

            const form = document.createElement('form');
            form.method = 'POST';
            const csrfToken = document.querySelector('input[name="csrf_token"]')?.value || '';
            form.innerHTML = '<input type="hidden" name="csrf_token" value="' + csrfToken + '">' +
                '<input type="hidden" name="action" value="bulk_' + action + '">';

            checkedBoxes.forEach(cb => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'user_ids[]';
                input.value = cb.value;
                form.appendChild(input);
            });

            document.body.appendChild(form);
            form.submit();
        };

        // Delete user function
        window.deleteUser = function (userId, username) {
            if (confirm(`Are you sure you want to delete user "${username}"? This action cannot be undone.`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                const csrfToken = document.querySelector('input[name="csrf_token"]')?.value || '';
                form.innerHTML = `
                <input type="hidden" name="csrf_token" value="${csrfToken}">
                <input type="hidden" name="action" value="delete_user">
                <input type="hidden" name="user_id" value="${userId}">
            `;
                document.body.appendChild(form);
                form.submit();
            }
        };

        // Close modals when clicking outside (on backdrop)
        document.addEventListener('click', function (e) {
            // Close create user modal when clicking backdrop
            const createModal = document.getElementById('createUserModal');
            if (createModal && !createModal.classList.contains('hidden')) {
                if (e.target === createModal) {
                    hideCreateUserModal();
                }
            }

            // Close password change modal when clicking backdrop
            const passwordModal = document.getElementById('passwordChangeModal');
            if (passwordModal && !passwordModal.classList.contains('hidden')) {
                if (e.target === passwordModal) {
                    hidePasswordChangeModal();
                }
            }

            // Close enrollments modal when clicking backdrop
            const enrollmentsModal = document.getElementById('enrollmentsModal');
            if (enrollmentsModal && !enrollmentsModal.classList.contains('hidden')) {
                if (e.target === enrollmentsModal) {
                    hideEnrollmentsModal();
                }
            }
        });

        // Enrollments Modal Logic
        window.showEnrollmentsModal = function (userId, username) {
            document.getElementById('enrollment-username').textContent = 'User: ' + username;
            document.getElementById('reset-all-user-id').value = userId;
            document.getElementById('enrollmentsModal').classList.remove('hidden');

            const listContainer = document.getElementById('enrollments-list');
            listContainer.innerHTML = '<div class="text-center py-4 text-gray-500"><i class="fas fa-spinner fa-spin mr-2"></i> Loading courses...</div>';

            // Fetch Enrollments
            fetch(`get_user_enrollments.php?user_id=${userId}`)
                .then(response => response.json())
                .then(data => {
                    listContainer.innerHTML = '';
                    if (data.length === 0) {
                        listContainer.innerHTML = '<div class="text-center py-4 text-gray-500">No active enrollments found.</div>';
                        return;
                    }

                    data.forEach(course => {
                        const item = document.createElement('div');
                        item.className = 'flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200';

                        // Status badge color
                        const statusColor = course.status === 'completed' ? 'bg-green-100 text-green-800' :
                            (course.status === 'in_progress' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800');

                        const csrfToken = document.querySelector('input[name="csrf_token"]')?.value || '';

                        item.innerHTML = `
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">${course.title}</h4>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium ${statusColor}">
                                        ${course.status.charAt(0).toUpperCase() + course.status.slice(1)}
                                    </span>
                                    <span class="text-xs text-gray-500">Progress: ${course.progress}%</span>
                                </div>
                            </div>
                            <div>
                                <form method="POST" class="inline">
                                    <input type="hidden" name="csrf_token" value="${csrfToken}">
                                    <input type="hidden" name="action" value="reset_enrollment">
                                    <input type="hidden" name="user_id" value="${userId}">
                                    <input type="hidden" name="course_id" value="${course.course_id}">
                                    <button type="button" 
                                        class="reset-single-btn text-red-600 hover:text-red-900 text-sm font-medium px-2 py-1 rounded hover:bg-red-50 transition-colors" 
                                        title="Reset & Unenroll"
                                        data-title="${course.title.replace(/"/g, '&quot;')}">
                                        <i class="fas fa-undo-alt mr-1"></i> Reset
                                    </button>
                                </form>
                            </div>
                        `;
                        listContainer.appendChild(item);
                    });
                })
                .catch(err => {
                    console.error('Error fetching enrollments:', err);
                    listContainer.innerHTML = '<div class="text-center py-4 text-red-500">Failed to load enrollments.</div>';
                });
        };

        window.hideEnrollmentsModal = function () {
            document.getElementById('enrollmentsModal').classList.add('hidden');
        };

        console.log('Users page JavaScript initialized successfully');
    });
</script>

<!-- Change Password Modal -->
<div id="passwordChangeModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Change Password</h3>
                <button onclick="hidePasswordChangeModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <p class="text-sm text-gray-500 mb-4" id="password-change-username"></p>

            <form method="POST" id="passwordChangeForm">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                <input type="hidden" name="action" value="change_password">
                <input type="hidden" id="password-change-user-id" name="user_id">

                <div class="space-y-4">
                    <div>
                        <label for="new_password" class="block text-sm font-medium text-gray-700">New Password</label>
                        <input type="password" id="new_password" name="password" required minlength="8"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Enter new password">
                        <p class="text-xs text-gray-500 mt-1">Minimum 8 characters, must include uppercase, lowercase,
                            and number</p>
                    </div>

                    <div>
                        <label for="confirm_password" class="block text-sm font-medium text-gray-700">Confirm
                            Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" required minlength="8"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Confirm new password">
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="hidePasswordChangeModal()"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-purple-600 border border-transparent rounded-md hover:bg-purple-700">
                        <i class="fas fa-key mr-2"></i>Change Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Manage Enrollments Modal -->
<div id="enrollmentsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-[600px] shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Manage Enrollments</h3>
                <button onclick="hideEnrollmentsModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <p class="text-sm text-gray-500 mb-4" id="enrollment-username"></p>

            <!-- Enrollments List -->
            <div id="enrollments-list" class="max-h-96 overflow-y-auto space-y-3 mb-6">
                <!-- Content loaded via Fetch -->
                <div class="text-center py-4 text-gray-500">
                    <i class="fas fa-spinner fa-spin mr-2"></i> Loading courses...
                </div>
            </div>

            <div class="border-t pt-4 flex justify-between items-center">
                <div class="border-t pt-4 flex justify-between items-center">
                    <form method="POST" id="reset-all-form">
                        <input type="hidden" name="csrf_token"
                            value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                        <input type="hidden" name="action" value="reset_all_enrollments">
                        <input type="hidden" id="reset-all-user-id" name="user_id">
                        <button type="button" id="btn-reset-all"
                            class="text-red-600 hover:text-red-800 text-sm font-medium">
                            <i class="fas fa-trash-alt mr-1"></i> Reset All Courses
                        </button>
                    </form>

                    <button onclick="hideEnrollmentsModal()"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Handle "Reset All" Button
            const btnResetAll = document.getElementById('btn-reset-all');
            if (btnResetAll) {
                btnResetAll.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (confirm('Are you sure you want to RESET & UNENROLL this user from ALL courses? This cannot be undone.')) {
                        document.getElementById('reset-all-form').submit();
                    }
                });
            }

            // 2. Handle Dynamic "Single Reset" Buttons via Delegation
            // We attach the listener to the container '#enrollments-list'
            const listContainer = document.getElementById('enrollments-list');
            if (listContainer) {
                listContainer.addEventListener('click', function (e) {
                    // Check if the clicked element is our button or inside it
                    // We use .closest() to find the button if icon is clicked
                    const btn = e.target.closest('.reset-single-btn');

                    if (btn) {
                        e.preventDefault();
                        e.stopPropagation(); // Stop event bubbling

                        const courseTitle = btn.getAttribute('data-title');

                        if (confirm('Reset and unenroll from ' + courseTitle + '?')) {
                            // Find the form closest to this button and submit it
                            btn.closest('form').submit();
                        }
                    }
                });
            }
        });
    </script>

    <?php require_once '../includes/footer.php'; ?>
