<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once '../bootstrap.php';

$pageTitle = 'Instructor Details';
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

$instructor_id = isset($_GET['instructor_id']) ? (int) $_GET['instructor_id'] : 0;

if (!$instructor_id) {
    echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
        <strong>Error:</strong> Instructor ID not provided.
        <a href="instructors.php" class="underline">← Back to Instructors</a>
    </div>';
    require_once '../includes/footer.php';
    exit;
}

$db = getDB();

// Get instructor information and headline stats
$stmt = $db->prepare("
    SELECT
        u.id,
        u.username,
        u.email,
        u.first_name,
        u.last_name,
        u.role,
        u.email_verified,
        u.admin_approved,
        u.is_active,
        u.created_at,
        COUNT(DISTINCT c.id) AS created_courses,
        COUNT(DISTINCT e.student_id) AS unique_students
    FROM users u
    LEFT JOIN courses c ON u.id = c.instructor_id
    LEFT JOIN enrollments e ON e.course_id = c.id
    WHERE u.id = ? AND u.role = 'instructor'
    GROUP BY u.id
");
$stmt->execute([$instructor_id]);
$instructor = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$instructor) {
    echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
        <strong>Error:</strong> Instructor not found.
        <a href="instructors.php" class="underline">← Back to Instructors</a>
    </div>';
    require_once '../includes/footer.php';
    exit;
}

// Get instructor courses
$stmt = $db->prepare("
    SELECT
        c.id,
        c.title,
        c.directory_name,
        c.category,
        c.level,
        c.is_active,
        COUNT(e.id) AS enrolled_students,
        COUNT(CASE WHEN e.completion_status = 'completed' THEN 1 END) AS completed_students
    FROM courses c
    LEFT JOIN enrollments e ON c.id = e.course_id
    WHERE c.instructor_id = ?
    GROUP BY c.id, c.title, c.directory_name, c.category, c.level, c.is_active
    ORDER BY c.title
");
$stmt->execute([$instructor_id]);
$instructor_courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Recent activity log (if any)
$stmt = $db->prepare("
    SELECT action, created_at, notes, performed_by
    FROM user_activation_logs
    WHERE user_id = ?
    ORDER BY created_at DESC LIMIT 10
");
$stmt->execute([$instructor_id]);
$activity_log = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="bg-white shadow">
    <div class="px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <a href="instructors.php" class="text-gray-400 hover:text-gray-600 mr-4">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900"><?php echo htmlspecialchars($instructor['first_name'] . ' ' . $instructor['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h1>
                    <p class="text-sm text-gray-500"><?php echo htmlspecialchars($instructor['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> • Instructor</p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <?php if ((int) ($instructor['is_active'] ?? 0) === 1): ?>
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
    <!-- Instructor Information -->
    <div class="lg:col-span-2">
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Instructor Information</h2>
            </div>
            <div class="px-6 py-4">
                <dl class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Full Name</dt>
                        <dd class="mt-1 text-sm text-gray-900"><?php echo htmlspecialchars($instructor['first_name'] . ' ' . $instructor['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Username</dt>
                        <dd class="mt-1 text-sm text-gray-900"><?php echo htmlspecialchars($instructor['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Email</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <a href="mailto:<?php echo htmlspecialchars($instructor['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" class="text-blue-600 hover:text-blue-800">
                                <?php echo htmlspecialchars($instructor['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                            </a>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Registration Date</dt>
                        <dd class="mt-1 text-sm text-gray-900"><?php echo date('M j, Y', strtotime($instructor['created_at'])); ?></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Email Verified</dt>
                        <dd class="mt-1">
                            <?php if ((int) ($instructor['email_verified'] ?? 0) === 1): ?>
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
                            <?php if ((int) ($instructor['admin_approved'] ?? 0) === 1): ?>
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

        <!-- Instructor Courses -->
        <div class="bg-white shadow rounded-lg mt-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Instructor Courses</h2>
                <p class="mt-1 text-sm text-gray-600">
                    Courses: <?php echo (int) ($instructor['created_courses'] ?? 0); ?> |
                    Unique students: <?php echo (int) ($instructor['unique_students'] ?? 0); ?>
                </p>
            </div>
            <div class="px-6 py-4">
                <?php if (empty($instructor_courses)): ?>
                    <p class="text-gray-500 text-center py-4">No courses found for this instructor.</p>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($instructor_courses as $course): ?>
                            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                                        <i class="fas fa-book text-green-600"></i>
                                    </div>
                                    <div class="ml-4">
                                        <h3 class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h3>
                                        <p class="text-sm text-gray-500">
                                            <?php echo htmlspecialchars((string) ($course['category'] ?? '')); ?>
                                            <?php if (!empty($course['level'])): ?>
                                                • <?php echo htmlspecialchars((string) $course['level']); ?>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-4">
                                    <?php if ((int) ($course['is_active'] ?? 0) === 1): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <i class="fas fa-circle text-green-400 mr-1"></i>Active
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            <i class="fas fa-circle text-gray-400 mr-1"></i>Inactive
                                        </span>
                                    <?php endif; ?>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-900"><?php echo (int) ($course['enrolled_students'] ?? 0); ?> enrolled</p>
                                        <p class="text-sm text-gray-500"><?php echo (int) ($course['completed_students'] ?? 0); ?> completed</p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Sidebar Stats -->
    <div class="space-y-6">
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Quick Stats</h2>
            </div>
            <div class="px-6 py-4 space-y-4">
                <div class="flex justify-between">
                    <span class="text-sm text-gray-500">Courses</span>
                    <span class="text-sm font-medium text-gray-900"><?php echo (int) ($instructor['created_courses'] ?? 0); ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-500">Unique Students</span>
                    <span class="text-sm font-medium text-gray-900"><?php echo (int) ($instructor['unique_students'] ?? 0); ?></span>
                </div>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Recent Activity</h2>
            </div>
            <div class="px-6 py-4">
                <?php if (empty($activity_log)): ?>
                    <p class="text-sm text-gray-500">No activity log entries found.</p>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach ($activity_log as $log): ?>
                            <div class="border-l-4 border-blue-200 pl-3">
                                <p class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars((string) ($log['action'] ?? '')); ?></p>
                                <p class="text-xs text-gray-500"><?php echo date('M j, Y H:i', strtotime($log['created_at'])); ?></p>
                                <?php if (!empty($log['notes'])): ?>
                                    <p class="text-xs text-gray-600 mt-1"><?php echo htmlspecialchars((string) $log['notes']); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

