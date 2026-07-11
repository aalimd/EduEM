<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Instructor Course Analytics
 * Deep dive into course performance
 */

	require_once '../includes/auth.php';

	$user = getCurrentUser();

	// Check role
	if (!$user || ($user['role'] !== 'instructor' && $user['role'] !== 'admin')) {
	    header('Location: ../auth/login.php');
	    exit;
	}

	// Enforce full account activation before rendering anything
	requireFullActivation();

	$db = getDB();
	$courseId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

	if ($courseId === 0) {
	    header('Location: courses.php');
	    exit;
	}

// Fetch Course Info
$course = [];
try {
    if ($user['role'] === 'admin') {
        $stmt = $db->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->execute([$courseId]);
    } else {
        $stmt = $db->prepare("SELECT * FROM courses WHERE id = ? AND instructor_id = ?");
        $stmt->execute([$courseId, $user['id']]);
    }
    $course = $stmt->fetch();
	} catch (Exception $e) {
	    error_log("Error fetching course: " . $e->getMessage());
	}

	if (!$course) {
	    $pageTitle = 'Course Analytics';
	    require_once '../includes/header.php';
	    echo '<div class="max-w-7xl mx-auto px-4 py-8"><div class="bg-red-50 text-red-700 p-4 rounded-lg">Course not found.</div></div>';
	    require_once '../includes/footer.php';
	    exit;
	}

	$pageTitle = 'Course Analytics';
	require_once '../includes/header.php';

	// 1. Completion Distribution
	$completionStats = [];
	try {
	    $stmt = $db->prepare("
        SELECT 
            completion_status, 
            COUNT(*) as count 
        FROM enrollments 
        WHERE course_id = ? 
        GROUP BY completion_status
    ");
    $stmt->execute([$courseId]);
    $completionStats = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
} catch (Exception $e) {
    error_log("Error fetching completion stats: " . $e->getMessage());
}

$completed = $completionStats['completed'] ?? 0;
$inProgress = $completionStats['in_progress'] ?? 0;
$total = $completed + $inProgress;
$completionRate = $total > 0 ? round(($completed / $total) * 100) : 0;

	// 2. Engagement (Active in last 7 days)
	$activeCount = 0;
	try {
	    $stmt = $db->prepare("
	        SELECT COUNT(DISTINCT student_id)
	        FROM enrollments
	        WHERE course_id = ?
	        AND last_accessed >= DATE_SUB(NOW(), INTERVAL 7 DAY)
	    ");
	    $stmt->execute([$courseId]);
	    $activeCount = $stmt->fetchColumn();
	} catch (Exception $e) {
    $activeCount = 0;
}

	// 3. Top Students (by completion rate)
	$topStudents = [];
	try {
	    $stmt = $db->prepare("
	        SELECT 
	            u.first_name, 
	            u.last_name, 
	            u.email,
	            COALESCE(e.progress_percentage, 0) as completion_rate,
	            e.last_accessed
	        FROM enrollments e
	        JOIN users u ON e.student_id = u.id
	        WHERE e.course_id = ?
	        ORDER BY e.progress_percentage DESC, e.last_accessed DESC
	        LIMIT 5
	    ");
	    $stmt->execute([$courseId]);
	    $topStudents = $stmt->fetchAll();
	} catch (Exception $e) {
    $topStudents = [];
}

?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="course_detail.php?id=<?php echo $courseId; ?>"
            class="text-gray-600 hover:text-gray-900 flex items-center mb-4">
            <i class="fas fa-arrow-left mr-2"></i> Back to Course Details
        </a>
        <h1 class="text-3xl font-bold text-gray-900">Analytics: <?php echo htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h1>
    </div>

    <!-- Key Metrics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
            <h3 class="text-gray-500 text-sm font-medium uppercase">Active Learners (7d)</h3>
            <p class="text-3xl font-bold text-gray-900 mt-2"><?php echo $activeCount; ?></p>
            <p class="text-sm text-gray-400 mt-1">Students active this week</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
            <h3 class="text-gray-500 text-sm font-medium uppercase">Completion Rate</h3>
            <p class="text-3xl font-bold text-gray-900 mt-2"><?php echo $completionRate; ?>%</p>
            <p class="text-sm text-gray-400 mt-1"><?php echo $completed; ?> completed / <?php echo $total; ?> enrolled
            </p>
        </div>
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
            <h3 class="text-gray-500 text-sm font-medium uppercase">Avg. Time to Complete</h3>
            <p class="text-3xl font-bold text-gray-900 mt-2">--</p>
            <p class="text-sm text-gray-400 mt-1">Not enough data</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Distribution Chart (CSS) -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Status Distribution</h3>

            <?php if ($total === 0): ?>
                <p class="text-gray-500 text-center py-8">No data available</p>
            <?php else: ?>
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="text-sm font-medium text-green-700">Completed</span>
                            <span class="text-sm font-medium text-green-700"><?php echo $completed; ?></span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-4">
                            <div class="bg-green-600 h-4 rounded-full"
                                style="width: <?php echo ($completed / $total) * 100; ?>%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="text-sm font-medium text-blue-700">In Progress</span>
                            <span class="text-sm font-medium text-blue-700"><?php echo $inProgress; ?></span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-4">
                            <div class="bg-blue-600 h-4 rounded-full"
                                style="width: <?php echo ($inProgress / $total) * 100; ?>%"></div>
                        </div>
                    </div>
                </div>

                <div class="mt-8">
                    <h4 class="text-sm font-medium text-gray-500 mb-2">Trend (Mock Data)</h4>
                    <div class="flex items-end justify-between h-32 space-x-2">
                        <div class="w-full bg-blue-100 rounded-t hover:bg-blue-200 transition-colors" style="height: 30%">
                        </div>
                        <div class="w-full bg-blue-100 rounded-t hover:bg-blue-200 transition-colors" style="height: 45%">
                        </div>
                        <div class="w-full bg-blue-100 rounded-t hover:bg-blue-200 transition-colors" style="height: 40%">
                        </div>
                        <div class="w-full bg-blue-100 rounded-t hover:bg-blue-200 transition-colors" style="height: 60%">
                        </div>
                        <div class="w-full bg-blue-100 rounded-t hover:bg-blue-200 transition-colors" style="height: 75%">
                        </div>
                        <div class="w-full bg-blue-100 rounded-t hover:bg-blue-200 transition-colors" style="height: 50%">
                        </div>
                        <div class="w-full bg-blue-500 rounded-t shadow-md"
                            style="height: <?php echo min(100, $activeCount * 10 + 20); ?>%"></div>
                    </div>
                    <div class="flex justify-between text-xs text-gray-400 mt-2">
                        <span>6 days ago</span>
                        <span>Today</span>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Top Students -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Top Performers</h3>

            <?php if (empty($topStudents)): ?>
                <p class="text-gray-500 text-center py-8">No students found.</p>
            <?php else: ?>
                <div class="overflow-hidden">
                    <ul class="divide-y divide-gray-200">
                        <?php foreach ($topStudents as $index => $s): ?>
                            <li class="py-4 flex items-center justify-between">
                                <div class="flex items-center">
                                    <span
                                        class="flex-shrink-0 h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center text-xs font-bold text-gray-500">
                                        <?php echo $index + 1; ?>
                                    </span>
                                    <div class="ml-4">
                                        <p class="text-sm font-medium text-gray-900">
                                            <?php echo htmlspecialchars($s['first_name'] . ' ' . $s['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                        </p>
                                        <p class="text-xs text-gray-500"><?php echo htmlspecialchars($s['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <?php echo $s['completion_rate']; ?>%
                                    </span>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
