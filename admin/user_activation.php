<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * User Activation Management
 * Admin panel for approving/rejecting user accounts
 */

require_once '../includes/auth.php';
checkRole('admin');

$pageTitle = 'User Activation Management';
require_once '../includes/header.php';

$db = getDB();
$error = '';
$success = '';

// Handle user activation/deactivation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF protection
    require_once '../includes/csrf.php';
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Security validation failed. Please refresh the page and try again.';
    } else {
        $userId = (int)($_POST['user_id'] ?? 0);
        $action = $_POST['action'] ?? '';
        $notes = trim($_POST['notes'] ?? '');
        $forceActivate = isset($_POST['force_activate']) && $_POST['force_activate'] === '1';

        if ($userId > 0 && in_array($action, ['approve', 'reject', 'force_activate'])) {
            // Ensure email functions are loaded
            require_once '../includes/email_functions.php';
            
            try {
                if ($action === 'approve') {
                    // Approve user account
                    if (approveUserAccount($userId, $_SESSION['user_id'], $notes)) {
                        $success = 'User account approved successfully.';
                    } else {
                        $error = 'Failed to approve user account.';
                    }
                } elseif ($action === 'force_activate') {
                    // Force activate user account (bypass email verification)
                    if (forceActivateUserAccount($userId, $_SESSION['user_id'], $notes)) {
                        $success = 'User account activated successfully (email verification bypassed).';
                    } else {
                        $error = 'Failed to activate user account.';
                    }
                } else {
                    // Reject user account
                    if (rejectUserAccount($userId, $_SESSION['user_id'], $notes)) {
                        $success = 'User account rejected successfully.';
                    } else {
                        $error = 'Failed to reject user account.';
                    }
                }
            } catch (Exception $e) {
                error_log("Error processing user activation: " . $e->getMessage());
                $error = 'An error occurred while processing the request.';
            }
        } else {
            $error = 'Invalid request.';
        }
    }
}

// Get pending users (both email verified and not verified)
$pendingUsers = [];
try {
    $stmt = $db->prepare("
        SELECT u.id, u.username, u.email, u.first_name, u.last_name, u.created_at, u.email_verified, u.subscription_status, u.current_plan_id,
               sp.name as plan_name, sp.price,
               (SELECT created_at FROM user_activation_logs WHERE user_id = u.id AND action = 'email_verified' ORDER BY created_at DESC LIMIT 1) as email_verified_at
        FROM users u
        LEFT JOIN subscription_plans sp ON u.current_plan_id = sp.id
        WHERE u.role != 'admin'
          AND (u.admin_approved = 0 OR u.subscription_status = 'pending' OR u.is_active = 0)
        ORDER BY u.email_verified DESC, u.created_at ASC
    ");
    $stmt->execute();
    $pendingUsers = $stmt->fetchAll();
} catch (Exception $e) {
    error_log("Error fetching pending users: " . $e->getMessage());
    $error = 'Failed to load pending users.';
}

// Get approved users
$approvedUsers = [];
try {
    $stmt = $db->prepare("
        SELECT u.id, u.username, u.email, u.first_name, u.last_name, u.created_at,
               (SELECT created_at FROM user_activation_logs WHERE user_id = u.id AND action = 'admin_approved' ORDER BY created_at DESC LIMIT 1) as approved_at
        FROM users u 
        WHERE u.email_verified = 1 AND u.admin_approved = 1 AND u.is_active = 1
        ORDER BY u.created_at DESC
    ");
    $stmt->execute();
    $approvedUsers = $stmt->fetchAll();
} catch (Exception $e) {
    error_log("Error fetching approved users: " . $e->getMessage());
    $error = 'Failed to load approved users.';
}

// Get rejected users
$rejectedUsers = [];
try {
    $stmt = $db->prepare("
        SELECT u.id, u.username, u.email, u.first_name, u.last_name, u.created_at,
               (SELECT created_at FROM user_activation_logs WHERE user_id = u.id AND action = 'admin_rejected' ORDER BY created_at DESC LIMIT 1) as rejected_at,
               (SELECT notes FROM user_activation_logs WHERE user_id = u.id AND action = 'admin_rejected' ORDER BY created_at DESC LIMIT 1) as rejection_notes
        FROM users u 
        WHERE u.email_verified = 1 AND u.admin_approved = 0 AND u.is_active = 0
        ORDER BY u.created_at DESC
    ");
    $stmt->execute();
    $rejectedUsers = $stmt->fetchAll();
} catch (Exception $e) {
    error_log("Error fetching rejected users: " . $e->getMessage());
    $error = 'Failed to load rejected users.';
}
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <p class="text-gray-600 mt-2">Approve or reject user account requests</p>
    </div>

    <?php if ($error): ?>
        <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-6 flex items-center">
            <i class="fas fa-exclamation-circle mr-2"></i>
            <?php echo htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
        </div>
        <?php endif; ?>

        <?php if ($success): ?>
    <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-6 flex items-center">
        <i class="fas fa-check-circle mr-2"></i>
        <?php echo htmlspecialchars($success, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
    </div>
    <?php endif; ?>

    <!-- Pending Users -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">
            <i class="fas fa-clock text-yellow-500 mr-2"></i>
            Pending Activation (<?php echo count($pendingUsers); ?>)
        </h2>

        <?php if (empty($pendingUsers)): ?>
        <div class="text-center py-8 text-gray-500">
            <i class="fas fa-inbox text-4xl mb-4"></i>
            <p>No pending user activations</p>
        </div>
        <?php else: ?>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subscription</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Registered</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($pendingUsers as $user): ?>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></div>
                            <div class="text-sm text-gray-500"><?php echo htmlspecialchars($user['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo htmlspecialchars($user['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php if ($user['subscription_status'] === 'pending' && $user['plan_name']): ?>
                            <div class="text-sm">
                                <div class="font-medium text-blue-600"><?php echo htmlspecialchars($user['plan_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></div>
                                <div class="text-xs text-gray-500">
                                    <?php echo $user['price'] > 0 ? '$' . number_format($user['price'], 2) : 'FREE'; ?>
                                    <span class="text-orange-600">(Pending Payment)</span>
                                </div>
                            </div>
                            <?php elseif ($user['subscription_status'] === 'pending'): ?>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800">
                                Pending Setup
                            </span>
                            <?php else: ?>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                No Subscription
                            </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php if ($user['email_verified']): ?>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                <i class="fas fa-check mr-1"></i>Verified
                            </span>
                            <div class="text-xs text-gray-500 mt-1">
                                <?php echo !empty($user['email_verified_at']) ? date('M j, Y g:i A', strtotime($user['email_verified_at'])) : 'N/A'; ?>
                            </div>
                            <?php else: ?>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                <i class="fas fa-exclamation-triangle mr-1"></i>Not Verified
                            </span>
                            <div class="text-xs text-gray-500 mt-1">
                                User hasn't verified email
                            </div>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo date('M j, Y', strtotime($user['created_at'])); ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <?php if ($user['email_verified']): ?>
                            <button onclick="openApproveModal(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>')" class="text-green-600 hover:text-green-900 mr-2">
                                <i class="fas fa-check-circle mr-1"></i>Approve
                            </button>
                            <?php else: ?>
                            <button onclick="openForceActivateModal(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>')" class="text-blue-600 hover:text-blue-900 mr-2" title="Activate without email verification">
                                <i class="fas fa-user-check mr-1"></i>Force Activate
                            </button>
                            <?php endif; ?>
                            <button onclick="openRejectModal(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>')" class="text-red-600 hover:text-red-900">
                                <i class="fas fa-times-circle mr-1"></i>Reject
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

        <!-- Approved Users -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">
            <i class="fas fa-check-circle text-green-500 mr-2"></i>
            Approved Users (<?php echo count($approvedUsers); ?>)
        </h2>

        <?php if (empty($approvedUsers)): ?>
        <div class="text-center py-8 text-gray-500">
            <i class="fas fa-inbox text-4xl mb-4"></i>
            <p>No approved users</p>
        </div>
        <?php else: ?>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Approved Date</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($approvedUsers as $user): ?>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></div>
                            <div class="text-sm text-gray-500"><?php echo htmlspecialchars($user['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo htmlspecialchars($user['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo !empty($user['approved_at']) ? date('M j, Y g:i A', strtotime($user['approved_at'])) : 'N/A'; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

        <!-- Rejected Users -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">
            <i class="fas fa-times-circle text-red-500 mr-2"></i>
            Rejected Users (<?php echo count($rejectedUsers); ?>)
        </h2>

        <?php if (empty($rejectedUsers)): ?>
        <div class="text-center py-8 text-gray-500">
            <i class="fas fa-inbox text-4xl mb-4"></i>
            <p>No rejected users</p>
        </div>
        <?php else: ?>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rejected Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rejection Notes</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($rejectedUsers as $user): ?>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></div>
                            <div class="text-sm text-gray-500"><?php echo htmlspecialchars($user['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo htmlspecialchars($user['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo !empty($user['rejected_at']) ? date('M j, Y g:i A', strtotime($user['rejected_at'])) : 'N/A'; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo !empty($user['rejection_notes']) ? htmlspecialchars($user['rejection_notes'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : 'No notes'; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Approve Modal -->
<div id="approveModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Approve User</h3>

            <form method="POST" id="approveForm">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="user_id" id="approve_user_id">
                <input type="hidden" name="action" value="approve">

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">User:</label>
                    <div class="bg-gray-50 p-3 rounded-md">
                        <span id="approve_user_name" class="font-medium text-gray-900"></span>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="approve_notes" class="block text-sm font-medium text-gray-700">Notes (Optional)</label>
                    <textarea name="notes" id="approve_notes" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Admin notes about this approval..."></textarea>
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeApproveModal()" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                        <i class="fas fa-check mr-2"></i>Approve User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Force Activate Modal -->
<div id="forceActivateModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">
                <i class="fas fa-user-check text-blue-500 mr-2"></i>
                Force Activate User
            </h3>
            <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-info-circle text-blue-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-blue-700">
                            This will activate the user account without requiring email verification.
                            The user will be able to log in and access all features immediately.
                        </p>
                    </div>
                </div>
            </div>

            <form method="POST" id="forceActivateForm">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="user_id" id="force_activate_user_id">
                <input type="hidden" name="action" value="force_activate">
                <input type="hidden" name="force_activate" value="1">

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">User:</label>
                    <div class="bg-gray-50 p-3 rounded-md">
                        <span id="force_activate_user_name" class="font-medium text-gray-900"></span>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="force_activate_notes" class="block text-sm font-medium text-gray-700">Notes (Optional)</label>
                    <textarea name="notes" id="force_activate_notes" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Admin notes about this activation..."></textarea>
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeForceActivateModal()" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        <i class="fas fa-user-check mr-2"></i>Force Activate
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Reject User</h3>

            <form method="POST" id="rejectForm">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="user_id" id="reject_user_id">
                <input type="hidden" name="action" value="reject">

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">User:</label>
                    <div class="bg-gray-50 p-3 rounded-md">
                        <span id="reject_user_name" class="font-medium text-gray-900"></span>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="reject_notes" class="block text-sm font-medium text-gray-700">Notes (Optional)</label>
                    <textarea name="notes" id="reject_notes" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Admin notes about this rejection..."></textarea>
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeRejectModal()" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                        <i class="fas fa-times mr-2"></i>Reject User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openApproveModal(userId, userName) {
    document.getElementById('approve_user_id').value = userId;
    document.getElementById('approve_user_name').textContent = userName;
    document.getElementById('approve_notes').value = '';
    document.getElementById('approveModal').classList.remove('hidden');
}

function closeApproveModal() {
    document.getElementById('approveModal').classList.add('hidden');
}

function openForceActivateModal(userId, userName) {
    document.getElementById('force_activate_user_id').value = userId;
    document.getElementById('force_activate_user_name').textContent = userName;
    document.getElementById('force_activate_notes').value = '';
    document.getElementById('forceActivateModal').classList.remove('hidden');
}

function closeForceActivateModal() {
    document.getElementById('forceActivateModal').classList.add('hidden');
}

function openRejectModal(userId, userName) {
    document.getElementById('reject_user_id').value = userId;
    document.getElementById('reject_user_name').textContent = userName;
    document.getElementById('reject_notes').value = '';
    document.getElementById('rejectModal').classList.remove('hidden');
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('approveModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeApproveModal();
    }
});

document.getElementById('forceActivateModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeForceActivateModal();
    }
});

document.getElementById('rejectModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeRejectModal();
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>
