<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Notification Management
 * Admin interface for managing system notifications
 */

require_once '../includes/auth.php';
require_once '../includes/notifications.php';
checkRole('admin');

require_once '../includes/audit_log.php';

$pageTitle = 'Notification Management';
require_once '../includes/header.php';

$db = getDB();
$error = '';
$success = '';
$csrfToken = generateCSRFToken();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Security validation failed. Please try again.';
    } else {
        try {
        switch ($_POST['action']) {
            case 'send_notification':
                $userId = isset($_POST['user_id']) && !empty($_POST['user_id']) ? (int)$_POST['user_id'] : null;
                $title = trim($_POST['title']);
                $message = trim($_POST['message']);
                $type = $_POST['type'] ?? 'info';
                $priority = $_POST['priority'] ?? 'normal';
                $expiresDays = (int)($_POST['expires_days'] ?? 0);
                $actionUrl = !empty($_POST['action_url']) ? trim($_POST['action_url']) : null;
                $actionText = !empty($_POST['action_text']) ? trim($_POST['action_text']) : null;

                if (empty($title) || empty($message)) {
                    throw new Exception('Title and message are required.');
                }

                $expiresAt = $expiresDays > 0 ? date('Y-m-d H:i:s', strtotime("+{$expiresDays} days")) : null;

                if ($userId) {
                    // Send to specific user
                    $notificationId = NotificationManager::createNotification(
                        $userId, $title, $message, $type, $priority, $expiresAt, $actionUrl, $actionText
                    );

                    if ($notificationId) {
                        // Log admin action
                        require_once '../includes/audit_log.php';
                        AuditLog::log('notification', 'sent', $_SESSION['user_id'], 'notifications', $notificationId, [
                            'target_user' => $userId,
                            'title' => $title,
                            'type' => $type
                        ]);

                        $success = 'Notification sent successfully to user.';
                    } else {
                        throw new Exception('Failed to send notification.');
                    }
                } else {
                    // Send broadcast
                    $targetRoles = isset($_POST['target_roles']) ? $_POST['target_roles'] : null;
                    $notificationIds = NotificationManager::createBroadcast(
                        $title, $message, $type, $priority, $targetRoles, $expiresAt, $actionUrl, $actionText
                    );

                    if ($notificationIds && $notificationIds > 0) {
                        // Log admin action
                        require_once '../includes/audit_log.php';
                        AuditLog::log('notification', 'broadcast_sent', $_SESSION['user_id'], null, null, [
                            'title' => $title,
                            'type' => $type,
                            'recipients_count' => $notificationIds,
                            'target_roles' => $targetRoles
                        ]);

                        $success = 'Broadcast notification sent successfully to ' . $notificationIds . ' users.';
                    } else {
                        throw new Exception('Failed to send broadcast notification.');
                    }
                }
                break;

            case 'delete_notification':
                $notificationId = (int)$_POST['notification_id'];

                // Get notification info before deletion
                $stmt = $db->prepare("SELECT user_id, title FROM notifications WHERE id = ?");
                $stmt->execute([$notificationId]);
                $notification = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($notification) {
                    // Delete the notification
                    $stmt = $db->prepare("DELETE FROM notifications WHERE id = ?");
                    $stmt->execute([$notificationId]);

                    // Log admin action
                    require_once '../includes/audit_log.php';
                    AuditLog::log('notification', 'deleted', $_SESSION['user_id'], 'notifications', $notificationId, [
                        'target_user' => $notification['user_id'],
                        'title' => $notification['title']
                    ]);

                    $success = 'Notification deleted successfully.';
                } else {
                    throw new Exception('Notification not found.');
                }
                break;

            case 'cleanup_expired':
                $deleted = NotificationManager::cleanExpired();
                $success = "Cleaned up $deleted expired notifications.";
                break;
        }
    } catch (Exception $e) {
        $error = ($e instanceof PDOException)
            ? 'Database operation failed. Please try again.'
            : ('Error: ' . $e->getMessage());
        error_log("Notification management error: " . $e->getMessage());
    }
    }
}

// Get notification statistics
$stats = NotificationManager::getStatistics();

// Get recent notifications for display
try {
    $stmt = $db->query("
        SELECT n.*, u.username, u.first_name, u.last_name
        FROM notifications n
        LEFT JOIN users u ON n.user_id = u.id
        WHERE n.expires_at IS NULL OR n.expires_at > NOW()
        ORDER BY n.created_at DESC
        LIMIT 100
    ");
    $recentNotifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $recentNotifications = [];
}

// Get all users for the send notification form
try {
    $stmt = $db->query("SELECT id, username, first_name, last_name, role FROM users WHERE is_active = 1 ORDER BY username");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $users = [];
}
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800"><?php echo $pageTitle; ?></h1>
        <p class="text-gray-600 mt-2">Send notifications and manage system announcements</p>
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
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-bell text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Notifications</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo number_format($stats['total_notifications']); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-2 bg-orange-100 rounded-lg">
                    <i class="fas fa-envelope text-orange-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Unread</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo number_format($stats['unread_notifications']); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-2 bg-red-100 rounded-lg">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">High Priority</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo number_format($stats['high_priority']); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-users text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Users Notified</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo number_format($stats['users_with_notifications']); ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Send Notification Form -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Send Notification</h2>
            <form method="post">
                <input type="hidden" name="action" value="send_notification">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Recipient</label>
                    <select name="user_id" id="userSelect" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Broadcast to All Users</option>
                        <?php foreach ($users as $user): ?>
                        <option value="<?php echo $user['id']; ?>">
                            <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name'] . ' (' . $user['username'] . ') - ' . ucfirst($user['role'])); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div id="roleSelector" class="mb-4 hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Target Roles (for broadcast)</label>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="checkbox" name="target_roles[]" value="student" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-700">Students</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="target_roles[]" value="instructor" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-700">Instructors</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="target_roles[]" value="mentor" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-700">Mentors</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="target_roles[]" value="supervisor" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-700">Supervisors</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="target_roles[]" value="admin" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-700">Admins</span>
                        </label>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Title *</label>
                    <input type="text" name="title" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Notification title">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Message *</label>
                    <textarea name="message" required rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Notification message"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                        <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="info">Info</option>
                            <option value="success">Success</option>
                            <option value="warning">Warning</option>
                            <option value="error">Error</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Priority</label>
                        <select name="priority" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="low">Low</option>
                            <option value="normal">Normal</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Expires In (days)</label>
                    <input type="number" name="expires_days" min="0" max="365" value="30" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Action Button (optional)</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <input type="url" name="action_url" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="https://...">
                        <input type="text" name="action_text" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Button text">
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-paper-plane mr-2"></i>Send Notification
                </button>
            </form>
        </div>

        <!-- Recent Notifications -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold text-gray-800">Recent Notifications</h2>
                <form method="post" class="inline">
                    <input type="hidden" name="action" value="cleanup_expired">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                    <button type="submit" onclick="return confirm('Delete all expired notifications?')" class="text-red-600 hover:text-red-900 text-sm">
                        <i class="fas fa-trash mr-1"></i> Cleanup Expired
                    </button>
                </form>
            </div>

            <div class="space-y-3 max-h-96 overflow-y-auto">
                <?php foreach ($recentNotifications as $notification): ?>
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex items-start justify-between mb-2">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <h4 class="font-medium text-gray-900"><?php echo htmlspecialchars($notification['title']); ?></h4>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                    <?php
                                    $typeColors = [
                                        'info' => 'bg-blue-100 text-blue-800',
                                        'success' => 'bg-green-100 text-green-800',
                                        'warning' => 'bg-yellow-100 text-yellow-800',
                                        'error' => 'bg-red-100 text-red-800'
                                    ];
                                    echo $typeColors[$notification['type']] ?? 'bg-gray-100 text-gray-800';
                                    ?>">
                                    <?php echo ucfirst($notification['type']); ?>
                                </span>
                                <?php if ($notification['priority'] === 'high'): ?>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">
                                    High Priority
                                </span>
                                <?php endif; ?>
                            </div>
                            <p class="text-sm text-gray-600 mb-2"><?php echo htmlspecialchars(substr($notification['message'], 0, 100)) . (strlen($notification['message']) > 100 ? '...' : ''); ?></p>
                            <div class="text-xs text-gray-500">
                                To: <?php echo htmlspecialchars($notification['first_name'] . ' ' . $notification['last_name'] . ' (' . $notification['username'] . ')'); ?>
                                <br>
                                <?php echo date('M j, Y H:i', strtotime($notification['created_at'])); ?>
                                <?php if ($notification['is_read']): ?>
                                <span class="text-green-600 ml-2">✓ Read</span>
                                <?php else: ?>
                                <span class="text-orange-600 ml-2">● Unread</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <form method="post" class="ml-2">
                            <input type="hidden" name="action" value="delete_notification">
                            <input type="hidden" name="notification_id" value="<?php echo $notification['id']; ?>">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                            <button type="submit" onclick="return confirm('Delete this notification?')" class="text-red-600 hover:text-red-900">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>

                <?php if (empty($recentNotifications)): ?>
                <p class="text-gray-500 text-center py-4">No notifications found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle role selector based on user selection
document.getElementById('userSelect').addEventListener('change', function() {
    const roleSelector = document.getElementById('roleSelector');
    if (this.value === '') {
        roleSelector.classList.remove('hidden');
    } else {
        roleSelector.classList.add('hidden');
        // Uncheck all role checkboxes
        document.querySelectorAll('input[name="target_roles[]"]').forEach(cb => cb.checked = false);
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>
