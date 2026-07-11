<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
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
    $stats['active_courses'] = (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['active'] ?? null);

    // Count total enrolled students across all courses
    $stmt = $db->prepare("SELECT COUNT(DISTINCT e.student_id) as students FROM enrollments e JOIN courses c ON e.course_id = c.id WHERE c.instructor_id = ?");
    $stmt->execute([$user['id']]);
    $stats['total_students'] = (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['students'] ?? null);

    // Count recent enrollments (last 30 days)
    $stmt = $db->prepare("SELECT COUNT(*) as recent FROM enrollments e JOIN courses c ON e.course_id = c.id WHERE c.instructor_id = ? AND e.created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)");
    $stmt->execute([$user['id']]);
    $stats['recent_enrollments'] = (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['recent'] ?? null);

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


<link rel="stylesheet" href="<?php echo $basePath ?? '../'; ?>assets/css/dashboard.css">

<div class="dashboard-container">
    <!-- Welcome Banner for Instructor -->
    <div class="welcome-banner instructor-banner mb-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1>Welcome back, <?php echo htmlspecialchars($user['first_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>! 🎓</h1>
                <p class="text-lg">Manage your courses and track student progress</p>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-chalkboard-teacher text-6xl opacity-50"></i>
            </div>
        </div>
        <div class="welcome-stats">
            <div class="welcome-stat">
                <div class="welcome-stat-value"><?php echo $stats['total_courses']; ?></div>
                <div class="welcome-stat-label">Total Courses</div>
            </div>
            <div class="welcome-stat">
                <div class="welcome-stat-value"><?php echo $stats['active_courses']; ?></div>
                <div class="welcome-stat-label">Active Courses</div>
            </div>
            <div class="welcome-stat">
                <div class="welcome-stat-value"><?php echo $stats['total_students']; ?></div>
                <div class="welcome-stat-label">Total Students</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <a href="courses.php" class="quick-action blue">
            <i class="fas fa-plus-circle"></i>
            <span class="font-medium">Create Course</span>
            <span class="text-xs text-secondary mt-1">Add a new course</span>
        </a>
        <a href="students.php" class="quick-action green">
            <i class="fas fa-users"></i>
            <span class="font-medium">View Students</span>
            <span class="text-xs text-secondary mt-1">Manage enrollments</span>
        </a>
        <a href="progress.php" class="quick-action purple">
            <i class="fas fa-chart-line"></i>
            <span class="font-medium">Course Analytics</span>
            <span class="text-xs text-secondary mt-1">Deep dive performance</span>
        </a>
    </div>

    <!-- Instructor Widgets (Needs Attention & Recent Activity) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <!-- Needs Attention Widget -->
        <div class="lg:col-span-2">
            <div class="chart-card h-full flex flex-col">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="mb-0"><i class="fas fa-exclamation-triangle text-amber-500 mr-2"></i>Needs Attention</h3>
                    <a href="students.php?filter=at_risk" class="text-sm text-blue-600 hover:text-blue-800">View All</a>
                </div>

                <?php if (empty($atRiskStudents)): ?>
                    <div class="alert-card success flex-grow justify-center flex-col text-center py-6">
                        <div class="alert-icon mb-2"><i class="fas fa-check"></i></div>
                        <p class="font-medium text-primary">Great job! No students currently need attention.</p>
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
                                                <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="text-sm text-gray-500 truncate max-w-xs">
                                                <?php echo htmlspecialchars($student['course_title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                                                <?php
                                                if ($student['completion_rate'] < 20)
                                                    echo "Stuck (<20%)";
                                                else
                                                    echo "Inactive > 7d";
                                                ?>
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <a href="student_detail.php?id=<?php echo $student['id']; ?>" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 text-sm">View</a>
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
            <div class="chart-card h-full">
                <h3 class="mb-4"><i class="fas fa-history text-blue-500 mr-2"></i>Recent Activity</h3>

                <?php if (empty($recentActivities)): ?>
                    <p class="text-gray-500 text-center py-4">No recent activity.</p>
                <?php else: ?>
                    <div class="flow-root mt-4">
                        <ul role="list">
                            <?php foreach ($recentActivities as $index => $activity): ?>
                                <li class="timeline-item">
                                    <div class="timeline-avatar student">
                                        <i class="fas fa-user-clock text-white text-sm"></i>
                                    </div>
                                    <div class="flex-1 flex flex-col justify-center">
                                        <div>
                                            <p class="text-sm text-primary">
                                                <span class="font-medium">
                                                    <?php echo htmlspecialchars($activity['first_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                                </span>
                                                updated progress in
                                                <span class="font-medium">
                                                    <?php echo htmlspecialchars($activity['course_title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                                </span>
                                            </p>
                                        </div>
                                        <div class="text-xs text-secondary mt-1">
                                            <time datetime="<?php echo $activity['updated_at']; ?>">
                                                <?php echo date('M j', strtotime($activity['updated_at'])); ?>
                                            </time>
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

    <!-- Recent Courses -->
    <div class="chart-card">
        <div class="flex justify-between items-center mb-4">
            <h3 class="mb-0">Your Courses</h3>
            <a href="courses.php" class="text-blue-600 hover:text-blue-800 text-sm font-medium">View All</a>
        </div>

        <?php if (empty($courses)): ?>
            <div class="empty-state">
                <i class="fas fa-book-open"></i>
                <p class="text-lg font-medium mb-1 text-primary">No courses yet</p>
                <p class="text-sm text-secondary">Create your first course to get started</p>
                <a href="courses.php" class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-plus mr-2"></i>Create Course
                </a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach (array_slice($courses, 0, 6) as $course): ?>
                    <div class="course-card">
                        <div class="flex justify-between items-start mb-2">
                            <h4 class="font-medium text-lg truncate pr-2">
                                <a href="course_detail.php?id=<?php echo $course['id']; ?>" class="hover:text-blue-600 text-primary">
                                    <?php echo htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </a>
                            </h4>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium <?php echo $course['is_active'] ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300' : 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300'; ?>">
                                <?php echo $course['is_active'] ? 'Active' : 'Inactive'; ?>
                            </span>
                        </div>
                        <p class="text-sm text-secondary mb-3"><?php echo htmlspecialchars($course['category'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> • <?php echo htmlspecialchars($course['level'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
                        <div class="flex justify-between items-center text-xs text-tertiary">
                            <span><i class="far fa-calendar-alt mr-1"></i> <?php echo date('M j, Y', strtotime($course['created_at'])); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
