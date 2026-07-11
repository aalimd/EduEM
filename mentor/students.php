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

	$pageTitle = 'My Students';
	// Enforce full account activation before rendering anything
	requireFullActivation();
	
	require_once '../includes/header.php';

$user = getCurrentUser();

	try {
	    $db = getDB();
	
	    // Get assigned students with their progress
	    $stmt = $db->prepare("
	        SELECT
	            u.id,
	            u.first_name,
	            u.last_name,
	            u.email,
	            COUNT(DISTINCT e.course_id) as enrolled_courses,
	            COUNT(DISTINCT CASE WHEN e.completion_status = 'completed' THEN e.course_id END) as completed_courses
	        FROM mentor_assignments ma
	        JOIN users u ON ma.student_id = u.id
	        LEFT JOIN enrollments e ON u.id = e.student_id
	        WHERE ma.mentor_id = ?
	        GROUP BY u.id, u.first_name, u.last_name, u.email
	        ORDER BY u.first_name, u.last_name
	    ");
	    $stmt->execute([$user['id']]);
	    $students = $stmt->fetchAll();

} catch (PDOException $e) {
    $error = "Error loading students.";
}
?>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-medium text-gray-900">Assigned Students</h2>
    </div>
    <div class="divide-y divide-gray-200">
        <?php if (empty($students)): ?>
            <div class="px-6 py-4 text-center text-gray-500">
                You don't have any assigned students yet.
            </div>
        <?php else: ?>
            <?php foreach ($students as $student): ?>
                <div class="px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                                <i class="fas fa-user text-blue-600"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900">
                                    <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </h3>
                                <p class="text-sm text-gray-500 mt-1">
                                    <?php echo htmlspecialchars($student['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </p>
                                <p class="text-xs text-gray-500 mt-1">
                                    Enrolled in <?php echo $student['enrolled_courses']; ?> courses,
                                    <?php echo $student['completed_courses']; ?> completed
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <a href="student_progress.php?student_id=<?php echo $student['id']; ?>"
                                class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none">
                                <i class="fas fa-chart-bar mr-2"></i>
                                View Progress
                            </a>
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
