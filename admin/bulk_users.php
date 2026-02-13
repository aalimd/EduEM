<?php
/**
 * Bulk User Operations
 * Admin interface for managing multiple users at once
 */

require_once '../bootstrap.php';
checkRole('admin');

$pageTitle = 'Bulk User Operations';
$db = getDB();
$error = '';
$success = '';

$normalizeUserIds = static function ($values) {
    $ids = array_map('intval', is_array($values) ? $values : []);
    $ids = array_values(array_filter(array_unique($ids), static function ($id) {
        return $id > 0;
    }));
    return $ids;
};
$tableExists = static function ($db, $table) {
    try {
        $stmt = $db->prepare("SHOW TABLES LIKE ?");
        $stmt->execute([$table]);
        return $stmt->fetchColumn() !== false;
    } catch (Exception $e) {
        return false;
    }
};

// Handle CSV export before including header (to prevent header conflicts)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        die('Security validation failed. Please refresh the page and try again.');
    }

    if ($_POST['action'] === 'export_csv') {
        // Handle CSV export
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="users_export_' . date('Y-m-d_H-i-s') . '.csv"');

        $output = fopen('php://output', 'w');

        // CSV headers
        fputcsv($output, ['ID', 'Username', 'Email', 'First Name', 'Last Name', 'Role', 'Status', 'Email Verified', 'Created', 'Last Login']);

        // Get filtered users
        $query = "SELECT id, username, email, first_name, last_name, role, is_active, email_verified, created_at FROM users";
        $params = [];

        if (!empty($_POST['role_filter'])) {
            $query .= " WHERE role = ?";
            $params[] = $_POST['role_filter'];
        }

        if (!empty($_POST['status_filter'])) {
            $whereClause = empty($params) ? " WHERE" : " AND";
            $query .= "$whereClause is_active = ?";
            $params[] = (int) $_POST['status_filter'];
        }

        $query .= " ORDER BY created_at DESC";

        $stmt = $db->prepare($query);
        $stmt->execute($params);

	        while ($user = $stmt->fetch(PDO::FETCH_ASSOC)) {
	            $csvRow = [
	                $user['id'],
	                $user['username'],
	                $user['email'],
	                $user['first_name'],
	                $user['last_name'],
	                $user['role'],
	                $user['is_active'] ? 'Active' : 'Inactive',
	                $user['email_verified'] ? 'Yes' : 'No',
	                $user['created_at']
	            ];
	            // Prevent CSV formula injection when opened in spreadsheet tools.
	            $csvRow = array_map(static function ($value) {
	                $value = (string) $value;
	                return preg_match('/^[=\+\-@]/', $value) ? "\t" . $value : $value;
	            }, $csvRow);
	            fputcsv($output, $csvRow);
	        }

        fclose($output);
        exit;
    }

    // Handle bulk operations
    // CSRF verified above
    // CSRF verified above
    try {
	        if ($_POST['action'] === 'bulk_activate' && isset($_POST['user_ids'])) {
	            $userIds = $normalizeUserIds($_POST['user_ids']);
	            if (empty($userIds)) {
	                throw new Exception('No valid users selected.');
	            }
	            $placeholders = str_repeat('?,', count($userIds) - 1) . '?';

            // Update user status
            $stmt = $db->prepare("UPDATE users SET is_active = 1, updated_at = NOW() WHERE id IN ($placeholders)");
            $stmt->execute($userIds);

            // Log activation actions
            foreach ($userIds as $userId) {
                $stmt = $db->prepare("INSERT INTO user_activation_logs (user_id, action, performed_by, created_at) VALUES (?, 'bulk_activated', ?, NOW())");
                $stmt->execute([$userId, $_SESSION['user_id']]);
            }

            $success = count($userIds) . ' users activated successfully.';
	        } elseif ($_POST['action'] === 'bulk_deactivate' && isset($_POST['user_ids'])) {
	            $userIds = $normalizeUserIds($_POST['user_ids']);
	            $currentUserId = (int) ($_SESSION['user_id'] ?? 0);
	            if ($currentUserId > 0) {
	                $userIds = array_values(array_filter($userIds, static function ($id) use ($currentUserId) {
	                    return $id !== $currentUserId;
	                }));
	            }
	            if (empty($userIds)) {
	                throw new Exception('No valid users selected.');
	            }
	            $placeholders = str_repeat('?,', count($userIds) - 1) . '?';

            $stmt = $db->prepare("UPDATE users SET is_active = 0, updated_at = NOW() WHERE id IN ($placeholders)");
            $stmt->execute($userIds);

            foreach ($userIds as $userId) {
                $stmt = $db->prepare("INSERT INTO user_activation_logs (user_id, action, performed_by, created_at) VALUES (?, 'bulk_deactivated', ?, NOW())");
                $stmt->execute([$userId, $_SESSION['user_id']]);
            }

            $success = count($userIds) . ' users deactivated successfully.';
	        } elseif ($_POST['action'] === 'bulk_delete' && isset($_POST['user_ids'])) {
	            $userIds = $normalizeUserIds($_POST['user_ids']);
	            $currentUserId = (int) ($_SESSION['user_id'] ?? 0);
	            if ($currentUserId > 0) {
	                $userIds = array_values(array_filter($userIds, static function ($id) use ($currentUserId) {
	                    return $id !== $currentUserId;
	                }));
	            }
	            if (empty($userIds)) {
	                throw new Exception('No valid users selected.');
	            }
	            $placeholders = str_repeat('?,', count($userIds) - 1) . '?';

	            // Start transaction
	            $db->beginTransaction();

	            try {
	                // Delete related records first (table-specific user reference columns).
	                if ($tableExists($db, 'user_activation_logs')) {
	                    $stmt = $db->prepare("DELETE FROM user_activation_logs WHERE user_id IN ($placeholders) OR performed_by IN ($placeholders)");
	                    $stmt->execute(array_merge($userIds, $userIds));
	                }

	                if ($tableExists($db, 'sessions')) {
	                    $stmt = $db->prepare("DELETE FROM sessions WHERE user_id IN ($placeholders)");
	                    $stmt->execute($userIds);
	                }

	                if ($tableExists($db, 'certificates_issued')) {
	                    $stmt = $db->prepare("DELETE FROM certificates_issued WHERE user_id IN ($placeholders)");
	                    $stmt->execute($userIds);
	                }

	                // Remove assessment data owned by these users.
	                if ($tableExists($db, 'student_assessment_attempts') && $tableExists($db, 'student_assessment_answers')) {
	                    $stmt = $db->prepare("DELETE FROM student_assessment_answers WHERE attempt_id IN (SELECT id FROM student_assessment_attempts WHERE user_id IN ($placeholders))");
	                    $stmt->execute($userIds);
	                    $stmt = $db->prepare("DELETE FROM student_assessment_attempts WHERE user_id IN ($placeholders)");
	                    $stmt->execute($userIds);
	                }

	                // Enrollments are keyed by student_id.
	                if ($tableExists($db, 'enrollments')) {
	                    $stmt = $db->prepare("SELECT id FROM enrollments WHERE student_id IN ($placeholders)");
	                    $stmt->execute($userIds);
	                    $enrollmentIds = $stmt->fetchAll(PDO::FETCH_COLUMN) ?: [];

	                    if (!empty($enrollmentIds) && $tableExists($db, 'progress')) {
	                        $enrollmentPlaceholders = str_repeat('?,', count($enrollmentIds) - 1) . '?';
	                        $stmt = $db->prepare("DELETE FROM progress WHERE enrollment_id IN ($enrollmentPlaceholders)");
	                        $stmt->execute(array_map('intval', $enrollmentIds));
	                    }

	                    $stmt = $db->prepare("DELETE FROM enrollments WHERE student_id IN ($placeholders)");
	                    $stmt->execute($userIds);
	                }

	                if ($tableExists($db, 'progress')) {
	                    $stmt = $db->prepare("DELETE FROM progress WHERE student_id IN ($placeholders)");
	                    $stmt->execute($userIds);
	                }

	                if ($tableExists($db, 'notifications')) {
	                    $stmt = $db->prepare("DELETE FROM notifications WHERE user_id IN ($placeholders)");
	                    $stmt->execute($userIds);
	                }

	                // Delete users
	                $stmt = $db->prepare("DELETE FROM users WHERE id IN ($placeholders)");
	                $stmt->execute($userIds);

                $db->commit();
                $success = count($userIds) . ' users and their data deleted successfully.';
            } catch (Exception $e) {
                $db->rollBack();
                throw $e;
            }
	        } elseif ($_POST['action'] === 'bulk_role_change' && isset($_POST['user_ids']) && isset($_POST['new_role'])) {
	            $userIds = $normalizeUserIds($_POST['user_ids']);
	            if (empty($userIds)) {
	                throw new Exception('No valid users selected.');
	            }
	            $newRole = $_POST['new_role'];
	            $allowedRoles = ['student', 'instructor', 'mentor', 'supervisor', 'admin'];
	            if (!in_array($newRole, $allowedRoles, true)) {
	                throw new Exception('Invalid role selected.');
	            }
	            $placeholders = str_repeat('?,', count($userIds) - 1) . '?';

            $stmt = $db->prepare("UPDATE users SET role = ?, updated_at = NOW() WHERE id IN ($placeholders)");
            array_unshift($userIds, $newRole); // Add role to beginning
            $stmt->execute($userIds);

            $success = count(array_slice($userIds, 1)) . ' users role changed to ' . ucfirst($newRole) . '.';
	        } elseif ($_POST['action'] === 'bulk_email_verified' && isset($_POST['user_ids'])) {
	            $userIds = $normalizeUserIds($_POST['user_ids']);
	            if (empty($userIds)) {
	                throw new Exception('No valid users selected.');
	            }
	            $placeholders = str_repeat('?,', count($userIds) - 1) . '?';

            $stmt = $db->prepare("UPDATE users SET email_verified = 1, updated_at = NOW() WHERE id IN ($placeholders)");
            $stmt->execute($userIds);

            $success = count($userIds) . ' users marked as email verified.';
        }
    } catch (Exception $e) {
        $error = ($e instanceof PDOException)
            ? 'Database operation failed. Please try again.'
            : ('Error: ' . $e->getMessage());
        error_log("Bulk user operation error: " . $e->getMessage());
    }
}

// Include header for HTML output (only for non-CSV requests)
require_once '../includes/header.php';

// Check if required tables exist
$enrollmentsExists = false;
$progressExists = false;

try {
    $stmt = $db->query("SHOW TABLES LIKE 'enrollments'");
    $enrollmentsExists = $stmt && $stmt->fetchColumn() !== false;

    $stmt = $db->query("SHOW TABLES LIKE 'progress'");
    $progressExists = $stmt && $stmt->fetchColumn() !== false;
} catch (Exception $e) {
    // Tables don't exist, continue without JOINs
}

// Build query for displaying users
$query = "SELECT u.* FROM users u";

$where = [];
$params = [];

// Apply filters
if (isset($_GET['role']) && !empty($_GET['role'])) {
    $where[] = "u.role = ?";
    $params[] = $_GET['role'];
}

if (isset($_GET['status']) && $_GET['status'] !== '') {
    $where[] = "u.is_active = ?";
    $params[] = (int) $_GET['status'];
}

if (isset($_GET['email_verified']) && $_GET['email_verified'] !== '') {
    $where[] = "u.email_verified = ?";
    $params[] = (int) $_GET['email_verified'];
}

if (!empty($where)) {
    $query .= " WHERE " . implode(" AND ", $where);
}

$query .= " ORDER BY u.created_at DESC LIMIT 100";

try {
    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Check if there are more users than the limit
    $countQuery = "SELECT COUNT(*) as total FROM users u";
    if (!empty($where)) {
        $countQuery .= " WHERE " . implode(" AND ", $where);
    }
    $countStmt = $db->prepare($countQuery);
    $countStmt->execute($params);
    $totalCount = $countStmt->fetch()['total'];

    if ($totalCount > 100) {
        $success = "Showing 100 most recent users out of $totalCount total. Use filters to narrow results.";
    }
} catch (Exception $e) {
    $users = [];
    error_log("Error fetching users: " . $e->getMessage());
}

// Get user statistics
try {
    $statsQuery = "SELECT
        COUNT(*) as total_users,
        COUNT(CASE WHEN is_active = 1 THEN 1 END) as active_users,
        COUNT(CASE WHEN is_active = 0 THEN 1 END) as inactive_users,
        COUNT(CASE WHEN email_verified = 1 THEN 1 END) as verified_users,
        COUNT(CASE WHEN role = 'student' THEN 1 END) as students,
        COUNT(CASE WHEN role = 'instructor' THEN 1 END) as instructors,
        COUNT(CASE WHEN role = 'mentor' THEN 1 END) as mentors,
        COUNT(CASE WHEN role = 'supervisor' THEN 1 END) as supervisors,
        COUNT(CASE WHEN role = 'admin' THEN 1 END) as admins
        FROM users";
    $stmt = $db->query($statsQuery);
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);

    // Ensure all keys exist
    $defaultStats = array_fill_keys(['total_users', 'active_users', 'inactive_users', 'verified_users', 'students', 'instructors', 'mentors', 'supervisors', 'admins'], 0);
    $stats = array_merge($defaultStats, $stats);
} catch (Exception $e) {
    $stats = array_fill_keys(['total_users', 'active_users', 'inactive_users', 'verified_users', 'students', 'instructors', 'mentors', 'supervisors', 'admins'], 0);
    error_log("Error getting user statistics: " . $e->getMessage());
}
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800"><?php echo $pageTitle; ?></h1>
        <p class="text-gray-600 mt-2">Manage multiple users with bulk operations</p>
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

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="text-center">
                <div class="text-2xl font-bold text-blue-600"><?php echo number_format($stats['total_users']); ?></div>
                <div class="text-sm text-gray-600">Total Users</div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="text-center">
                <div class="text-2xl font-bold text-green-600"><?php echo number_format($stats['active_users']); ?>
                </div>
                <div class="text-sm text-gray-600">Active</div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="text-center">
                <div class="text-2xl font-bold text-red-600"><?php echo number_format($stats['inactive_users']); ?>
                </div>
                <div class="text-sm text-gray-600">Inactive</div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="text-center">
                <div class="text-2xl font-bold text-purple-600"><?php echo number_format($stats['verified_users']); ?>
                </div>
                <div class="text-sm text-gray-600">Email Verified</div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="text-center">
                <div class="text-2xl font-bold text-indigo-600"><?php echo number_format($stats['students']); ?></div>
                <div class="text-sm text-gray-600">Students</div>
            </div>
        </div>
    </div>

    <!-- Filters and Actions -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-4">
                <form method="get" class="flex flex-wrap items-center gap-4">
                    <select name="role"
                        class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Roles</option>
                        <option value="student" <?php echo (isset($_GET['role']) && $_GET['role'] === 'student') ? 'selected' : ''; ?>>Student</option>
                        <option value="instructor" <?php echo (isset($_GET['role']) && $_GET['role'] === 'instructor') ? 'selected' : ''; ?>>Instructor</option>
                        <option value="mentor" <?php echo (isset($_GET['role']) && $_GET['role'] === 'mentor') ? 'selected' : ''; ?>>Mentor</option>
                        <option value="supervisor" <?php echo (isset($_GET['role']) && $_GET['role'] === 'supervisor') ? 'selected' : ''; ?>>Supervisor</option>
                        <option value="admin" <?php echo (isset($_GET['role']) && $_GET['role'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
                    </select>

                    <select name="status"
                        class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Status</option>
                        <option value="1" <?php echo (isset($_GET['status']) && $_GET['status'] === '1') ? 'selected' : ''; ?>>Active</option>
                        <option value="0" <?php echo (isset($_GET['status']) && $_GET['status'] === '0') ? 'selected' : ''; ?>>Inactive</option>
                    </select>

                    <select name="email_verified"
                        class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Email Status</option>
                        <option value="1" <?php echo (isset($_GET['email_verified']) && $_GET['email_verified'] === '1') ? 'selected' : ''; ?>>Verified</option>
                        <option value="0" <?php echo (isset($_GET['email_verified']) && $_GET['email_verified'] === '0') ? 'selected' : ''; ?>>Unverified</option>
                    </select>

                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                        <i class="fas fa-filter mr-2"></i>Filter
                    </button>

                    <a href="<?php echo basename($_SERVER['PHP_SELF']); ?>"
                        class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                        <i class="fas fa-times mr-2"></i>Clear
                    </a>
                </form>
            </div>

            <div class="flex gap-2">
                <form method="post" class="inline">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                    <input type="hidden" name="action" value="export_csv">
                    <input type="hidden" name="role_filter"
                        value="<?php echo htmlspecialchars($_GET['role'] ?? ''); ?>">
                    <input type="hidden" name="status_filter"
                        value="<?php echo htmlspecialchars($_GET['status'] ?? ''); ?>">
                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                        <i class="fas fa-download mr-2"></i>Export CSV
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Bulk Actions Form -->
    <form method="post" id="bulkForm" class="bg-white rounded-lg shadow-md p-6 mb-6">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <label class="flex items-center">
                    <input type="checkbox" id="selectAllTop"
                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <span class="ml-2 text-sm text-gray-700">Select All</span>
                </label>
                <span class="text-sm text-gray-500">Selected: <span id="selectedCount">0</span></span>
            </div>

            <div class="flex flex-wrap gap-2">
                <button type="submit" name="action" value="bulk_activate" onclick="return confirmBulkAction('activate')"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200 disabled:opacity-50"
                    id="activateBtn" disabled>
                    <i class="fas fa-check mr-2"></i>Activate
                </button>

                <button type="submit" name="action" value="bulk_deactivate"
                    onclick="return confirmBulkAction('deactivate')"
                    class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200 disabled:opacity-50"
                    id="deactivateBtn" disabled>
                    <i class="fas fa-pause mr-2"></i>Deactivate
                </button>

                <button type="submit" name="action" value="bulk_email_verified"
                    onclick="return confirmBulkAction('mark as email verified')"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200 disabled:opacity-50"
                    id="verifyBtn" disabled>
                    <i class="fas fa-envelope mr-2"></i>Verify Email
                </button>

                <div class="flex items-center gap-2">
                    <select name="new_role"
                        class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 disabled:opacity-50"
                        id="roleSelect" disabled>
                        <option value="student">Student</option>
                        <option value="instructor">Instructor</option>
                        <option value="mentor">Mentor</option>
                        <option value="supervisor">Supervisor</option>
                    </select>
                    <button type="submit" name="action" value="bulk_role_change"
                        onclick="return confirmBulkAction('change role')"
                        class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200 disabled:opacity-50"
                        id="roleBtn" disabled>
                        <i class="fas fa-user-tag mr-2"></i>Change Role
                    </button>
                </div>

                <button type="submit" name="action" value="bulk_delete"
                    onclick="return confirmBulkAction('delete (THIS CANNOT BE UNDONE)')"
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200 disabled:opacity-50"
                    id="deleteBtn" disabled>
                    <i class="fas fa-trash mr-2"></i>Delete
                </button>
            </div>
        </div>
    </form>

    <!-- Users Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left">
                            <input type="checkbox" id="selectAllHeader"
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Activity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="checkbox" name="user_ids[]" value="<?php echo $user['id']; ?>"
                                    class="user-checkbox h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                                            <span class="text-sm font-medium text-gray-700">
                                                <?php
                                                $firstName = $user['first_name'] ?? '';
                                                $lastName = $user['last_name'] ?? '';
                                                $initials = '';
                                                if (!empty($firstName))
                                                    $initials .= substr($firstName, 0, 1);
                                                if (!empty($lastName))
                                                    $initials .= substr($lastName, 0, 1);
                                                echo strtoupper($initials ?: substr($user['username'], 0, 2));
                                                ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            <?php
                                            $firstName = $user['first_name'] ?? '';
                                            $lastName = $user['last_name'] ?? '';
                                            $fullName = trim($firstName . ' ' . $lastName);
                                            echo htmlspecialchars($fullName ?: $user['username']);
                                            ?>
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            @<?php echo htmlspecialchars($user['username']); ?></div>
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
                                echo $roleColors[$user['role']] ?? 'bg-gray-100 text-gray-800';
                                ?>">
                                    <?php echo htmlspecialchars(ucfirst($user['role'])); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center space-x-2">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    <?php echo $user['is_active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                        <?php echo $user['is_active'] ? 'Active' : 'Inactive'; ?>
                                    </span>
                                    <?php if ($user['email_verified']): ?>
                                        <i class="fas fa-check-circle text-green-500" title="Email Verified"></i>
                                    <?php else: ?>
                                        <i class="fas fa-times-circle text-red-500" title="Email Not Verified"></i>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo htmlspecialchars($user['email']); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div>N/A enrollments</div>
                                <div>N/A completed</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="users.php?edit=<?php echo $user['id']; ?>"
                                    class="text-indigo-600 hover:text-indigo-900 mr-4">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if (empty($users)): ?>
            <div class="px-6 py-4 text-center text-gray-500">
                No users found matching the current filters.
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    // Bulk selection functionality
    document.addEventListener('DOMContentLoaded', function () {
        const selectAllTop = document.getElementById('selectAllTop');
        const selectAllHeader = document.getElementById('selectAllHeader');

        function handleSelectAllChange(event) {
            const checkboxes = document.querySelectorAll('.user-checkbox');
            checkboxes.forEach(cb => cb.checked = event.target.checked);

            // Sync both select all checkboxes
            if (event.target === selectAllTop) {
                selectAllHeader.checked = event.target.checked;
            } else if (event.target === selectAllHeader) {
                selectAllTop.checked = event.target.checked;
            }

            updateSelectedCount();
        }

        if (selectAllTop) {
            selectAllTop.addEventListener('change', handleSelectAllChange);
        }
        if (selectAllHeader) {
            selectAllHeader.addEventListener('change', handleSelectAllChange);
        }

        document.addEventListener('change', function (e) {
            if (e.target.classList.contains('user-checkbox')) {
                updateSelectedCount();

                // Check if all checkboxes are selected to sync select all checkboxes
                const checkboxes = document.querySelectorAll('.user-checkbox');
                const allChecked = Array.from(checkboxes).every(cb => cb.checked);
                const noneChecked = Array.from(checkboxes).every(cb => !cb.checked);

                selectAllTop.checked = allChecked;
                selectAllHeader.checked = allChecked;

                // If none are checked, uncheck both select all
                if (noneChecked) {
                    selectAllTop.checked = false;
                    selectAllHeader.checked = false;
                }
            }
        });

        function updateSelectedCount() {
            const selected = document.querySelectorAll('.user-checkbox:checked');
            const count = selected.length;
            const selectedCountElement = document.getElementById('selectedCount');
            if (selectedCountElement) {
                selectedCountElement.textContent = count;
            }

            // Enable/disable buttons
            const buttons = ['activateBtn', 'deactivateBtn', 'verifyBtn', 'roleBtn', 'deleteBtn'];
            buttons.forEach(btnId => {
                const button = document.getElementById(btnId);
                if (button) {
                    button.disabled = count === 0;
                }
            });

            const roleSelect = document.getElementById('roleSelect');
            if (roleSelect) {
                roleSelect.disabled = count === 0;
            }
        }

        function confirmBulkAction(action) {
            const count = document.querySelectorAll('.user-checkbox:checked').length;
            if (count === 0) {
                alert('Please select at least one user.');
                return false;
            }

            return confirm(`Are you sure you want to ${action} ${count} user(s)? This action cannot be undone.`);
        }

        // Initialize
        updateSelectedCount();
    });
</script>

<?php require_once '../includes/footer.php'; ?>
