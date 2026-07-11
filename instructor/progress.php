<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Instructor Progress Tracking
 * Allow instructors to view student progress across their courses
 */

require_once '../includes/auth.php';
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
	
	$pageTitle = 'Student Progress';
	require_once '../includes/header.php';

$user = getCurrentUser();
$db = getDB();

// Get course progress statistics
	$courseStats = [];
	try {
	    $stmt = $db->prepare("
	        SELECT
	            c.id,
	            c.title,
	            COUNT(DISTINCT e.student_id) as enrolled_students,
	            COUNT(DISTINCT CASE WHEN e.completion_status = 'completed' THEN e.student_id END) as completed_students,
	            ROUND(
	                CASE
	                    WHEN COUNT(DISTINCT e.student_id) > 0
	                    THEN (COUNT(DISTINCT CASE WHEN e.completion_status = 'completed' THEN e.student_id END) / COUNT(DISTINCT e.student_id)) * 100
	                    ELSE 0
	                END, 1
	            ) as completion_rate
	        FROM courses c
	        LEFT JOIN enrollments e ON c.id = e.course_id
	        WHERE c.instructor_id = ?
	        GROUP BY c.id, c.title
	        ORDER BY c.title
	    ");
	    $stmt->execute([$user['id']]);
    $courseStats = $stmt->fetchAll();
} catch (Exception $e) {
    error_log("Error fetching course stats: " . $e->getMessage());
}

// Get recent student activities
	$recentActivities = [];
	try {
	    $stmt = $db->prepare("
	        SELECT
	            u.first_name,
	            u.last_name,
	            c.title as course_title,
	            e.completion_status as status,
	            e.last_accessed,
	            CASE
	                WHEN e.completion_status = 'completed' THEN 'completed this course'
	                WHEN e.last_accessed >= DATE_SUB(NOW(), INTERVAL 1 HOUR) THEN 'is actively studying'
	                ELSE 'last accessed the course'
	            END as activity_description
	        FROM enrollments e
	        JOIN courses c ON e.course_id = c.id
	        JOIN users u ON e.student_id = u.id
	        WHERE c.instructor_id = ?
	        ORDER BY e.last_accessed DESC
	        LIMIT 20
	    ");
	    $stmt->execute([$user['id']]);
	    $recentActivities = $stmt->fetchAll();
} catch (Exception $e) {
    error_log("Error fetching recent activities: " . $e->getMessage());
}
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Student Progress</h1>
        <p class="text-gray-600 mt-2">Monitor student engagement and completion rates</p>
    </div>

    <!-- Course Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <?php
        $totalEnrolled = array_sum(array_column($courseStats, 'enrolled_students'));
        $totalCompleted = array_sum(array_column($courseStats, 'completed_students'));
        $avgCompletionRate = count($courseStats) > 0 ? round(array_sum(array_column($courseStats, 'completion_rate')) / count($courseStats), 1) : 0;
        ?>
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-users text-3xl text-blue-500"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-medium text-gray-900"><?php echo $totalEnrolled; ?></h3>
                    <p class="text-sm text-gray-500">Total Enrolled</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-3xl text-green-500"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-medium text-gray-900"><?php echo $totalCompleted; ?></h3>
                    <p class="text-sm text-gray-500">Completed</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-chart-line text-3xl text-purple-500"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-medium text-gray-900"><?php echo $avgCompletionRate; ?>%</h3>
                    <p class="text-sm text-gray-500">Avg Completion</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-book-open text-3xl text-orange-500"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-medium text-gray-900"><?php echo count($courseStats); ?></h3>
                    <p class="text-sm text-gray-500">Active Courses</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Course Progress Table -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-900">Course Progress</h2>
            </div>

            <?php if (empty($courseStats)): ?>
                <div class="px-6 py-8 text-center text-gray-500">
                    <i class="fas fa-chart-bar text-4xl mb-4"></i>
                    <p>No course data available</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Course</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Enrolled</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Completed</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Rate</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($courseStats as $course): ?>
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900 max-w-xs truncate"
                                            title="<?php echo htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
                                            <?php echo htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php echo $course['enrolled_students']; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php echo $course['completed_students']; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                                <div class="bg-blue-600 h-2 rounded-full"
                                                    style="width: <?php echo $course['completion_rate']; ?>%"></div>
                                            </div>
                                            <span
                                                class="text-sm text-gray-900"><?php echo $course['completion_rate']; ?>%</span>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Recent Activities -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-900">Recent Student Activities</h2>
            </div>

            <?php if (empty($recentActivities)): ?>
                <div class="px-6 py-8 text-center text-gray-500">
                    <i class="fas fa-history text-4xl mb-4"></i>
                    <p>No recent activities</p>
                </div>
            <?php else: ?>
                <div class="divide-y divide-gray-200 max-h-96 overflow-y-auto">
                    <?php foreach ($recentActivities as $activity): ?>
                        <div class="px-6 py-4">
                            <div class="flex items-start">
                                <div
                                    class="flex-shrink-0 w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                                    <i class="fas fa-user text-blue-600 text-xs"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-gray-900">
                                        <span
                                            class="font-medium"><?php echo htmlspecialchars($activity['first_name'] . ' ' . $activity['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                                        <?php echo htmlspecialchars($activity['activity_description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        <?php echo htmlspecialchars($activity['course_title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> •
                                        <?php echo date('M j, g:i A', strtotime($activity['last_accessed'])); ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
