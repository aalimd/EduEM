<?php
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

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                <i class="fas fa-users text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Assigned Students</p>
                <p class="text-2xl font-bold"><?php echo (int) $assignedStudents; ?></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                <i class="fas fa-book text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Active Courses</p>
                <p class="text-2xl font-bold"><?php echo (int) $activeCourses; ?></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                <i class="fas fa-star-half-alt text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Pending Reviews</p>
                <p class="text-2xl font-bold"><?php echo (int) $pendingReviews; ?></p>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-medium text-gray-900">Recent Student Assignments</h2>
    </div>
    <div class="divide-y divide-gray-200">
        <?php if (empty($recentActivities)): ?>
            <div class="px-6 py-4 text-center text-gray-500">
                No recent assignments found.
            </div>
        <?php else: ?>
            <?php foreach ($recentActivities as $activity): ?>
                <div class="px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                            <i class="fas fa-user-graduate text-blue-600"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-sm font-medium text-gray-900">
                                <?php echo htmlspecialchars($activity['first_name'] . ' ' . $activity['last_name'], ENT_QUOTES, 'UTF-8'); ?>
                            </h3>
                            <p class="text-xs text-gray-500">
                                <?php echo htmlspecialchars($activity['username'], ENT_QUOTES, 'UTF-8'); ?></p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-900">
                            <?php echo htmlspecialchars($activity['course_title'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <p class="text-xs text-gray-500"><?php echo date('M j, Y', strtotime($activity['assignment_date'])); ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>
