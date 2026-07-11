<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once '../includes/auth.php';
$user = getCurrentUser();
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

	$pageTitle = 'Student Progress';
	// Enforce full account activation before rendering anything
	requireFullActivation();
	
	require_once '../includes/header.php';

$user = getCurrentUser();

	try {
	    $db = getDB();
	
	    // Get progress statistics for assigned students
	    $stmt = $db->prepare("SELECT COUNT(DISTINCT ma.student_id) as total_students FROM mentor_assignments ma WHERE ma.mentor_id = ?");
	    $stmt->execute([$user['id']]);
	    $totalStudents = (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['total_students'] ?? null);
	
	    // Students (assigned to this mentor) who have at least one completed course
	    $stmt = $db->prepare("
	        SELECT COUNT(DISTINCT ma.student_id) as completed_students
	        FROM mentor_assignments ma
	        JOIN enrollments e ON ma.student_id = e.student_id
	        WHERE ma.mentor_id = ?
	          AND e.completion_status = 'completed'
	    ");
	    $stmt->execute([$user['id']]);
	    $completedStudents = (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['completed_students'] ?? null);

    $completionRate = $totalStudents > 0 ? round(($completedStudents / $totalStudents) * 100, 1) : 0;

	    // Get recent activity for assigned students
	    $stmt = $db->prepare("
	        SELECT
	            u.first_name,
	            u.last_name,
	            c.title,
	            e.completion_status,
	            e.completion_date,
	            COALESCE(e.last_accessed, e.updated_at, e.enrollment_date) as last_accessed
	        FROM mentor_assignments ma
	        JOIN users u ON ma.student_id = u.id
	        JOIN enrollments e ON u.id = e.student_id
	        JOIN courses c ON e.course_id = c.id
	        WHERE ma.mentor_id = ?
	        ORDER BY COALESCE(e.last_accessed, e.updated_at, e.enrollment_date) DESC
	        LIMIT 10
	    ");
	    $stmt->execute([$user['id']]);
	    $recentActivity = $stmt->fetchAll();

} catch (PDOException $e) {
    $error = "Error loading progress data.";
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
                <p class="text-sm text-gray-500">Completion Rate</p>
                <p class="text-2xl font-bold"><?php echo $completionRate; ?>%</p>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-medium text-gray-900">Recent Student Activity</h2>
    </div>
    <div class="divide-y divide-gray-200">
        <?php if (empty($recentActivity)): ?>
            <div class="px-6 py-4 text-center text-gray-500">
                No recent activity from your students.
            </div>
        <?php else: ?>
            <?php foreach ($recentActivity as $activity): ?>
                <div class="px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                <i class="fas fa-user text-blue-600"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($activity['first_name'] . ' ' . $activity['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </h3>
                                <p class="text-sm text-gray-500">
                                    <?php echo htmlspecialchars($activity['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </p>
                            </div>
                        </div>
	                        <div class="flex items-center">
	                            <?php if (($activity['completion_status'] ?? '') === 'completed'): ?>
	                                <span
	                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
	                                    <i class="fas fa-check-circle mr-1"></i>
	                                    Completed
	                                </span>
	                                <span class="ml-3 text-xs text-gray-500">
	                                    <?php echo !empty($activity['completion_date']) ? date('M j, Y', strtotime($activity['completion_date'])) : ''; ?>
	                                </span>
	                            <?php else: ?>
	                                <span
	                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
	                                    <i class="fas fa-clock mr-1"></i>
	                                    <?php echo ($activity['completion_status'] ?? '') === 'in_progress' ? 'In Progress' : 'Not Started'; ?>
	                                </span>
	                                <span class="ml-3 text-xs text-gray-500">
	                                    <?php echo !empty($activity['last_accessed']) ? date('M j, Y', strtotime($activity['last_accessed'])) : ''; ?>
	                                </span>
	                            <?php endif; ?>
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
