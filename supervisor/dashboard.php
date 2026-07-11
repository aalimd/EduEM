<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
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
<link rel="stylesheet" href="<?php echo $basePath ?? '../'; ?>assets/css/dashboard.css">

<div class="dashboard-container">
    <!-- Welcome Banner for Supervisor -->
    <div class="welcome-banner supervisor-banner mb-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1>Welcome back, <?php echo htmlspecialchars($user['first_name'] ?? 'Supervisor', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>! 👁️</h1>
                <p class="text-lg">Oversee all platform activities and monitor mentors</p>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-binoculars text-6xl opacity-50"></i>
            </div>
        </div>
        <div class="welcome-stats">
            <div class="welcome-stat">
                <div class="welcome-stat-value"><?php echo $totalMentors; ?></div>
                <div class="welcome-stat-label">Total Mentors</div>
            </div>
            <div class="welcome-stat">
                <div class="welcome-stat-value"><?php echo $totalStudents; ?></div>
                <div class="welcome-stat-label">Total Students</div>
            </div>
            <div class="welcome-stat">
                <div class="welcome-stat-value"><?php echo $activeCourses; ?></div>
                <div class="welcome-stat-label">Active Courses</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <a href="mentors.php" class="quick-action purple">
            <i class="fas fa-chalkboard-teacher"></i>
            <span class="font-medium">Manage Mentors</span>
            <span class="text-xs text-secondary mt-1">Review mentor performance</span>
        </a>
        <a href="students.php" class="quick-action blue">
            <i class="fas fa-user-graduate"></i>
            <span class="font-medium">Monitor Students</span>
            <span class="text-xs text-secondary mt-1">Check overall demographics</span>
        </a>
        <a href="progress.php" class="quick-action green">
            <i class="fas fa-chart-bar"></i>
            <span class="font-medium">Progress Overview</span>
            <span class="text-xs text-secondary mt-1">Review platform-wide learning data</span>
        </a>
    </div>

    <!-- Supervisor Widgets -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Recent User Registrations -->
        <div class="chart-card h-full">
            <h3 class="mb-4"><i class="fas fa-user-plus text-green-500 mr-2"></i>Recent User Registrations</h3>
            
            <?php if (empty($recentActivities)): ?>
                <div class="empty-state">
                    <i class="fas fa-users-slash"></i>
                    <p class="text-primary mt-2">No recent registrations found.</p>
                </div>
            <?php else: ?>
                <div class="flow-root mt-4">
                    <ul role="list">
                        <?php foreach ($recentActivities as $activity): ?>
                            <li class="timeline-item">
                                <div class="timeline-avatar <?php echo htmlspecialchars($activity['role'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
                                    <i class="fas fa-user text-white text-sm"></i>
                                </div>
                                <div class="flex-1 flex justify-between items-center pl-3">
                                    <div>
                                        <p class="text-sm text-primary font-medium">
                                            <?php echo htmlspecialchars($activity['first_name'] . ' ' . $activity['last_name'], ENT_QUOTES, 'UTF-8'); ?>
                                        </p>
                                        <p class="text-xs text-secondary">
                                            <?php echo htmlspecialchars($activity['username'], ENT_QUOTES, 'UTF-8'); ?> 
                                            (<span class="capitalize"><?php echo htmlspecialchars($activity['role'], ENT_QUOTES, 'UTF-8'); ?></span>)
                                        </p>
                                    </div>
                                    <div class="text-right text-xs text-tertiary whitespace-nowrap">
                                        <?php echo date('M j, Y', strtotime($activity['created_at'])); ?>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>

        <!-- Key Metrics (Placeholder for actual charts later) -->
        <div class="chart-card h-full flex flex-col">
            <h3 class="mb-4"><i class="fas fa-chart-pie text-purple-500 mr-2"></i>Engagement Overview</h3>
            <div class="flex-grow flex items-center justify-center dashboard-grid">
                 <div class="grid grid-cols-2 gap-4 w-full">
                     <div class="stat-card cyan">
                         <div class="stat-icon cyan"><i class="fas fa-layer-group"></i></div>
                         <div class="stat-value"><?php echo $activeCourses; ?></div>
                         <div class="stat-label">Active Catalogs</div>
                     </div>
                     <div class="stat-card pink">
                         <div class="stat-icon pink"><i class="fas fa-user-shield"></i></div>
                         <div class="stat-value"><?php echo $totalMentors; ?></div>
                         <div class="stat-label">Verified Mentors</div>
                     </div>
                 </div>
            </div>
            <div class="mt-4 text-center">
                 <a href="progress.php" class="text-purple-600 hover:text-purple-800 text-sm font-medium">View Full Progress Dashboard &rarr;</a>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
