<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Instructor Course Detail View
 * Allow instructors to view and manage individual course details
 */

require_once '../includes/auth.php';

// Get user first, then check role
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
	
	$course_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if (!$course_id) {
    header('Location: courses.php');
    exit;
}

// Verify instructor owns this course (admin can access all courses)
$db = getDB();
try {
    if ($user['role'] === 'admin') {
        // Admins can view any course
        $stmt = $db->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->execute([$course_id]);
    } else {
        // Instructors can only view their own courses
        $stmt = $db->prepare("SELECT * FROM courses WHERE id = ? AND instructor_id = ?");
        $stmt->execute([$course_id, $user['id']]);
    }
    $course = $stmt->fetch();

    if (!$course) {
        die('Course not found or access denied');
    }

    // Get enrollment statistics
	    $stmt = $db->prepare("SELECT COUNT(*) as enrolled FROM enrollments WHERE course_id = ?");
	    $stmt->execute([$course_id]);
	    $enrolled_count = (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['enrolled'] ?? null);
	
	    $stmt = $db->prepare("SELECT COUNT(*) as completed FROM enrollments WHERE course_id = ? AND completion_status = 'completed'");
	    $stmt->execute([$course_id]);
	    $completed_count = (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['completed'] ?? null);

    $completion_rate = $enrolled_count > 0 ? round(($completed_count / $enrolled_count) * 100, 1) : 0;

} catch (Exception $e) {
    error_log("Error loading course details: " . $e->getMessage());
    die('Error loading course');
}

$pageTitle = htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
require_once '../includes/header.php';
?>

<div class="max-w-6xl mx-auto px-4 py-8">
    <!-- Course Header -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="flex items-center justify-between">
            <div class="flex-1">
                <h1 class="text-3xl font-bold text-gray-900"><?php echo htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h1>
                <p class="text-gray-600 mt-2"><?php echo htmlspecialchars($course['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
                <div class="flex items-center mt-4 space-x-4">
                    <span
                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?php echo $course['is_active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                        <?php echo $course['is_active'] ? 'Active' : 'Inactive'; ?>
                    </span>
                    <span class="text-sm text-gray-500">
                        Category: <?php echo htmlspecialchars($course['category'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                    </span>
                    <span class="text-sm text-gray-500">
                        Level: <?php echo htmlspecialchars($course['level'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                    </span>
                    <span class="text-sm text-gray-500">
                        Duration: <?php echo $course['duration_hours'] ?? 0; ?> hours
                    </span>
                </div>
            </div>
            <div class="ml-6">
                <a href="course_edit.php?id=<?php echo $course['id']; ?>"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                    <i class="fas fa-edit mr-2"></i>Edit Course
                </a>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-users text-3xl text-blue-500"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-medium text-gray-900"><?php echo $enrolled_count; ?></h3>
                    <p class="text-sm text-gray-500">Enrolled Students</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-3xl text-green-500"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-medium text-gray-900"><?php echo $completed_count; ?></h3>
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
                    <h3 class="text-lg font-medium text-gray-900"><?php echo $completion_rate; ?>%</h3>
                    <p class="text-sm text-gray-500">Completion Rate</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-calendar text-3xl text-orange-500"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-medium text-gray-900">
                        <?php echo date('M j, Y', strtotime($course['created_at'])); ?>
                    </h3>
                    <p class="text-sm text-gray-500">Created</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Course Management</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="../courses/<?php echo htmlspecialchars($course['directory_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>/index.php" target="_blank"
                class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                <i class="fas fa-external-link-alt text-blue-500 mr-3"></i>
                <div>
                    <h3 class="font-medium text-gray-900">View Course</h3>
                    <p class="text-sm text-gray-600">Open course in new tab</p>
                </div>
            </a>

            <a href="../forums/course_forum.php?course_id=<?php echo $course['id']; ?>"
                class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                <i class="fas fa-comments text-green-500 mr-3"></i>
                <div>
                    <h3 class="font-medium text-gray-900">Discussion Forum</h3>
                    <p class="text-sm text-gray-600">View student discussions</p>
                </div>
            </a>

            <a href="../uploads/manage.php?course_id=<?php echo $course['id']; ?>"
                class="flex items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                <i class="fas fa-file-upload text-purple-500 mr-3"></i>
                <div>
                    <h3 class="font-medium text-gray-900">Manage Files</h3>
                    <p class="text-sm text-gray-600">Upload course materials</p>
                </div>
            </a>

            <a href="course_assessments.php?course_id=<?php echo $course['id']; ?>"
                class="flex items-center p-4 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition-colors">
                <i class="fas fa-tasks text-yellow-500 mr-3"></i>
                <div>
                    <h3 class="font-medium text-gray-900">Assessments</h3>
                    <p class="text-sm text-gray-600">Manage quizzes and assignments</p>
                </div>
            </a>

            <a href="course_revisions.php?course_id=<?php echo $course['id']; ?>"
                class="flex items-center p-4 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition-colors">
                <i class="fas fa-history text-indigo-500 mr-3"></i>
                <div>
                    <h3 class="font-medium text-gray-900">Revisions</h3>
                    <p class="text-sm text-gray-600">View content history</p>
                </div>
            </a>
            <a href="course_analytics.php?id=<?php echo $course['id']; ?>"
                class="flex items-center p-4 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
                <i class="fas fa-chart-pie text-red-500 mr-3"></i>
                <div>
                    <h3 class="font-medium text-gray-900">Analytics</h3>
                    <p class="text-sm text-gray-600">Deep dive performance</p>
                </div>
            </a>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-900">Recent Student Activity</h2>
        </div>

        <?php
        // Get recent activity
        try {
            $stmt = $db->prepare("
                SELECT u.first_name, u.last_name, p.status, p.last_accessed, p.completion_date
                FROM progress p
                JOIN enrollments e ON p.enrollment_id = e.id
                JOIN users u ON e.student_id = u.id
                WHERE e.course_id = ?
                ORDER BY p.last_accessed DESC
                LIMIT 10
            ");
            $stmt->execute([$course_id]);
            $activities = $stmt->fetchAll();
        } catch (Exception $e) {
            $activities = [];
        }
        ?>

        <?php if (empty($activities)): ?>
            <div class="px-6 py-8 text-center text-gray-500">
                <i class="fas fa-history text-4xl mb-4"></i>
                <p>No recent activity</p>
            </div>
        <?php else: ?>
            <div class="divide-y divide-gray-200">
                <?php foreach ($activities as $activity): ?>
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
                                        <?php if ($activity['status'] === 'completed'): ?>
                                            Completed the course on
                                            <?php echo date('M j, Y', strtotime($activity['completion_date'])); ?>
                                        <?php else: ?>
                                            Last accessed on
                                            <?php echo date('M j, Y g:i A', strtotime($activity['last_accessed'])); ?>
                                        <?php endif; ?>
                                    </p>
                                </div>
                            </div>
                            <?php if ($activity['status'] === 'completed'): ?>
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i>Completed
                                </span>
                            <?php else: ?>
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <i class="fas fa-clock mr-1"></i>In Progress
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
