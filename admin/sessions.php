<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Session Management
 * Admin interface for viewing and managing active sessions
 */

require_once '../includes/auth.php';
checkRole('admin');

$pageTitle = 'Session Management';

$db = getDB();
$error = '';
$success = '';

// Handle session actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    requireCSRFToken();
    try {
        if ($_POST['action'] === 'invalidate_session' && isset($_POST['session_id'])) {
            $sessionId = (int) $_POST['session_id'];

            // Mark inactive (actual logout happens on next request via SessionManager DB check)
            $stmt = $db->prepare("UPDATE sessions SET is_active = 0, last_activity = NOW() WHERE id = ?");
            $stmt->execute([$sessionId]);

            $success = 'Session invalidated successfully.';

            // If it's the current session, redirect to login
            if (isset($_SESSION['session_id']) && $_SESSION['session_id'] == $sessionId) {
                header('Location: ../auth/logout.php');
                exit;
            }
        } elseif ($_POST['action'] === 'invalidate_user_sessions' && isset($_POST['user_id'])) {
            $userId = (int) $_POST['user_id'];

            // Mark all sessions for this user inactive except current session
            $currentSessionId = $_SESSION['session_id'] ?? null;
            if ($currentSessionId) {
                $stmt = $db->prepare("UPDATE sessions SET is_active = 0, last_activity = NOW() WHERE user_id = ? AND id != ?");
                $stmt->execute([$userId, $currentSessionId]);
            } else {
                $stmt = $db->prepare("UPDATE sessions SET is_active = 0, last_activity = NOW() WHERE user_id = ?");
                $stmt->execute([$userId]);
            }

            $success = 'All user sessions invalidated successfully.';
        } elseif ($_POST['action'] === 'cleanup_expired') {
            // Delete expired sessions (inactive or last activity older than 24 hours)
            $stmt = $db->prepare("DELETE FROM sessions WHERE is_active = 0 OR last_activity < DATE_SUB(NOW(), INTERVAL 24 HOUR)");
            $deleted = $stmt->execute();

            $success = $stmt->rowCount() . ' expired sessions cleaned up.';
        }
    } catch (Exception $e) {
        $error = ($e instanceof PDOException)
            ? 'Database operation failed. Please try again.'
            : ('Error: ' . $e->getMessage());
        error_log("Session management error: " . $e->getMessage());
    }
}

// Get active sessions with user info
try {
    $query = "SELECT s.*, u.first_name, u.last_name, u.email, u.role
              FROM sessions s
              LEFT JOIN users u ON s.user_id = u.id
              WHERE s.is_active = 1 AND s.last_activity > DATE_SUB(NOW(), INTERVAL 24 HOUR)
              ORDER BY s.last_activity DESC";
    $stmt = $db->query($query);
    $activeSessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $activeSessions = [];
    error_log("Error fetching sessions: " . $e->getMessage());
}

// Get session statistics
try {
    $statsQuery = "SELECT
        COUNT(*) as total_active,
        COUNT(CASE WHEN last_activity > DATE_SUB(NOW(), INTERVAL 5 MINUTE) THEN 1 END) as active_last_5min,
        COUNT(CASE WHEN last_activity > DATE_SUB(NOW(), INTERVAL 1 HOUR) THEN 1 END) as active_last_hour,
        COUNT(DISTINCT user_id) as unique_users
        FROM sessions WHERE is_active = 1 AND last_activity > DATE_SUB(NOW(), INTERVAL 24 HOUR)";
    $stmt = $db->query($statsQuery);
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $stats = ['total_active' => 0, 'active_last_5min' => 0, 'active_last_hour' => 0, 'unique_users' => 0];
}

// Get expired sessions count
try {
    $stmt = $db->query("SELECT COUNT(*) as expired_count FROM sessions WHERE is_active = 0 OR last_activity < DATE_SUB(NOW(), INTERVAL 24 HOUR)");
    $expiredStats = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    $expiredCount = (int) ($expiredStats['expired_count'] ?? 0);
} catch (Exception $e) {
    $expiredCount = 0;
}

require_once '../includes/header.php';
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800"><?php echo $pageTitle; ?></h1>
        <p class="text-gray-600 mt-2">Monitor and manage active user sessions</p>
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
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Active Sessions</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo number_format($stats['total_active']); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-clock text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Active (5 min)</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo number_format($stats['active_last_5min']); ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-2 bg-purple-100 rounded-lg">
                    <i class="fas fa-user-clock text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Active (1 hour)</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo number_format($stats['active_last_hour']); ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-2 bg-orange-100 rounded-lg">
                    <i class="fas fa-user-friends text-orange-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Unique Users</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo number_format($stats['unique_users']); ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
	        <h2 class="text-lg font-semibold text-gray-800 mb-4">Maintenance Actions</h2>
	        <div class="flex flex-wrap gap-4">
	            <form method="post" class="inline">
	                <?php echo csrfTokenField(); ?>
	                <input type="hidden" name="action" value="cleanup_expired">
	                <button type="submit" onclick="return confirm('Are you sure you want to clean up expired sessions?')"
	                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
	                    <i class="fas fa-trash mr-2"></i>Cleanup Expired Sessions (<?php echo $expiredCount; ?>)
                </button>
            </form>
        </div>
    </div>

    <!-- Active Sessions Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800">Active Sessions</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP
                            Address</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User
                            Agent</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last
                            Activity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Expires</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($activeSessions as $session): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                                            <i class="fas fa-user text-gray-600"></i>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            <?php echo htmlspecialchars(($session['first_name'] ?? '') . ' ' . ($session['last_name'] ?? '')); ?>
                                            <?php if ($session['role']): ?>
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 ml-2">
                                                    <?php echo htmlspecialchars(ucfirst($session['role'])); ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            <?php echo htmlspecialchars($session['email'] ?? 'Unknown'); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo htmlspecialchars($session['ip_address'] ?? 'Unknown'); ?>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate"
                                title="<?php echo htmlspecialchars($session['user_agent'] ?? ''); ?>">
                                <?php echo htmlspecialchars(substr($session['user_agent'] ?? '', 0, 50) . (strlen($session['user_agent'] ?? '') > 50 ? '...' : '')); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo date('M j, Y H:i', strtotime($session['last_activity'])); ?>
                                <div class="text-xs text-gray-400">
                                    <?php echo timeAgo(strtotime($session['last_activity'])); ?> ago
                                </div>
	                            </td>
	                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
	                                <?php
	                                $last = strtotime($session['last_activity'] ?? '') ?: 0;
	                                echo $last ? date('M j, Y H:i', $last + 1800) : '-';
	                                ?>
	                            </td>
	                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
	                                <?php if (($session['user_id'] ?? 0) != ($_SESSION['user_id'] ?? 0)): ?>
	                                    <form method="post" class="inline mr-2">
	                                        <?php echo csrfTokenField(); ?>
	                                        <input type="hidden" name="action" value="invalidate_session">
	                                        <input type="hidden" name="session_id" value="<?php echo $session['id']; ?>">
	                                        <button type="submit"
	                                            onclick="return confirm('Are you sure you want to invalidate this session?')"
	                                            class="text-red-600 hover:text-red-900">
                                            <i class="fas fa-ban"></i> Invalidate
                                        </button>
                                    </form>
	                                <?php endif; ?>
	                                <form method="post" class="inline">
	                                    <?php echo csrfTokenField(); ?>
	                                    <input type="hidden" name="action" value="invalidate_user_sessions">
	                                    <input type="hidden" name="user_id" value="<?php echo $session['user_id']; ?>">
	                                    <button type="submit"
	                                        onclick="return confirm('Are you sure you want to invalidate ALL sessions for this user?')"
	                                        class="text-orange-600 hover:text-orange-900">
                                        <i class="fas fa-user-times"></i> Invalidate All
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if (empty($activeSessions)): ?>
            <div class="px-6 py-4 text-center text-gray-500">
                No active sessions found.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
// Helper function for time ago
function timeAgo($timestamp)
{
    $diff = time() - $timestamp;

    if ($diff < 60) {
        return $diff . ' seconds';
    } elseif ($diff < 3600) {
        return floor($diff / 60) . ' minutes';
    } elseif ($diff < 86400) {
        return floor($diff / 3600) . ' hours';
    } else {
        return floor($diff / 86400) . ' days';
    }
}
?>

<?php require_once '../includes/footer.php'; ?>
