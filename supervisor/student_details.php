<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once '../bootstrap.php';

$pageTitle = 'Student Details';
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
requireFullActivation();

require_once '../includes/header.php';

$student_id = isset($_GET['student_id']) ? (int) $_GET['student_id'] : 0;

if (!$student_id) {
    echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
        <strong>Error:</strong> Student ID not provided.
        <a href="students.php" class="underline">← Back to Students</a>
    </div>';
    require_once '../includes/footer.php';
    exit;
}

// Authorization policy: who may read a student's PII record. Admins and
// supervisors have institution-wide oversight by design (their list pages show
// every student); the policy is centralized in StudentAccess so it can be
// tightened in one place if supervisor→student scoping is introduced later.
// (EduBasic\* autoloading is already registered by bootstrap.php.)
$viewerRole = strtolower((string) ($user['role'] ?? ''));
if (!\EduBasic\Auth\StudentAccess::canViewStudent($viewerRole, (int) ($user['id'] ?? 0), $student_id)) {
    if (class_exists('AuditLog')) {
        AuditLog::log((int) ($user['id'] ?? 0), 'student_view_denied', 'Denied student record access', [
            'student_id' => $student_id,
        ]);
    }
    http_response_code(403);
    echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
        <strong>Access denied:</strong> You are not allowed to view this student.
        <a href="students.php" class="underline">← Back to Students</a>
    </div>';
    require_once '../includes/footer.php';
    exit;
}

// Get student information
$db = getDB();
$stmt = $db->prepare("
    SELECT u.id, u.username, u.email, u.first_name, u.last_name, u.role,
           u.email_verified, u.admin_approved, u.is_active, u.created_at,
           COUNT(DISTINCT e.id) as enrolled_courses,
           COUNT(DISTINCT CASE WHEN e.completion_status = 'completed' THEN e.id END) as completed_courses
    FROM users u
    LEFT JOIN enrollments e ON u.id = e.student_id
    WHERE u.id = ? AND u.role = 'student'
    GROUP BY u.id
");
$stmt->execute([$student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
        <strong>Error:</strong> Student not found.
        <a href="students.php" class="underline">← Back to Students</a>
    </div>';
    require_once '../includes/footer.php';
    exit;
}

// Get student's course progress
$stmt = $db->prepare("
    SELECT c.title, c.directory_name, e.enrollment_date, e.completion_status,
           COALESCE(p.completion_date, e.completion_date) as completion_date,
           p.status as progress_status
    FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    LEFT JOIN progress p ON e.id = p.enrollment_id
    WHERE e.student_id = ?
    ORDER BY e.enrollment_date DESC
");
$stmt->execute([$student_id]);
$enrollments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get student's activity log
$stmt = $db->prepare("
    SELECT action, created_at, notes
    FROM user_activation_logs
    WHERE user_id = ?
    ORDER BY created_at DESC LIMIT 10
");
$stmt->execute([$student_id]);
$activity_log = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch All Mentors for Dropdown
$mentors = [];
try {
    $stmt = $db->query("SELECT id, first_name, last_name, email FROM users WHERE role = 'mentor' AND is_active = 1 ORDER BY first_name ASC");
    $mentors = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
    $stmt->execute([$student_id]);
    $currentMentor = $stmt->fetch(PDO::FETCH_ASSOC);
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
            $stmt->execute([$student_id]);

            if ($mentorId > 0) {
                // Validate mentor exists and is active
                $stmtCheck = $db->prepare("SELECT id FROM users WHERE id = ? AND role = 'mentor' AND is_active = 1");
                $stmtCheck->execute([$mentorId]);
                if (!$stmtCheck->fetch()) {
                    throw new Exception("Invalid mentor selected.");
                }

                // Assign new mentor (using correct column name: assignment_date)
                $stmt = $db->prepare("INSERT INTO mentor_assignments (student_id, mentor_id, assignment_date, status) VALUES (?, ?, NOW(), 'active')");
                $stmt->execute([$student_id, $mentorId]);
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
            $stmt->execute([$student_id]);
            $currentMentor = $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            $db->rollBack();
            error_log("Error assigning mentor: " . $e->getMessage());
            $errorMsg = "Failed to update mentor assignment.";
        }
    }
}
?>

<div class="bg-white shadow">
    <div class="px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <a href="students.php" class="text-gray-400 hover:text-gray-600 mr-4">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">
                        <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                    </h1>
                    <p class="text-sm text-gray-500"><?php echo htmlspecialchars($student['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> • Student</p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <?php if ($student['is_active']): ?>
                    <span
                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        <i class="fas fa-circle text-green-400 mr-1"></i>Active
                    </span>
                <?php else: ?>
                    <span
                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                        <i class="fas fa-circle text-red-400 mr-1"></i>Inactive
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Student Information -->
    <div class="lg:col-span-2">
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Student Information</h2>
            </div>
            <div class="px-6 py-4">
                <dl class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Full Name</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Username</dt>
                        <dd class="mt-1 text-sm text-gray-900"><?php echo htmlspecialchars($student['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Email</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <a href="mailto:<?php echo htmlspecialchars($student['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                                class="text-blue-600 hover:text-blue-800">
                                <?php echo htmlspecialchars($student['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                            </a>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Registration Date</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <?php echo date('M j, Y', strtotime($student['created_at'])); ?>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Email Verified</dt>
                        <dd class="mt-1">
                            <?php if ($student['email_verified']): ?>
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check text-green-400 mr-1"></i>Verified
                                </span>
                            <?php else: ?>
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-exclamation-triangle text-yellow-400 mr-1"></i>Not Verified
                                </span>
                            <?php endif; ?>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Admin Approved</dt>
                        <dd class="mt-1">
                            <?php if ($student['admin_approved']): ?>
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check text-green-400 mr-1"></i>Approved
                                </span>
                            <?php else: ?>
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-clock text-yellow-400 mr-1"></i>Pending
                                </span>
                            <?php endif; ?>
                        </dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Course Progress -->
        <div class="bg-white shadow rounded-lg mt-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Course Progress</h2>
                <p class="mt-1 text-sm text-gray-600">Courses enrolled: <?php echo $student['enrolled_courses']; ?> |
                    Completed: <?php echo $student['completed_courses']; ?></p>
            </div>
            <div class="px-6 py-4">
                <?php if (empty($enrollments)): ?>
                    <p class="text-gray-500 text-center py-4">No course enrollments found.</p>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($enrollments as $enrollment): ?>
                            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                                <div class="flex items-center">
                                    <div
                                        class="flex-shrink-0 w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                        <i class="fas fa-book text-blue-600"></i>
                                    </div>
                                    <div class="ml-4">
                                        <h3 class="text-sm font-medium text-gray-900">
                                            <?php echo htmlspecialchars($enrollment['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                        </h3>
                                        <p class="text-sm text-gray-500">Enrolled:
                                            <?php echo date('M j, Y', strtotime($enrollment['enrollment_date'])); ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <?php
                                    $status = $enrollment['completion_status'];
                                    $statusClass = $status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800';
                                    $statusIcon = $status === 'completed' ? 'fas fa-check-circle' : 'fas fa-clock';
                                    ?>
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $statusClass; ?>">
                                        <i class="<?php echo $statusIcon; ?> mr-1"></i>
                                        <?php echo ucfirst($status); ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Mentor Assignment & Activity Log -->
    <div class="space-y-8">
        <!-- Mentor Assignment -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Mentor Assignment</h2>
            </div>
            <div class="px-6 py-4">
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
        </div>

        <!-- Activity Log -->
        <div>
            <div class="bg-white shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Recent Activity</h2>
                </div>
                <div class="px-6 py-4">
                    <?php if (empty($activity_log)): ?>
                        <p class="text-gray-500 text-center py-4">No activity records found.</p>
                    <?php else: ?>
                        <div class="space-y-3">
                            <?php foreach ($activity_log as $activity): ?>
                                <div class="flex items-start">
                                    <div
                                        class="flex-shrink-0 w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center">
                                        <i class="fas fa-info text-gray-600 text-xs"></i>
                                    </div>
                                    <div class="ml-3 flex-1">
                                        <p class="text-sm text-gray-900"><?php echo htmlspecialchars($activity['action'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            <?php echo date('M j, Y H:i', strtotime($activity['created_at'])); ?>
                                        </p>
                                        <?php if ($activity['notes']): ?>
                                            <p class="text-xs text-gray-600 mt-1">
                                                <?php echo htmlspecialchars($activity['notes'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php require_once '../includes/footer.php'; ?>