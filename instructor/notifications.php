<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Instructor Notifications
 * View and manage notifications
 */

require_once '../includes/auth.php';
require_once '../includes/notifications.php';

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
	
	$pageTitle = 'My Notifications';
	require_once '../includes/header.php';

$userId = $_SESSION['user_id'];
$error = '';
$success = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = 'Security validation failed. Please try again.';
    } else {
        try {
            switch ($_POST['action']) {
                case 'mark_read':
                    $notificationId = (int) ($_POST['notification_id'] ?? 0);
                    if ($notificationId <= 0) {
                        throw new Exception('Invalid notification ID');
                    }
                    $result = NotificationManager::markAsRead($notificationId, $userId);
                    if ($result) {
                        $success = 'Notification marked as read.';
                    } else {
                        $error = 'Failed to mark notification as read.';
                    }
                    break;

                case 'mark_all_read':
                    $count = NotificationManager::markAllAsRead($userId);
                    $success = "$count notifications marked as read.";
                    break;

                case 'delete':
                    $notificationId = (int) ($_POST['notification_id'] ?? 0);
                    if ($notificationId <= 0) {
                        throw new Exception('Invalid notification ID');
                    }
                    $result = NotificationManager::deleteNotification($notificationId, $userId);
                    if ($result) {
                        $success = 'Notification deleted.';
                    } else {
                        $error = 'Failed to delete notification.';
                    }
                    break;

                default:
                    $error = 'Invalid action.';
            }
        } catch (Exception $e) {
            $error = function_exists('publicErrorMessage') ? publicErrorMessage($e, 'Unable to update notifications. Please try again.') : 'Unable to update notifications. Please try again.';
            error_log("Instructor notifications error: " . $e->getMessage());
        }
    }
}

// Get notifications with pagination
$page = (int) ($_GET['page'] ?? 1);
$limit = 20;
$offset = ($page - 1) * $limit;

$notifications = NotificationManager::getNotifications($userId, $limit, $offset);
$totalNotifications = NotificationManager::getTotalCount($userId);
$totalPages = ceil($totalNotifications / $limit);

// Get statistics
$unreadCount = NotificationManager::getUnreadCount($userId);
$totalCount = $totalNotifications;
?>

<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800"><?php echo $pageTitle; ?></h1>
        <p class="text-gray-600 mt-2">Stay updated with your latest notifications</p>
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

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-bell text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Notifications</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo number_format($totalCount); ?></p>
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
                    <p class="text-2xl font-bold text-gray-900"><?php echo number_format($unreadCount); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Read</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo number_format($totalCount - $unreadCount); ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions Bar -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="text-lg font-semibold text-gray-800">Actions</h2>
            <div class="flex gap-2">
                <?php if ($unreadCount > 0): ?>
                    <form method="post" class="inline">
                        <input type="hidden" name="action" value="mark_all_read">
                        <input type="hidden" name="csrf_token"
                            value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                            <i class="fas fa-check-double mr-2"></i>Mark All as Read
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Notifications List -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">Notifications</h2>
            <?php if ($totalPages > 1): ?>
                <div class="flex items-center gap-2">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>"
                            class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">Previous</a>
                    <?php endif; ?>

                    <span class="text-sm text-gray-600">Page <?php echo $page; ?> of <?php echo $totalPages; ?></span>

                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?php echo $page + 1; ?>"
                            class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">Next</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($notifications)): ?>
            <div class="divide-y divide-gray-200">
                <?php foreach ($notifications as $notification): ?>
                    <div
                        class="p-6 <?php echo $notification['is_read'] ? 'bg-white' : 'bg-blue-50 border-l-4 border-blue-400'; ?>">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <h3 class="text-lg font-medium text-gray-900">
                                        <?php echo htmlspecialchars($notification['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h3>

                                    <!-- Notification Type Badge -->
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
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

                                    <!-- Priority Badge -->
                                    <?php if ($notification['priority'] === 'high'): ?>
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            <i class="fas fa-exclamation-triangle mr-1"></i>High Priority
                                        </span>
                                    <?php endif; ?>

                                    <!-- Read Status -->
                                    <?php if (!$notification['is_read']): ?>
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            <i class="fas fa-circle mr-1"></i>Unread
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <div class="text-gray-700 mb-3 leading-relaxed">
                                    <?php echo nl2br(htmlspecialchars($notification['message'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')); ?>
                                </div>

                                <!-- Action Button -->
                                <?php if ($notification['action_url'] && $notification['action_text']): ?>
                                    <div class="mb-3">
                                        <a href="<?php echo htmlspecialchars($notification['action_url'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                                            <?php echo htmlspecialchars($notification['action_text'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                            <i class="fas fa-arrow-right ml-2"></i>
                                        </a>
                                    </div>
                                <?php endif; ?>

                                <div class="flex items-center justify-between text-sm text-gray-500">
                                    <span><?php echo date('F j, Y \a\t g:i A', strtotime($notification['created_at'])); ?></span>
                                    <?php if ($notification['is_read'] && $notification['read_at']): ?>
                                        <span>Read <?php echo date('M j \a\t g:i A', strtotime($notification['read_at'])); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="ml-4 flex flex-col gap-2">
                                <?php if (!$notification['is_read']): ?>
                                    <form method="post" class="inline">
                                        <input type="hidden" name="action" value="mark_read">
                                        <input type="hidden" name="notification_id" value="<?php echo $notification['id']; ?>">
                                        <input type="hidden" name="csrf_token"
                                            value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                        <button type="submit" class="text-blue-600 hover:text-blue-800 text-sm font-medium"
                                            title="Mark as Read">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <form method="post" class="inline"
                                    onsubmit="return confirm('Are you sure you want to delete this notification?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="notification_id" value="<?php echo $notification['id']; ?>">
                                    <input type="hidden" name="csrf_token"
                                        value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium"
                                        title="Delete Notification">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="px-6 py-12 text-center">
                <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-bell text-gray-400 text-3xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No notifications yet</h3>
                <p class="text-gray-500">You'll receive notifications about important updates and activities here.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
