<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once '../includes/auth.php';
$user = getCurrentUser();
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

	$pageTitle = 'Progress Reports';
	// Enforce full account activation before rendering anything
	requireFullActivation();

	require_once '../includes/header.php';

try {
    $db = getDB();

    // Get overall progress statistics
    $stmt = $db->prepare("SELECT COUNT(*) as total_students FROM users WHERE role = 'student' AND is_active = 1");
    $stmt->execute();
    $totalStudents = (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['total_students'] ?? null);

	    $stmt = $db->prepare("
	        SELECT COUNT(DISTINCT e.student_id) as completed_students
	        FROM enrollments e
	        JOIN users u ON e.student_id = u.id
	        WHERE u.role = 'student'
	          AND u.is_active = 1
	          AND e.completion_status = 'completed'
	    ");
	    $stmt->execute();
	    $completedStudents = (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['completed_students'] ?? null);

    $completionRate = $totalStudents > 0 ? round(($completedStudents / $totalStudents) * 100, 1) : 0;

	    // Get recent completions
	    $stmt = $db->prepare("
	        SELECT u.first_name, u.last_name, c.title, e.completion_date
	        FROM enrollments e
	        JOIN users u ON e.student_id = u.id
	        JOIN courses c ON e.course_id = c.id
	        WHERE u.role = 'student'
	          AND u.is_active = 1
	          AND e.completion_status = 'completed'
	          AND e.completion_date IS NOT NULL
	        ORDER BY e.completion_date DESC
	        LIMIT 10
	    ");
	    $stmt->execute();
	    $recentCompletions = $stmt->fetchAll();

} catch (PDOException $e) {
    $error = "Error loading progress reports.";
}
?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                <i class="fas fa-users text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total Students</p>
                <p class="text-2xl font-bold"><?php echo $totalStudents; ?></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                <i class="fas fa-graduation-cap text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Students with Completed Courses</p>
                <p class="text-2xl font-bold"><?php echo $completedStudents; ?></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                <i class="fas fa-percentage text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Overall Completion Rate</p>
                <p class="text-2xl font-bold"><?php echo $completionRate; ?>%</p>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-medium text-gray-900">Recent Course Completions</h2>
    </div>
    <div class="divide-y divide-gray-200">
        <?php if (empty($recentCompletions)): ?>
            <div class="px-6 py-4 text-center text-gray-500">
                No recent completions.
            </div>
        <?php else: ?>
            <?php foreach ($recentCompletions as $completion): ?>
                <div class="px-6 py-4">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                            <i class="fas fa-check text-green-600"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-sm font-medium text-gray-900">
                                <?php echo htmlspecialchars($completion['first_name'] . ' ' . $completion['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                            </h3>
                            <p class="text-sm text-gray-500">
                                Completed <?php echo htmlspecialchars($completion['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                            </p>
                        </div>
                        <div class="ml-auto text-sm text-gray-500">
                            <?php echo date('M j, Y', strtotime($completion['completion_date'])); ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>
