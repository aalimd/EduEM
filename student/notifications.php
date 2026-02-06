<?php
/**
 * Student Notifications - Modern Premium Redesign
 * View and manage notifications with a teal theme
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/notifications.php';

$user = getCurrentUser();
if (!$user || $user['role'] !== 'student') {
    header('Location: ../auth/login.php');
    exit;
}

$pageTitle = 'My Notifications';

$userId = $_SESSION['user_id'];
$error = '';
$success = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = 'Security validation failed. Please try again.';
    } else {
        try {
            switch ($_POST['action']) {
                case 'mark_read':
                    $notificationId = (int) ($_POST['notification_id'] ?? 0);
                    if ($notificationId <= 0)
                        throw new Exception('Invalid notification ID');
                    $result = NotificationManager::markAsRead($notificationId, $userId);
                    $success = $result ? 'Notification marked as read.' : 'Failed to mark notification.';
                    break;
                case 'mark_all_read':
                    $count = NotificationManager::markAllAsRead($userId);
                    $success = "$count notifications marked as read.";
                    break;
                case 'delete':
                    $notificationId = (int) ($_POST['notification_id'] ?? 0);
                    if ($notificationId <= 0)
                        throw new Exception('Invalid notification ID');
                    $result = NotificationManager::deleteNotification($notificationId, $userId);
                    $success = $result ? 'Notification deleted.' : 'Failed to delete notification.';
                    break;
            }
        } catch (Exception $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}

// Get notifications with pagination
$page = (int) ($_GET['page'] ?? 1);
$limit = 15;
$offset = ($page - 1) * $limit;

$notifications = NotificationManager::getNotifications($userId, $limit, $offset);
$totalNotifications = NotificationManager::getTotalCount($userId);
$totalPages = ceil($totalNotifications / $limit);
$unreadCount = NotificationManager::getUnreadCount($userId);
$readCount = $totalNotifications - $unreadCount;

require_once __DIR__ . '/../includes/header.php';
?>

<style>
    .notifications-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 1.5rem;
    }

    /* Page Header */
    .page-header {
        background: linear-gradient(135deg, #14B8A6 0%, #0D9488 50%, #0F766E 100%);
        border-radius: 1.5rem;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(20, 184, 166, 0.3);
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.15) 0%, transparent 70%);
        animation: float 8s infinite ease-in-out;
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-20px);
        }
    }

    /* Stats Cards */
    .stat-card {
        background: white;
        border-radius: 1rem;
        padding: 1.25rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        text-align: center;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 0.75rem;
        font-size: 1.25rem;
    }

    .stat-icon.teal {
        background: linear-gradient(135deg, #14B8A6, #0D9488);
        color: white;
    }

    .stat-icon.orange {
        background: linear-gradient(135deg, #F59E0B, #D97706);
        color: white;
    }

    .stat-icon.green {
        background: linear-gradient(135deg, #10B981, #059669);
        color: white;
    }

    .stat-value {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1F2937;
    }

    .stat-label {
        font-size: 0.75rem;
        color: #6B7280;
        text-transform: uppercase;
    }

    /* Notification Card */
    .notification-card {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        margin-bottom: 1.5rem;
    }

    .notification-item {
        padding: 1.25rem;
        border-bottom: 1px solid #E5E7EB;
        transition: all 0.2s ease;
    }

    .notification-item:last-child {
        border-bottom: none;
    }

    .notification-item:hover {
        background: #F9FAFB;
    }

    .notification-item.unread {
        background: linear-gradient(90deg, rgba(20, 184, 166, 0.1) 0%, white 100%);
        border-left: 4px solid #14B8A6;
    }

    .notification-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .notification-icon.info {
        background: #DBEAFE;
        color: #1D4ED8;
    }

    .notification-icon.success {
        background: #D1FAE5;
        color: #059669;
    }

    .notification-icon.warning {
        background: #FEF3C7;
        color: #D97706;
    }

    .notification-icon.error {
        background: #FEE2E2;
        color: #DC2626;
    }

    .notification-badge {
        padding: 0.25rem 0.5rem;
        border-radius: 9999px;
        font-size: 0.65rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .badge-info {
        background: #DBEAFE;
        color: #1D4ED8;
    }

    .badge-success {
        background: #D1FAE5;
        color: #059669;
    }

    .badge-warning {
        background: #FEF3C7;
        color: #D97706;
    }

    .badge-error {
        background: #FEE2E2;
        color: #DC2626;
    }

    .badge-high {
        background: #FEE2E2;
        color: #DC2626;
    }

    .badge-unread {
        background: #14B8A6;
        color: white;
    }

    .btn-action {
        padding: 0.5rem;
        border-radius: 0.5rem;
        transition: all 0.2s ease;
    }

    .btn-action:hover {
        background: #F3F4F6;
    }

    .btn-action.delete:hover {
        background: #FEE2E2;
        color: #DC2626;
    }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        padding: 0.625rem 1.25rem;
        background: linear-gradient(135deg, #14B8A6, #0D9488);
        color: white;
        border: none;
        border-radius: 0.75rem;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(20, 184, 166, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(20, 184, 166, 0.4);
    }

    /* Alert Messages */
    .alert {
        padding: 1rem;
        border-radius: 0.75rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .alert-success {
        background: #D1FAE5;
        color: #065F46;
    }

    .alert-error {
        background: #FEE2E2;
        color: #991B1B;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 1.5rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .empty-state i {
        font-size: 4rem;
        color: #D1D5DB;
        margin-bottom: 1.5rem;
    }

    /* Pagination */
    .pagination {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        margin-top: 1.5rem;
    }

    .pagination a,
    .pagination span {
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        transition: all 0.2s ease;
    }

    .pagination a {
        background: white;
        color: #374151;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .pagination a:hover {
        background: #14B8A6;
        color: white;
    }

    .pagination span {
        background: #E5E7EB;
        color: #6B7280;
    }

    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem;
        }

        .page-header h1 {
            font-size: 1.5rem;
        }

        .stat-card {
            padding: 1rem;
        }

        .stat-value {
            font-size: 1.5rem;
        }

        .notification-item {
            padding: 1rem;
        }
    }

    /* ========== DARK MODE FIXES ========== */
    [data-theme="dark"] .stat-card {
        background: #1e293b;
        border: 1px solid #334155;
    }

    [data-theme="dark"] .stat-value {
        color: #f1f5f9;
    }

    [data-theme="dark"] .stat-label {
        color: #94a3b8;
    }

    [data-theme="dark"] .notification-card {
        background: #1e293b;
        border: 1px solid #334155;
    }

    [data-theme="dark"] .notification-item {
        border-bottom-color: #334155;
    }

    [data-theme="dark"] .notification-item:hover {
        background: #0f172a;
    }

    [data-theme="dark"] .notification-item.unread {
        background: linear-gradient(90deg, rgba(20, 184, 166, 0.15) 0%, #1e293b 100%);
    }

    [data-theme="dark"] .notification-item h4 {
        color: #f1f5f9;
    }

    [data-theme="dark"] .notification-item p {
        color: #94a3b8;
    }

    [data-theme="dark"] .notification-badge {
        color: #e2e8f0;
    }

    [data-theme="dark"] .badge-info {
        background: rgba(59, 130, 246, 0.2);
        color: #60a5fa;
    }

    [data-theme="dark"] .badge-success {
        background: rgba(16, 185, 129, 0.2);
        color: #34d399;
    }

    [data-theme="dark"] .badge-warning {
        background: rgba(245, 158, 11, 0.2);
        color: #fbbf24;
    }

    [data-theme="dark"] .badge-error {
        background: rgba(239, 68, 68, 0.2);
        color: #f87171;
    }

    [data-theme="dark"] .empty-state {
        background: #1e293b;
        border: 1px solid #334155;
    }

    [data-theme="dark"] .empty-state h3 {
        color: #f1f5f9;
    }

    [data-theme="dark"] .empty-state p {
        color: #94a3b8;
    }

    [data-theme="dark"] .empty-state i {
        color: #475569;
    }

    [data-theme="dark"] .pagination a {
        background: #1e293b;
        border: 1px solid #334155;
        color: #e2e8f0;
    }

    [data-theme="dark"] .pagination a:hover {
        background: #14B8A6;
        color: white;
    }

    [data-theme="dark"] .pagination span {
        background: #334155;
        color: #94a3b8;
    }

    [data-theme="dark"] .btn-action {
        color: #94a3b8;
    }

    [data-theme="dark"] .btn-action:hover {
        background: #334155;
    }

    [data-theme="dark"] .text-gray-500,
    [data-theme="dark"] .text-gray-600 {
        color: #94a3b8 !important;
    }

    [data-theme="dark"] .text-gray-700,
    [data-theme="dark"] .text-gray-900 {
        color: #f1f5f9 !important;
    }
</style>

<div class="notifications-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold"><i class="fas fa-bell mr-3"></i>My Notifications</h1>
                <p class="text-lg opacity-90 mt-2">Stay updated with your latest alerts</p>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-bell text-6xl opacity-30"></i>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    <?php if ($success): ?>
        <div class="alert alert-success"><i
                class="fas fa-check-circle text-xl"></i><span><?php echo htmlspecialchars($success); ?></span></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error"><i
                class="fas fa-exclamation-circle text-xl"></i><span><?php echo htmlspecialchars($error); ?></span></div>
    <?php endif; ?>

    <!-- Stats Overview -->
    <div class="grid grid-cols-3 gap-4 mb-8">
        <div class="stat-card">
            <div class="stat-icon teal"><i class="fas fa-bell"></i></div>
            <div class="stat-value"><?php echo $totalNotifications; ?></div>
            <div class="stat-label">Total</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange"><i class="fas fa-envelope"></i></div>
            <div class="stat-value"><?php echo $unreadCount; ?></div>
            <div class="stat-label">Unread</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
            <div class="stat-value"><?php echo $readCount; ?></div>
            <div class="stat-label">Read</div>
        </div>
    </div>

    <!-- Actions Bar -->
    <?php if ($unreadCount > 0): ?>
        <div class="flex justify-end mb-4">
            <form method="post">
                <input type="hidden" name="action" value="mark_all_read">
                <input type="hidden" name="csrf_token"
                    value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
                <button type="submit" class="btn-primary">
                    <i class="fas fa-check-double mr-2"></i>Mark All as Read
                </button>
            </form>
        </div>
    <?php endif; ?>

    <?php if (empty($notifications)): ?>
        <div class="empty-state">
            <i class="fas fa-bell-slash"></i>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No Notifications Yet</h3>
            <p class="text-gray-500">You'll receive notifications about important updates here.</p>
        </div>
    <?php else: ?>
        <div class="notification-card">
            <?php foreach ($notifications as $notification):
                $iconClass = $notification['type'] ?? 'info';
                $icons = ['info' => 'fa-info-circle', 'success' => 'fa-check-circle', 'warning' => 'fa-exclamation-triangle', 'error' => 'fa-times-circle'];
                ?>
                <div class="notification-item <?php echo !$notification['is_read'] ? 'unread' : ''; ?>">
                    <div class="flex items-start gap-4">
                        <div class="notification-icon <?php echo $iconClass; ?>">
                            <i class="fas <?php echo $icons[$iconClass] ?? 'fa-bell'; ?>"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap mb-1">
                                <h4 class="font-semibold text-gray-900"><?php echo htmlspecialchars($notification['title']); ?>
                                </h4>
                                <span
                                    class="notification-badge badge-<?php echo $iconClass; ?>"><?php echo ucfirst($notification['type'] ?? 'info'); ?></span>
                                <?php if (($notification['priority'] ?? '') === 'high'): ?>
                                    <span class="notification-badge badge-high"><i class="fas fa-exclamation mr-1"></i>High</span>
                                <?php endif; ?>
                                <?php if (!$notification['is_read']): ?>
                                    <span class="notification-badge badge-unread">New</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-gray-600 text-sm mb-2">
                                <?php echo nl2br(htmlspecialchars($notification['message'])); ?>
                            </p>
                            <?php if (!empty($notification['action_url']) && !empty($notification['action_text'])): ?>
                                <a href="<?php echo htmlspecialchars($notification['action_url']); ?>"
                                    class="inline-flex items-center text-sm font-medium text-teal-600 hover:text-teal-700">
                                    <?php echo htmlspecialchars($notification['action_text']); ?> <i
                                        class="fas fa-arrow-right ml-1"></i>
                                </a>
                            <?php endif; ?>
                            <div class="text-xs text-gray-400 mt-2">
                                <i
                                    class="far fa-clock mr-1"></i><?php echo date('M j, Y \a\t g:i A', strtotime($notification['created_at'])); ?>
                            </div>
                        </div>
                        <div class="flex items-center gap-1">
                            <?php if (!$notification['is_read']): ?>
                                <form method="post">
                                    <input type="hidden" name="action" value="mark_read">
                                    <input type="hidden" name="notification_id" value="<?php echo $notification['id']; ?>">
                                    <input type="hidden" name="csrf_token"
                                        value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
                                    <button type="submit" class="btn-action text-teal-600" title="Mark as read"><i
                                            class="fas fa-check"></i></button>
                                </form>
                            <?php endif; ?>
                            <form method="post" onsubmit="return confirm('Delete this notification?')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="notification_id" value="<?php echo $notification['id']; ?>">
                                <input type="hidden" name="csrf_token"
                                    value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
                                <button type="submit" class="btn-action delete text-gray-400" title="Delete"><i
                                        class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?>"><i class="fas fa-chevron-left mr-1"></i>Prev</a>
                <?php endif; ?>
                <span>Page <?php echo $page; ?> of <?php echo $totalPages; ?></span>
                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?php echo $page + 1; ?>">Next<i class="fas fa-chevron-right ml-1"></i></a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
