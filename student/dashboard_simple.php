<?php
/**
 * Simple Student Dashboard
 * Fallback version with minimal dependencies
 */

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/error_handler.php';

$pageTitle = 'Student Dashboard';
$user = getCurrentUser();

// Basic activation check
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../includes/header.php';

// Initialize variables
$enrolledCourses = 0;
$completedCourses = 0;
$error = '';

// Simple database query
try {
    $db = getDB();
    if ($db) {
        $stmt = $db->prepare("
            SELECT
                COUNT(DISTINCT e.id) as enrolled_count,
                COUNT(DISTINCT CASE WHEN e.completion_status = 'completed' THEN e.id END) as completed_count
            FROM enrollments e
            JOIN courses c ON e.course_id = c.id
            WHERE e.student_id = ? AND c.is_active = 1
        ");
        $stmt->execute([$user['id']]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $enrolledCourses = (int)($result['enrolled_count'] ?? 0);
        $completedCourses = (int)($result['completed_count'] ?? 0);
    }
} catch (Exception $e) {
    $error = "Unable to load dashboard data.";
    error_log("Dashboard error: " . $e->getMessage());
}
?>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                <i class="fas fa-book text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Enrolled Courses</p>
                <p class="text-2xl font-bold"><?php echo $enrolledCourses; ?></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                <i class="fas fa-check-circle text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Completed Courses</p>
                <p class="text-2xl font-bold"><?php echo $completedCourses; ?></p>
            </div>
        </div>
    </div>
</div>

<?php if ($error): ?>
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
        <p class="text-sm text-yellow-800"><?php echo htmlspecialchars($error); ?></p>
    </div>
<?php endif; ?>

<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <a href="courses.php" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50">
            <i class="fas fa-book text-blue-600 text-xl mr-3"></i>
            <span class="font-medium">View All Courses</span>
        </a>
        <a href="progress.php" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50">
            <i class="fas fa-chart-line text-green-600 text-xl mr-3"></i>
            <span class="font-medium">View Progress</span>
        </a>
    </div>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>

