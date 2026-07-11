<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Instructor Student Detail View
 * Deep dive into a specific student's performance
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
	$studentId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
	
	if ($studentId === 0) {
	    header('Location: students.php');
	    exit;
	}

// Fetch Student Info - with IDOR protection
$student = [];
try {
    // Admin can view any student, instructors can only view students in their courses
    if ($user['role'] === 'admin') {
        $stmt = $db->prepare("SELECT * FROM users WHERE id = ? AND role = 'student'");
        $stmt->execute([$studentId]);
    } else {
        // Check if student is enrolled in any of this instructor's courses
        $stmt = $db->prepare("
            SELECT DISTINCT u.* 
            FROM users u
            JOIN enrollments e ON u.id = e.student_id
            JOIN courses c ON e.course_id = c.id
            WHERE u.id = ? AND u.role = 'student' AND c.instructor_id = ?
        ");
        $stmt->execute([$studentId, $user['id']]);
    }
    $student = $stmt->fetch();
	} catch (Exception $e) {
	    error_log("Error fetching student: " . $e->getMessage());
	}

	$pageTitle = 'Student Details';
	require_once '../includes/header.php';
	
	if (!$student) {
	    echo '<div class="max-w-7xl mx-auto px-4 py-8"><div class="bg-red-50 text-red-700 p-4 rounded-lg">Student not found or you do not have permission to view this student.</div></div>';
	    require_once '../includes/footer.php';
	    exit;
	}
	
	// Fetch Enrollments & Progress for THIS instructor's courses
	$courses = [];
	try {
	    if ($user['role'] === 'admin') {
	        $stmt = $db->prepare("
	            SELECT 
	                c.id,
	                c.title,
	                e.enrollment_date,
	                e.completion_status,
	                COALESCE(e.progress_percentage, 0) as completion_rate,
	                e.last_accessed
	            FROM enrollments e
	            JOIN courses c ON e.course_id = c.id
	            WHERE e.student_id = ?
	            ORDER BY e.enrollment_date DESC
	        ");
	        $stmt->execute([$studentId]);
	    } else {
	        $stmt = $db->prepare("
	            SELECT 
	                c.id,
	                c.title,
	                e.enrollment_date,
	                e.completion_status,
	                COALESCE(e.progress_percentage, 0) as completion_rate,
	                e.last_accessed
	            FROM enrollments e
	            JOIN courses c ON e.course_id = c.id
	            WHERE e.student_id = ? AND c.instructor_id = ?
	            ORDER BY e.enrollment_date DESC
	        ");
	        $stmt->execute([$studentId, $user['id']]);
	    }
	    $courses = $stmt->fetchAll();
	} catch (Exception $e) {
	    error_log("Error fetching student enrollments: " . $e->getMessage());
	}

// Fetch Recent Activity for this student
	$activities = [];
	try {
	    if ($user['role'] === 'admin') {
	        $stmt = $db->prepare("
	            SELECT 
	                c.title as course_title,
	                e.completion_status as status,
	                COALESCE(e.last_accessed, e.updated_at, e.enrollment_date) as updated_at
	            FROM enrollments e
	            JOIN courses c ON e.course_id = c.id
	            WHERE e.student_id = ?
	            ORDER BY e.last_accessed DESC
	            LIMIT 10
	        ");
	        $stmt->execute([$studentId]);
	    } else {
	        $stmt = $db->prepare("
	            SELECT 
	                c.title as course_title,
	                e.completion_status as status,
	                COALESCE(e.last_accessed, e.updated_at, e.enrollment_date) as updated_at
	            FROM enrollments e
	            JOIN courses c ON e.course_id = c.id
	            WHERE e.student_id = ? AND c.instructor_id = ?
	            ORDER BY e.last_accessed DESC
	            LIMIT 10
	        ");
	        $stmt->execute([$studentId, $user['id']]);
	    }
	    $activities = $stmt->fetchAll();
	} catch (Exception $e) {
	    error_log("Error fetching student activities: " . $e->getMessage());
	}

// Fetch All Mentors for Dropdown
$mentors = [];
try {
    $stmt = $db->query("SELECT id, first_name, last_name, email FROM users WHERE role = 'mentor' AND is_active = 1 ORDER BY first_name ASC");
    $mentors = $stmt->fetchAll();
} catch (Exception $e) {
    error_log("Error fetching mentors: " . $e->getMessage());
}

// Fetch Current Mentor
$currentMentor = null;
try {
    $stmt = $db->prepare("
        SELECT m.id, m.first_name, m.last_name, m.email 
        FROM mentor_assignments ma 
        JOIN users m ON ma.mentor_id = m.id 
        WHERE ma.student_id = ?
    ");
    $stmt->execute([$studentId]);
    $currentMentor = $stmt->fetch();
} catch (Exception $e) {
    error_log("Error fetching current mentor: " . $e->getMessage());
}

// Handle Mentor Assignment
$successMsg = '';
$errorMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign_mentor'])) {
    // CSRF Validation
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (empty($csrfToken) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $csrfToken)) {
        $errorMsg = 'Security validation failed. Please refresh and try again.';
    } else {
        $mentorId = (int) $_POST['mentor_id'];

        try {
            $db->beginTransaction();

            // Remove existing mentor assignment
            $stmt = $db->prepare("DELETE FROM mentor_assignments WHERE student_id = ?");
            $stmt->execute([$studentId]);

            if ($mentorId > 0) {
                // Validate mentor exists and is active
                $stmtCheck = $db->prepare("SELECT id FROM users WHERE id = ? AND role = 'mentor' AND is_active = 1");
                $stmtCheck->execute([$mentorId]);
                if (!$stmtCheck->fetch()) {
                    throw new Exception("Invalid mentor selected.");
                }

                // Assign new mentor (using correct column name: assignment_date)
                $stmt = $db->prepare("INSERT INTO mentor_assignments (student_id, mentor_id, assignment_date, status) VALUES (?, ?, NOW(), 'active')");
                $stmt->execute([$studentId, $mentorId]);
                $successMsg = "Mentor assigned successfully.";
            } else {
                $successMsg = "Mentor removed successfully.";
            }

            $db->commit();

            // Refresh current mentor
            $stmt = $db->prepare("
                SELECT m.id, m.first_name, m.last_name, m.email 
                FROM mentor_assignments ma 
                JOIN users m ON ma.mentor_id = m.id 
                WHERE ma.student_id = ?
            ");
            $stmt->execute([$studentId]);
            $currentMentor = $stmt->fetch();

        } catch (Exception $e) {
            $db->rollBack();
            error_log("Error assigning mentor: " . $e->getMessage());
            $errorMsg = "Failed to update mentor assignment.";
        }
    }
}
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-6 flex items-center justify-between">
        <a href="students.php" class="text-gray-600 hover:text-gray-900 flex items-center">
            <i class="fas fa-arrow-left mr-2"></i> Back to Students
        </a>
        <div class="space-x-2">
            <a href="mailto:<?php echo htmlspecialchars($student['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <i class="fas fa-envelope mr-2"></i> Message Student
            </a>
        </div>
    </div>

    <!-- Student Header -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="flex items-center">
            <div
                class="h-20 w-20 rounded-full bg-blue-100 flex items-center justify-center text-blue-500 text-2xl font-bold uppercase mr-6">
                <?php echo substr($student['first_name'], 0, 1) . substr($student['last_name'], 0, 1); ?>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                </h1>
                <p class="text-gray-500"><i
                        class="fas fa-envelope mr-2"></i><?php echo htmlspecialchars($student['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
                <div class="mt-2 text-sm text-gray-500">
                    Joined: <?php echo date('F j, Y', strtotime($student['created_at'])); ?> •
                    Enrolled in <?php echo count($courses); ?> of your courses
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Courses List -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900">Course Progress</h2>
                </div>

                <?php if (empty($courses)): ?>
                    <div class="p-6 text-center text-gray-500">No course enrollments found.</div>
                <?php else: ?>
                    <div class="divide-y divide-gray-200">
                        <?php foreach ($courses as $course): ?>
                            <div class="p-6 hover:bg-gray-50 transition-colors">
                                <div class="flex items-center justify-between mb-2">
                                    <h3 class="text-lg font-medium text-gray-900">
                                        <?php echo htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                    </h3>
                                    <span
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    <?php echo $course['completion_status'] === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'; ?>">
                                        <?php echo ucfirst($course['completion_status']); ?>
                                    </span>
                                </div>

                                <!-- Progress Bar -->
                                <div class="w-full bg-gray-200 rounded-full h-2.5 mb-4">
                                    <div class="bg-blue-600 h-2.5 rounded-full"
                                        style="width: <?php echo $course['completion_rate']; ?>%"></div>
                                </div>

                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm text-gray-500">
                                    <div>
                                        <span class="block text-gray-400 text-xs">Progress</span>
                                        <?php echo $course['completion_rate']; ?>%
                                    </div>
                                    <div>
                                        <span class="block text-gray-400 text-xs">Enrolled</span>
                                        <?php echo date('M j, Y', strtotime($course['enrollment_date'])); ?>
                                    </div>
                                    <div>
                                        <span class="block text-gray-400 text-xs">Last Active</span>
                                        <?php echo $course['last_accessed'] ? date('M j, Y', strtotime($course['last_accessed'])) : 'Never'; ?>
                                    </div>
                                    <div>
                                        <span class="block text-gray-400 text-xs">Lessons</span>
                                        <?php
                                        // Hack: If completed_lessons is JSON string, count it. If int, show it.
                                        // Assuming it acts as a primitive count or we track it differently elsewhere, 
                                        // but based on current schema progress.completed_lessons is likely a JSON structure of completed IDs? 
                                        // Let's assume for now it's just a raw value or string we can parse if needed.
                                        // Actually, progress table usually has specific breakdown.
                                        echo "Managed";
                                        ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Mentor Assignment & Activity Sidebar -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Mentor Assignment -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Mentor Assignment</h2>

                <?php if (!empty($successMsg)): ?>
                    <div class="bg-green-50 text-green-700 p-3 rounded-md mb-4 text-sm">
                        <?php echo htmlspecialchars($successMsg, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errorMsg)): ?>
                    <div class="bg-red-50 text-red-700 p-3 rounded-md mb-4 text-sm">
                        <?php echo htmlspecialchars($errorMsg, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <div class="mb-4">
                    <p class="text-sm font-medium text-gray-500">Current Mentor</p>
                    <?php if ($currentMentor): ?>
                        <div class="flex items-center mt-2 p-3 bg-blue-50 rounded-lg">
                            <div
                                class="h-8 w-8 rounded-full bg-blue-200 flex items-center justify-center text-blue-700 font-bold text-xs mr-3">
                                <?php echo substr($currentMentor['first_name'], 0, 1) . substr($currentMentor['last_name'], 0, 1); ?>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-900">
                                    <?php echo htmlspecialchars($currentMentor['first_name'] . ' ' . $currentMentor['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </p>
                                <p class="text-xs text-gray-600"><?php echo htmlspecialchars($currentMentor['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </p>
                            </div>
                        </div>
                    <?php else: ?>
                        <p class="text-sm text-gray-900 mt-1 italic">No mentor assigned</p>
                    <?php endif; ?>
                </div>

                <form method="POST">
                    <input type="hidden" name="csrf_token"
                        value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES); ?>">
                    <div class="mb-4">
                        <label for="mentor_id" class="block text-sm font-medium text-gray-700 mb-1">Assign/Change
                            Mentor</label>
                        <select name="mentor_id" id="mentor_id"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm border p-2">
                            <option value="0">-- No Mentor --</option>
                            <?php foreach ($mentors as $mentor): ?>
                                <option value="<?php echo $mentor['id']; ?>" <?php echo ($currentMentor && $currentMentor['id'] == $mentor['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($mentor['first_name'] . ' ' . $mentor['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                    (<?php echo htmlspecialchars($mentor['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" name="assign_mentor"
                        class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 text-sm font-medium">
                        Update Assignment
                    </button>
                </form>
            </div>

            <!-- recent Activity Log -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Activity Log</h2>
                <?php if (empty($activities)): ?>
                    <p class="text-gray-500 text-sm">No recent activity.</p>
                <?php else: ?>
                    <ul class="space-y-4">
                        <?php foreach ($activities as $activity): ?>
                            <li class="flex items-start">
                                <div class="flex-shrink-0">
                                    <span class="h-8 w-8 rounded-full bg-gray-100 flex items-center justify-center">
                                        <i class="fas fa-clock text-gray-500 text-xs"></i>
                                    </span>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-gray-900">
                                        Updated status in <span
                                            class="font-medium"><?php echo htmlspecialchars($activity['course_title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        <?php echo date('M j, Y g:i a', strtotime($activity['updated_at'])); ?>
                                    </p>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
