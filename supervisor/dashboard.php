<?php
/**
 * Supervisor Dashboard - CRITICAL ACTIVATION FIRST
 * This file ensures email verification redirect works properly
 */

// CRITICAL: Load ONLY essential files first
require_once '../config/env.php';
require_once '../includes/session_manager.php';
require_once '../includes/auth.php';
require_once dirname(__FILE__) . '/../includes/error_handler.php';

SessionManager::initialize();

$pageTitle = 'Supervisor Dashboard';

// Get user before loading header
$user = getCurrentUser();

// Check role BEFORE loading header to prevent "headers already sent" error
// Admin can access all supervisor functions
if (!$user || ($user['role'] !== 'supervisor' && $user['role'] !== 'admin')) {
    $redirects = [
        'admin' => '../admin/dashboard.php',
        'instructor' => '../instructor/dashboard.php',
        'mentor' => '../mentor/dashboard.php',
        'student' => '../student/dashboard.php'
    ];
    $target = $redirects[$user['role'] ?? 'student'] ?? '../student/dashboard.php';
    header('Location: ' . $target);
    exit;
}

// Check activation BEFORE loading header
requireFullActivation();

require_once '../includes/header.php';

// Initialize variables
$totalMentors = 0;
$totalStudents = 0;
$activeCourses = 0;
$recentActivities = [];

try {
    $db = getDB();

    // Get total mentors count
    $stmt = $db->prepare("SELECT COUNT(*) as count FROM users WHERE role = ?");
    $stmt->execute(['mentor']);
    $result = $stmt->fetch();
    $totalMentors = $result ? (int) $result['count'] : 0;

    // Get total students count
    $stmt = $db->prepare("SELECT COUNT(*) as count FROM users WHERE role = ?");
    $stmt->execute(['student']);
    $result = $stmt->fetch();
    $totalStudents = $result ? (int) $result['count'] : 0;

    // Get active courses count
    $stmt = $db->prepare("SELECT COUNT(*) as count FROM courses WHERE is_active = ?");
    $stmt->execute([1]);
    $result = $stmt->fetch();
    $activeCourses = $result ? (int) $result['count'] : 0;

    // Get recent activities (last 10 user registrations)
    $stmt = $db->prepare("SELECT username, first_name, last_name, role, created_at FROM users ORDER BY created_at DESC LIMIT ?");
    $stmt->execute([10]);
    $recentActivities = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log("Database error in supervisor dashboard: " . $e->getMessage());
    $error = "Error loading dashboard data. Please try again later.";
} catch (Exception $e) {
    error_log("Error in supervisor dashboard: " . $e->getMessage());
    $error = "An unexpected error occurred. Please try again later.";
}
?>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                <i class="fas fa-chalkboard-teacher text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total Mentors</p>
                <p class="text-2xl font-bold"><?php echo (int) $totalMentors; ?></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                <i class="fas fa-user-graduate text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total Students</p>
                <p class="text-2xl font-bold"><?php echo (int) $totalStudents; ?></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                <i class="fas fa-book text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Active Courses</p>
                <p class="text-2xl font-bold"><?php echo (int) $activeCourses; ?></p>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-medium text-gray-900">Recent User Registrations</h2>
    </div>
    <div class="divide-y divide-gray-200">
        <?php if (empty($recentActivities)): ?>
            <div class="px-6 py-4 text-center text-gray-500">
                No recent activities found.
            </div>
        <?php else: ?>
            <?php foreach ($recentActivities as $activity): ?>
                <div class="px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                            <i class="fas fa-user text-blue-600"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-sm font-medium text-gray-900">
                                <?php echo htmlspecialchars($activity['first_name'] . ' ' . $activity['last_name'], ENT_QUOTES, 'UTF-8'); ?>
                            </h3>
                            <p class="text-xs text-gray-500">
                                <?php echo htmlspecialchars($activity['username'], ENT_QUOTES, 'UTF-8'); ?>
                                (<?php echo htmlspecialchars($activity['role'], ENT_QUOTES, 'UTF-8'); ?>)</p>
                        </div>
                    </div>
                    <div class="text-sm text-gray-500">
                        <?php echo date('M j, Y', strtotime($activity['created_at'])); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>