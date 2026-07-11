<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once '../bootstrap.php';

$pageTitle = 'Mentor Details';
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

$mentor_id = isset($_GET['mentor_id']) ? (int)$_GET['mentor_id'] : 0;

if (!$mentor_id) {
    echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
        <strong>Error:</strong> Mentor ID not provided.
        <a href="mentors.php" class="underline">← Back to Mentors</a>
    </div>';
    require_once '../includes/footer.php';
    exit;
}

// Get mentor information
$db = getDB();
$stmt = $db->prepare("
    SELECT u.id, u.username, u.email, u.first_name, u.last_name, u.role,
           u.email_verified, u.admin_approved, u.is_active, u.created_at,
           COUNT(DISTINCT ma.student_id) as mentored_students,
           COUNT(DISTINCT c.id) as assigned_courses
    FROM users u
    LEFT JOIN mentor_assignments ma ON u.id = ma.mentor_id AND ma.status = 'active'
    LEFT JOIN courses c ON u.id = c.instructor_id
    WHERE u.id = ? AND u.role = 'mentor'
    GROUP BY u.id
");
$stmt->execute([$mentor_id]);
$mentor = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$mentor) {
    echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
        <strong>Error:</strong> Mentor not found.
        <a href="mentors.php" class="underline">← Back to Mentors</a>
    </div>';
    require_once '../includes/footer.php';
    exit;
}

// Get mentor's assigned students
$stmt = $db->prepare("
    SELECT DISTINCT u.id, u.username, u.first_name, u.last_name, u.email,
           COUNT(e.id) as courses_enrolled,
           COUNT(CASE WHEN e.completion_status = 'completed' THEN 1 END) as courses_completed
    FROM users u
    INNER JOIN mentor_assignments ma ON u.id = ma.student_id AND ma.mentor_id = ? AND ma.status = 'active'
    LEFT JOIN enrollments e ON u.id = e.student_id
    GROUP BY u.id, u.username, u.first_name, u.last_name, u.email
    ORDER BY u.first_name, u.last_name
");
$stmt->execute([$mentor_id]);
$assigned_students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get mentor's courses
$stmt = $db->prepare("
    SELECT c.id, c.title, c.directory_name, c.category, c.level, c.is_active,
           COUNT(e.id) as enrolled_students,
           COUNT(CASE WHEN e.completion_status = 'completed' THEN 1 END) as completed_students
    FROM courses c
    LEFT JOIN enrollments e ON c.id = e.course_id
    LEFT JOIN mentor_assignments ma ON e.student_id = ma.student_id AND ma.mentor_id = ? AND ma.status = 'active'
    WHERE c.instructor_id = ?
    GROUP BY c.id, c.title, c.directory_name, c.category, c.level, c.is_active
    ORDER BY c.title
");
$stmt->execute([$mentor_id, $mentor_id]);
$mentor_courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get mentor activity log
$stmt = $db->prepare("
    SELECT action, created_at, notes, performed_by
    FROM user_activation_logs
    WHERE user_id = ?
    ORDER BY created_at DESC LIMIT 10
");
$stmt->execute([$mentor_id]);
$activity_log = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="bg-white shadow">
    <div class="px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <a href="mentors.php" class="text-gray-400 hover:text-gray-600 mr-4">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900"><?php echo htmlspecialchars($mentor['first_name'] . ' ' . $mentor['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h1>
                    <p class="text-sm text-gray-500"><?php echo htmlspecialchars($mentor['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> • Mentor</p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <?php if ($mentor['is_active']): ?>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        <i class="fas fa-circle text-green-400 mr-1"></i>Active
                    </span>
                <?php else: ?>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                        <i class="fas fa-circle text-red-400 mr-1"></i>Inactive
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Mentor Information -->
    <div class="lg:col-span-2">
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Mentor Information</h2>
            </div>
            <div class="px-6 py-4">
                <dl class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Full Name</dt>
                        <dd class="mt-1 text-sm text-gray-900"><?php echo htmlspecialchars($mentor['first_name'] . ' ' . $mentor['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Username</dt>
                        <dd class="mt-1 text-sm text-gray-900"><?php echo htmlspecialchars($mentor['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Email</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <a href="mailto:<?php echo htmlspecialchars($mentor['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" class="text-blue-600 hover:text-blue-800">
                                <?php echo htmlspecialchars($mentor['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                            </a>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Registration Date</dt>
                        <dd class="mt-1 text-sm text-gray-900"><?php echo date('M j, Y', strtotime($mentor['created_at'])); ?></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Email Verified</dt>
                        <dd class="mt-1">
                            <?php if ($mentor['email_verified']): ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check text-green-400 mr-1"></i>Verified
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-exclamation-triangle text-yellow-400 mr-1"></i>Not Verified
                                </span>
                            <?php endif; ?>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Admin Approved</dt>
                        <dd class="mt-1">
                            <?php if ($mentor['admin_approved']): ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check text-green-400 mr-1"></i>Approved
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-clock text-yellow-400 mr-1"></i>Pending
                                </span>
                            <?php endif; ?>
                        </dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Assigned Students -->
        <div class="bg-white shadow rounded-lg mt-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Assigned Students</h2>
                <p class="mt-1 text-sm text-gray-600">Total students: <?php echo $mentor['mentored_students']; ?></p>
            </div>
            <div class="px-6 py-4">
                <?php if (empty($assigned_students)): ?>
                    <p class="text-gray-500 text-center py-4">No students assigned to this mentor.</p>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($assigned_students as $student): ?>
                            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                        <span class="text-blue-600 font-semibold text-sm">
                                            <?php echo strtoupper(substr($student['first_name'], 0, 1)); ?>
                                        </span>
                                    </div>
                                    <div class="ml-4">
                                        <h3 class="text-sm font-medium text-gray-900">
                                            <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                        </h3>
                                        <p class="text-sm text-gray-500"><?php echo htmlspecialchars($student['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-4">
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-900"><?php echo $student['courses_enrolled']; ?> enrolled</p>
                                        <p class="text-sm text-gray-500"><?php echo $student['courses_completed']; ?> completed</p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Mentor Courses -->
        <div class="bg-white shadow rounded-lg mt-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Mentor Courses</h2>
                <p class="mt-1 text-sm text-gray-600">Courses created: <?php echo $mentor['assigned_courses']; ?></p>
            </div>
            <div class="px-6 py-4">
                <?php if (empty($mentor_courses)): ?>
                    <p class="text-gray-500 text-center py-4">No courses created by this mentor.</p>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($mentor_courses as $course): ?>
                            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                                        <i class="fas fa-book text-green-600"></i>
                                    </div>
                                    <div class="ml-4">
                                        <h3 class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h3>
                                        <p class="text-sm text-gray-500"><?php echo htmlspecialchars($course['category'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> • <?php echo htmlspecialchars($course['level'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-4">
                                    <?php if ($course['is_active']): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <i class="fas fa-circle text-green-400 mr-1"></i>Active
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            <i class="fas fa-circle text-gray-400 mr-1"></i>Inactive
                                        </span>
                                    <?php endif; ?>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-900"><?php echo $course['enrolled_students']; ?> enrolled</p>
                                        <p class="text-sm text-gray-500"><?php echo $course['completed_students']; ?> completed</p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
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
                                <div class="flex-shrink-0 w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center">
                                    <i class="fas fa-info text-gray-600 text-xs"></i>
                                </div>
                                <div class="ml-3 flex-1">
                                    <p class="text-sm text-gray-900"><?php echo htmlspecialchars($activity['action'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
                                    <p class="text-xs text-gray-500"><?php echo date('M j, Y H:i', strtotime($activity['created_at'])); ?></p>
                                    <?php if ($activity['notes']): ?>
                                        <p class="text-xs text-gray-600 mt-1"><?php echo htmlspecialchars($activity['notes'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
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
