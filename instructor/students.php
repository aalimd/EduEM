<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Instructor Students Management
 * Allow instructors to view students enrolled in their courses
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
	
	$pageTitle = 'My Students';
	require_once '../includes/header.php';

$user = getCurrentUser();
$db = getDB();

// Get students enrolled in instructor's courses
	$students = [];
	try {
	    $stmt = $db->prepare("
	        SELECT
	            u.id,
	            u.first_name,
	            u.last_name,
	            u.email,
	            u.created_at as student_registered,
	            COUNT(DISTINCT e.course_id) as enrolled_courses,
	            COUNT(DISTINCT CASE WHEN e.completion_status = 'completed' THEN e.course_id END) as completed_courses,
	            MAX(COALESCE(e.last_accessed, e.updated_at, e.enrollment_date)) as last_activity
	        FROM users u
	        JOIN enrollments e ON u.id = e.student_id
	        JOIN courses c ON e.course_id = c.id
	        WHERE c.instructor_id = ? AND u.role = 'student'
	        GROUP BY u.id, u.first_name, u.last_name, u.email, u.created_at
	        ORDER BY u.first_name, u.last_name
	    ");
	    $stmt->execute([$user['id']]);
	    $students = $stmt->fetchAll();
} catch (Exception $e) {
    error_log("Error fetching instructor students: " . $e->getMessage());
}
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">My Students</h1>
        <p class="text-gray-600 mt-2">Students enrolled in your courses</p>
    </div>

    <!-- Students Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Enrolled Students (<?php echo count($students); ?>)</h2>
        </div>

        <?php if (empty($students)): ?>
            <div class="px-6 py-8 text-center text-gray-500">
                <i class="fas fa-users text-4xl mb-4"></i>
                <p>No students enrolled in your courses yet.</p>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Student</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Enrolled Courses</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Completed</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last
                                Activity</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div
                                            class="flex-shrink-0 w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                            <i class="fas fa-user text-blue-600"></i>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                Registered:
                                                <?php echo date('M j, Y', strtotime($student['student_registered'])); ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo htmlspecialchars($student['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo $student['enrolled_courses']; ?> courses
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-gray-900"><?php echo $student['completed_courses']; ?></span>
                                    <span class="text-xs text-gray-500">/ <?php echo $student['enrolled_courses']; ?></span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo $student['last_activity'] ? date('M j, Y g:i A', strtotime($student['last_activity'])) : 'Never'; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="student_detail.php?id=<?php echo $student['id']; ?>"
                                        class="text-blue-600 hover:text-blue-900 mr-3">
                                        <i class="fas fa-eye mr-1"></i>View Details
                                    </a>
                                    <?php if ($student['completed_courses'] > 0): ?>
                                        <a href="student_detail.php?id=<?php echo $student['id']; ?>#certificates"
                                            class="text-green-600 hover:text-green-900">
                                            <i class="fas fa-certificate mr-1"></i>Certificates
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>



<?php require_once '../includes/footer.php'; ?>
