<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once '../includes/auth.php';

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

	// Enforce full account activation before rendering anything
	requireFullActivation();
	
	$pageTitle = 'Instructors';
	require_once '../includes/header.php';

try {
    $db = getDB();

    // Get all instructors with their course + student counts.
    $stmt = $db->prepare("
        SELECT
            u.id,
            u.first_name,
            u.last_name,
            u.email,
            u.is_active,
            COUNT(DISTINCT c.id) AS course_count,
            COUNT(DISTINCT e.student_id) AS student_count
        FROM users u
        LEFT JOIN courses c ON c.instructor_id = u.id
        LEFT JOIN enrollments e ON e.course_id = c.id
        WHERE u.role = 'instructor'
        GROUP BY u.id, u.first_name, u.last_name, u.email, u.is_active
        ORDER BY u.first_name, u.last_name
    ");
    $stmt->execute();
    $instructors = $stmt->fetchAll();

} catch (PDOException $e) {
    $error = "Error loading instructors.";
}
?>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-medium text-gray-900">Instructors</h2>
    </div>

    <?php if (isset($error)): ?>
        <div class="bg-red-50 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-red-800">
                        <?php echo htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                    </p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="divide-y divide-gray-200">
        <?php if (empty($instructors)): ?>
            <div class="px-6 py-4 text-center text-gray-500">
                No instructors found.
            </div>
        <?php else: ?>
            <?php foreach ($instructors as $instructor): ?>
                <div class="px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                                <span class="text-blue-800 font-medium">
                                    <?php echo strtoupper(substr($instructor['first_name'], 0, 1) . substr($instructor['last_name'], 0, 1)); ?>
                                </span>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900">
                                    <?php echo htmlspecialchars($instructor['first_name'] . ' ' . $instructor['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </h3>
                                <p class="text-sm text-gray-500">
                                    <?php echo htmlspecialchars($instructor['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </p>
                                <p class="text-xs text-gray-500 mt-1">
                                    Courses: <?php echo (int) ($instructor['course_count'] ?? 0); ?> •
                                    Students: <?php echo (int) ($instructor['student_count'] ?? 0); ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <?php if ($instructor['is_active']): ?>
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mr-3">
                                    Active
                                </span>
                            <?php else: ?>
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 mr-3">
                                    Inactive
                                </span>
                            <?php endif; ?>

                            <a href="instructor_details.php?instructor_id=<?php echo (int) $instructor['id']; ?>"
                                class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none">
                                <i class="fas fa-eye mr-2"></i>
                                View Details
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
