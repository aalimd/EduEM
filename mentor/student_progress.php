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
	
	$user = getCurrentUser();
	
	// Get student ID from URL parameter
	$student_id = isset($_GET['student_id']) ? (int) $_GET['student_id'] : 0;
	if ($student_id <= 0) {
	    header('Location: students.php');
	    exit;
	}

// Verify that this student is assigned to the current mentor (admins may view any student)
try {
    $db = getDB();
    $isAdminViewer = (($user['role'] ?? '') === 'admin');

    if ($isAdminViewer) {
        $stmt = $db->prepare("SELECT u.first_name, u.last_name, u.email, u.username FROM users u WHERE u.id = ? AND u.role = 'student' LIMIT 1");
        $stmt->execute([$student_id]);
        $student = $stmt->fetch();
    } else {
        $stmt = $db->prepare("SELECT u.first_name, u.last_name, u.email, u.username FROM mentor_assignments ma JOIN users u ON ma.student_id = u.id WHERE ma.mentor_id = ? AND ma.student_id = ?");
        $stmt->execute([$user['id'], $student_id]);
        $student = $stmt->fetch();
    }

    if (!$student) {
        // Student not assigned to this mentor (or not found for admin)
        header('Location: students.php');
        exit;
    }

	    // Get student's progress (based on enrollments to show all courses)
	    $stmt = $db->prepare("
	        SELECT
	            c.title,
	            c.directory_name,
	            e.enrollment_date,
	            e.completion_status,
	            e.completion_date,
	            e.last_accessed,
	            COALESCE(e.progress_percentage, 0) as progress_percentage
	        FROM enrollments e 
	        JOIN courses c ON e.course_id = c.id 
	        WHERE e.student_id = ? 
	        ORDER BY e.enrollment_date DESC
	    ");
	    $stmt->execute([$student_id]);
	    $progressData = $stmt->fetchAll();

    // Calculate completion percentage
	    $totalCourses = count($progressData);
	    $completedCourses = 0;
	    foreach ($progressData as $progress) {
	        if (($progress['completion_status'] ?? '') === 'completed') {
	            $completedCourses++;
	        }
	    }

    $completionPercentage = $totalCourses > 0 ? round(($completedCourses / $totalCourses) * 100) : 0;

	} catch (PDOException $e) {
	    $error = "Error loading student progress.";
	}

	require_once '../includes/header.php';
	?>

<div class="mb-6">
    <div class="flex justify-between items-start">
        <div>
            <h2 class="text-xl font-bold text-gray-900">
                <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
            </h2>
            <p class="text-sm text-gray-500">
                <?php echo htmlspecialchars($student['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> •
                <?php echo htmlspecialchars($student['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
            </p>
        </div>
        <a href="students.php"
            class="text-blue-600 hover:text-blue-800 text-sm bg-white px-3 py-2 rounded shadow-sm border border-gray-200">
            <i class="fas fa-arrow-left mr-1"></i> Back to Students
        </a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                <i class="fas fa-book text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total Courses</p>
                <p class="text-2xl font-bold"><?php echo $totalCourses; ?></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                <i class="fas fa-check-circle text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Completed</p>
                <p class="text-2xl font-bold"><?php echo $completedCourses; ?></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                <i class="fas fa-percentage text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Completion</p>
                <p class="text-2xl font-bold"><?php echo $completionPercentage; ?>%</p>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-medium text-gray-900">Course Progress</h2>
    </div>
    <div class="divide-y divide-gray-200">
        <?php if (empty($progressData)): ?>
            <div class="px-6 py-4 text-center text-gray-500">
                This student hasn't enrolled in any courses yet.
            </div>
        <?php else: ?>
            <?php foreach ($progressData as $progress): ?>
                <div class="px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                <i class="fas fa-book text-blue-600"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($progress['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </h3>
                                <p class="text-xs text-gray-500 mt-1">
                                    Last accessed:
                                    <?php echo $progress['last_accessed'] ? date('M j, Y g:i A', strtotime($progress['last_accessed'])) : 'Never'; ?>
                                </p>
                            </div>
                        </div>
	                        <div class="flex items-center">
	                            <?php if (($progress['completion_status'] ?? '') === 'completed'): ?>
	                                <span
	                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
	                                    <i class="fas fa-check-circle mr-1"></i>
	                                    Completed
	                                </span>
	                                <span class="ml-3 text-xs text-gray-500">
	                                    <?php echo !empty($progress['completion_date']) ? date('M j, Y', strtotime($progress['completion_date'])) : ''; ?>
	                                </span>
	                            <?php else: ?>
	                                <span
	                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
	                                    <i class="fas fa-clock mr-1"></i>
	                                    <?php echo ($progress['completion_status'] ?? '') === 'in_progress' ? 'In Progress' : 'Not Started'; ?>
	                                </span>
	                                <?php if (!empty($progress['last_accessed'])): ?>
	                                    <span class="ml-3 text-xs text-gray-500">
	                                        Last: <?php echo date('M j, Y g:i A', strtotime($progress['last_accessed'])); ?>
                                    </span>
                                <?php endif; ?>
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
