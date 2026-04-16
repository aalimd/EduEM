<?php
/**
 * Instructor Dashboard
 * Main dashboard for instructors to manage their courses and students
 */

require_once '../includes/auth.php';

$pageTitle = 'Instructor Dashboard';

// Get user before loading header
$user = getCurrentUser();

// Check role BEFORE loading header to prevent "headers already sent" error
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

// Check activation BEFORE loading header
requireFullActivation();

require_once '../includes/header.php';
$db = getDB();

// Get instructor's courses
$courses = [];
try {
    $stmt = $db->prepare("SELECT * FROM courses WHERE instructor_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user['id']]);
    $courses = $stmt->fetchAll();
} catch (Exception $e) {
    error_log("Error fetching instructor courses: " . $e->getMessage());
}

// Get course statistics
$stats = [
    'total_courses' => count($courses),
    'active_courses' => 0,
    'total_students' => 0,
    'recent_enrollments' => 0
];

try {
    // Count active courses
    $stmt = $db->prepare("SELECT COUNT(*) as active FROM courses WHERE instructor_id = ? AND is_active = 1");
    $stmt->execute([$user['id']]);
    $stats['active_courses'] = $stmt->fetch()['active'];

    // Count total enrolled students across all courses
    $stmt = $db->prepare("SELECT COUNT(DISTINCT e.student_id) as students FROM enrollments e JOIN courses c ON e.course_id = c.id WHERE c.instructor_id = ?");
    $stmt->execute([$user['id']]);
    $stats['total_students'] = $stmt->fetch()['students'];

    // Count recent enrollments (last 30 days)
    $stmt = $db->prepare("SELECT COUNT(*) as recent FROM enrollments e JOIN courses c ON e.course_id = c.id WHERE c.instructor_id = ? AND e.created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)");
    $stmt->execute([$user['id']]);
    $stats['recent_enrollments'] = $stmt->fetch()['recent'];

} catch (Exception $e) {
    error_log("Error fetching instructor stats: " . $e->getMessage());
}

	// Get "At Risk" students (inactive for > 7 days or stuck < 20% progress after 30 days)
	$atRiskStudents = [];
	try {
	    $stmt = $db->prepare("
	        SELECT DISTINCT 
	            u.id, 
	            u.first_name, 
	            u.last_name, 
	            u.email,
	            c.title as course_title,
	            e.last_accessed,
	            COALESCE(e.progress_percentage, 0) as completion_rate
	        FROM enrollments e
	        JOIN users u ON e.student_id = u.id
	        JOIN courses c ON e.course_id = c.id
	        WHERE c.instructor_id = ? 
	        AND e.completion_status = 'in_progress'
	        AND (
	            COALESCE(e.last_accessed, e.created_at) < DATE_SUB(NOW(), INTERVAL 7 DAY) 
	            OR (e.created_at < DATE_SUB(NOW(), INTERVAL 30 DAY) AND COALESCE(e.progress_percentage, 0) < 20)
	        )
	        LIMIT 5
	    ");
	    $stmt->execute([$user['id']]);
	    $atRiskStudents = $stmt->fetchAll();
	} catch (Exception $e) {
	    error_log("Error fetching at-risk students: " . $e->getMessage());
	}

	// Get Recent Activity Feed
	$recentActivities = [];
	try {
	    $stmt = $db->prepare("
	        SELECT 
	            u.first_name, 
	            u.last_name,
	            c.title as course_title,
	            e.completion_status as status,
	            COALESCE(e.last_accessed, e.updated_at, e.enrollment_date) as updated_at,
	            'enrollment' as type
	        FROM enrollments e
	        JOIN users u ON e.student_id = u.id
	        JOIN courses c ON e.course_id = c.id
	        WHERE c.instructor_id = ?
	        ORDER BY COALESCE(e.last_accessed, e.updated_at, e.enrollment_date) DESC
	        LIMIT 10
	    ");
	    $stmt->execute([$user['id']]);
	    $recentActivities = $stmt->fetchAll();
	} catch (Exception $e) {
    error_log("Error fetching recent activities: " . $e->getMessage());
}
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- Welcome Section -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Welcome back,
                    <?php echo htmlspecialchars($user['first_name']); ?>!
                </h1>
                <p class="text-gray-600 mt-2">Manage your courses and track student progress</p>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-chalkboard-teacher text-6xl text-blue-500"></i>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-book-open text-3xl text-blue-500"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-medium text-gray-900"><?php echo $stats['total_courses']; ?></h3>
                    <p class="text-sm text-gray-500">Total Courses</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-3xl text-green-500"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-medium text-gray-900"><?php echo $stats['active_courses']; ?></h3>
                    <p class="text-sm text-gray-500">Active Courses</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-users text-3xl text-purple-500"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-medium text-gray-900"><?php echo $stats['total_students']; ?></h3>
                    <p class="text-sm text-gray-500">Total Students</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-user-plus text-3xl text-orange-500"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-medium text-gray-900"><?php echo $stats['recent_enrollments']; ?></h3>
                    <p class="text-sm text-gray-500">Recent Enrollments</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Instructor Widgets (Needs Attention & Recent Activity) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <!-- Needs Attention Widget -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6 h-full">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold text-gray-900">
                        <i class="fas fa-exclamation-triangle text-amber-500 mr-2"></i>Needs Attention
                    </h2>
                    <a href="students.php?filter=at_risk" class="text-sm text-blue-600 hover:text-blue-800">View All</a>
                </div>

                <?php if (empty($atRiskStudents)): ?>
                    <div class="bg-green-50 rounded-lg p-4 text-center">
                        <i class="fas fa-check-circle text-green-500 text-2xl mb-2"></i>
                        <p class="text-green-800">Great job! No students currently need attention.</p>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Student</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Course</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php foreach ($atRiskStudents as $student): ?>
                                    <tr>
                                        <td class="px-4 py-3">
                                            <div class="text-sm font-medium text-gray-900">
                                                <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="text-sm text-gray-500 truncate max-w-xs">
                                                <?php echo htmlspecialchars($student['course_title']); ?>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span
                                                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                <?php
                                                if ($student['completion_rate'] < 20)
                                                    echo "Stuck (<20%)";
                                                else
                                                    echo "Inactive > 7d";
                                                ?>
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <a href="student_detail.php?id=<?php echo $student['id']; ?>"
                                                class="text-blue-600 hover:text-blue-900 text-sm">View</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Recent Activity Feed -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 h-full">
                <h2 class="text-xl font-bold text-gray-900 mb-4">
                    <i class="fas fa-history text-blue-500 mr-2"></i>Recent Activity
                </h2>

                <?php if (empty($recentActivities)): ?>
                    <p class="text-gray-500 text-center py-4">No recent activity.</p>
                <?php else: ?>
                    <div class="flow-root">
                        <ul role="list" class="-mb-8">
                            <?php foreach ($recentActivities as $index => $activity): ?>
                                <li>
                                    <div class="relative pb-8">
                                        <?php if ($index !== count($recentActivities) - 1): ?>
                                            <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200"
                                                aria-hidden="true"></span>
                                        <?php endif; ?>
                                        <div class="relative flex space-x-3">
                                            <div>
                                                <span
                                                    class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center ring-8 ring-white">
                                                    <i class="fas fa-user-clock text-blue-500 text-sm"></i>
                                                </span>
                                            </div>
                                            <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                                <div>
                                                    <p class="text-sm text-gray-500">
                                                        <span class="font-medium text-gray-900">
                                                            <?php echo htmlspecialchars($activity['first_name']); ?>
                                                        </span>
                                                        updated progress in
                                                        <span class="font-medium text-gray-900">
                                                            <?php echo htmlspecialchars($activity['course_title']); ?>
                                                        </span>
                                                    </p>
                                                </div>
                                                <div class="text-right text-sm whitespace-nowrap text-gray-500">
                                                    <time datetime="<?php echo $activity['updated_at']; ?>">
                                                        <?php echo date('M j', strtotime($activity['updated_at'])); ?>
                                                    </time>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="hidden md:block">
        <i class="fas fa-chalkboard-teacher text-6xl text-blue-500"></i>
    </div>
</div>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i class="fas fa-book-open text-3xl text-blue-500"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-medium text-gray-900"><?php echo $stats['total_courses']; ?></h3>
                <p class="text-sm text-gray-500">Total Courses</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i class="fas fa-check-circle text-3xl text-green-500"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-medium text-gray-900"><?php echo $stats['active_courses']; ?></h3>
                <p class="text-sm text-gray-500">Active Courses</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i class="fas fa-users text-3xl text-purple-500"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-medium text-gray-900"><?php echo $stats['total_students']; ?></h3>
                <p class="text-sm text-gray-500">Total Students</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i class="fas fa-user-plus text-3xl text-orange-500"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-medium text-gray-900"><?php echo $stats['recent_enrollments']; ?></h3>
                <p class="text-sm text-gray-500">Recent Enrollments</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h2 class="text-xl font-bold text-gray-900 mb-4">Quick Actions</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="courses.php" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
            <i class="fas fa-plus-circle text-blue-500 mr-3"></i>
            <div>
                <h3 class="font-medium text-gray-900">Create Course</h3>
                <p class="text-sm text-gray-600">Add a new course</p>
            </div>
        </a>

        <a href="students.php"
            class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
            <i class="fas fa-users text-green-500 mr-3"></i>
            <div>
                <h3 class="font-medium text-gray-900">View Students</h3>
                <p class="text-sm text-gray-600">Manage enrolled students</p>
            </div>
        </a>

        <a href="progress.php"
            class="flex items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
            <i class="fas fa-chart-line text-purple-500 mr-3"></i>
            <div>
                <h3 class="font-medium text-gray-900">Course Analytics</h3>
                <p class="text-sm text-gray-600">Deep dive into performance</p>
            </div>
        </a>
    </div>
</div>

<!-- Recent Courses -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
        <h2 class="text-xl font-bold text-gray-900">Your Courses</h2>
        <a href="courses.php" class="text-blue-600 hover:text-blue-800 text-sm font-medium">View All</a>
    </div>

    <?php if (empty($courses)): ?>
        <div class="px-6 py-8 text-center text-gray-500">
            <i class="fas fa-book-open text-4xl mb-4"></i>
            <p class="text-lg mb-2">No courses yet</p>
            <p class="text-sm">Create your first course to get started</p>
            <a href="courses.php"
                class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                <i class="fas fa-plus mr-2"></i>Create Course
            </a>
        </div>
    <?php else: ?>
        <div class="divide-y divide-gray-200">
            <?php foreach (array_slice($courses, 0, 5) as $course): ?>
                <div class="px-6 py-4 hover:bg-gray-50">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                                <i class="fas fa-book-open text-blue-600"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900">
                                    <a href="course_detail.php?id=<?php echo $course['id']; ?>" class="hover:text-blue-600">
                                        <?php echo htmlspecialchars($course['title']); ?>
                                    </a>
                                </h3>
                                <p class="text-sm text-gray-500"><?php echo htmlspecialchars($course['category']); ?> •
                                    <?php echo htmlspecialchars($course['level']); ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $course['is_active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                <?php echo $course['is_active'] ? 'Active' : 'Inactive'; ?>
                            </span>
                            <div class="text-right">
                                <p class="text-sm text-gray-500">
                                    <?php echo date('M j, Y', strtotime($course['created_at'])); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</div>

<?php require_once '../includes/footer.php'; ?>
