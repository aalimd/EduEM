<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once '../config/env.php';
require_once '../includes/session_manager.php';
require_once '../includes/auth.php';
require_once dirname(__FILE__) . '/../includes/error_handler.php';

SessionManager::initialize();

$pageTitle = 'Mentor Dashboard';

// Get user before loading header
$user = getCurrentUser();

// Check role BEFORE loading header to prevent "headers already sent" error
// Admin can access all mentor functions
if (!$user || ($user['role'] !== 'mentor' && $user['role'] !== 'admin')) {
    $redirects = [
        'admin' => '../admin/dashboard.php',
        'instructor' => '../instructor/dashboard.php',
        'supervisor' => '../supervisor/dashboard.php',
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
$assignedStudents = 0;
$activeCourses = 0;
$pendingReviews = 0;
$recentActivities = [];

try {
    $db = getDB();

	    // Get assigned students count
	    $stmt = $db->prepare("SELECT COUNT(DISTINCT student_id) as count FROM mentor_assignments WHERE mentor_id = ?");
	    $stmt->execute([$user['id']]);
	    $result = $stmt->fetch();
	    $assignedStudents = $result ? (int) $result['count'] : 0;

    // Get active courses count (simplified)
    $stmt = $db->query("SELECT COUNT(*) as count FROM courses WHERE is_active = 1");
    $result = $stmt->fetch();
	    $activeCourses = $result ? (int) $result['count'] : 0;
	
	    // Get pending reviews count (simplified)
	    // NOTE: No explicit "review" tracking exists in the current schema.
	    // Treat recent course completions for assigned students as items that may need review.
	    $stmt = $db->prepare("
	        SELECT COUNT(*) as count
	        FROM mentor_assignments ma
	        JOIN enrollments e ON ma.student_id = e.student_id
	        WHERE ma.mentor_id = ?
	          AND e.completion_status = 'completed'
	          AND e.completion_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
	    ");
	    $stmt->execute([$user['id']]);
	    $result = $stmt->fetch();
	    $pendingReviews = $result ? (int) $result['count'] : 0;
	
	    // Get recent activities (last 10 student assignments)
	    $stmt = $db->prepare("
	        SELECT
	            u.username,
	            u.first_name,
	            u.last_name,
	            COALESCE(c.title, 'Student Assignment') as course_title,
	            ma.assignment_date
	        FROM mentor_assignments ma
	        JOIN users u ON ma.student_id = u.id
	        LEFT JOIN courses c ON ma.course_id = c.id
	        WHERE ma.mentor_id = ?
	        ORDER BY ma.assignment_date DESC
	        LIMIT 10
	    ");
	    $stmt->execute([$user['id']]);
	    $recentActivities = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log("Database error in mentor dashboard: " . $e->getMessage());
    $error = "Error loading dashboard data. Please try again later.";
} catch (Exception $e) {
    error_log("Error in mentor dashboard: " . $e->getMessage());
    $error = "An unexpected error occurred. Please try again later.";
}
?>
<link rel="stylesheet" href="<?php echo $basePath ?? '../'; ?>assets/css/dashboard.css">

<div class="dashboard-container">
    <!-- Welcome Banner for Mentor -->
    <div class="welcome-banner mentor-banner mb-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1>Welcome back, <?php echo htmlspecialchars($user['first_name'] ?? 'Mentor', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>! 🌟</h1>
                <p class="text-lg">Guide your students and review their learning progress</p>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-hands-helping text-6xl opacity-50"></i>
            </div>
        </div>
        <div class="welcome-stats">
            <div class="welcome-stat">
                <div class="welcome-stat-value"><?php echo $assignedStudents; ?></div>
                <div class="welcome-stat-label">Assigned Students</div>
            </div>
            <div class="welcome-stat">
                <div class="welcome-stat-value"><?php echo $activeCourses; ?></div>
                <div class="welcome-stat-label">Active Courses</div>
            </div>
            <div class="welcome-stat">
                <div class="welcome-stat-value"><?php echo $pendingReviews; ?></div>
                <div class="welcome-stat-label">Pending Reviews</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <a href="students.php" class="quick-action orange">
            <i class="fas fa-users"></i>
            <span class="font-medium">My Students</span>
            <span class="text-xs text-secondary mt-1">View your assigned mentees</span>
        </a>
        <a href="student_progress.php" class="quick-action green">
            <i class="fas fa-clipboard-check"></i>
            <span class="font-medium">Student Progress</span>
            <span class="text-xs text-secondary mt-1">Review mentee performance</span>
        </a>
        <a href="notifications.php" class="quick-action blue">
            <i class="fas fa-bell"></i>
            <span class="font-medium">Notifications</span>
            <span class="text-xs text-secondary mt-1">See updates and alerts</span>
        </a>
    </div>

    <!-- Mentor Widgets -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Recent Student Assignments -->
        <div class="chart-card h-full">
            <h3 class="mb-4"><i class="fas fa-link text-orange-500 mr-2"></i>Recent Student Assignments</h3>
            
            <?php if (empty($recentActivities)): ?>
                <div class="empty-state">
                    <i class="fas fa-user-slash"></i>
                    <p class="text-primary mt-2">No recent assignments found.</p>
                </div>
            <?php else: ?>
                <div class="flow-root mt-4">
                    <ul role="list">
                        <?php foreach ($recentActivities as $activity): ?>
                            <li class="timeline-item">
                                <div class="timeline-avatar student">
                                    <i class="fas fa-user-graduate text-white text-sm"></i>
                                </div>
                                <div class="flex-1 flex justify-between items-center pl-3">
                                    <div>
                                        <p class="text-sm text-primary font-medium">
                                            <?php echo htmlspecialchars($activity['first_name'] . ' ' . $activity['last_name'], ENT_QUOTES, 'UTF-8'); ?>
                                        </p>
                                        <p class="text-xs text-secondary">
                                            <?php echo htmlspecialchars($activity['course_title'], ENT_QUOTES, 'UTF-8'); ?>
                                        </p>
                                    </div>
                                    <div class="text-right text-xs text-tertiary whitespace-nowrap">
                                        <?php echo date('M j, Y', strtotime($activity['assignment_date'])); ?>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>

        <!-- Action Items (Alerts) -->
        <div class="chart-card h-full flex flex-col">
            <h3 class="mb-4"><i class="fas fa-bell text-blue-500 mr-2"></i>Action Items</h3>
            <div class="flex-grow">
                 <?php if ($pendingReviews > 0): ?>
                     <div class="alert-card warning pulse">
                         <div class="alert-icon"><i class="fas fa-star-half-alt"></i></div>
                         <div>
                              <p class="text-sm font-bold text-gray-900 dark:text-gray-100">Pending Reviews!</p>
                              <p class="text-xs text-gray-700 dark:text-gray-300">You have <?php echo $pendingReviews; ?> student completion(s) waiting for review.</p>
                         </div>
                     </div>
                 <?php else: ?>
                     <div class="alert-card success">
                         <div class="alert-icon"><i class="fas fa-check-double"></i></div>
                         <div>
                              <p class="text-sm font-bold text-gray-900 dark:text-gray-100">All Caught Up</p>
                              <p class="text-xs text-gray-700 dark:text-gray-300">Great job! You have no pending reviews at the moment.</p>
                         </div>
                     </div>
                 <?php endif; ?>
                 
                 <!-- Generic Info Cards representing messages or other systems -->
                 <div class="alert-card info mt-2">
                     <div class="alert-icon"><i class="fas fa-info"></i></div>
                     <div>
                          <p class="text-sm font-bold text-gray-900 dark:text-gray-100">Mentorship Guidelines Updated</p>
                          <p class="text-xs text-gray-700 dark:text-gray-300">Check the resource center for latest guidelines.</p>
                     </div>
                 </div>
            </div>
            <div class="mt-4 text-center border-t border-gray-100 dark:border-gray-800 pt-4">
                 <a href="students.php" class="text-orange-600 hover:text-orange-800 text-sm font-medium">View All Students &rarr;</a>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
