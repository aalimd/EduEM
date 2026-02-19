<?php
/**
 * Simple Courses Page
 * Fallback version with minimal dependencies
 */

require_once __DIR__ . '/../bootstrap.php';

$pageTitle = 'My Courses';
$user = getCurrentUser();

// Basic activation check
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../includes/header.php';

$db = getDB();
$csrfToken = generateCSRFToken();
$enrolledCourses = [];
$availableCourses = [];
$error = '';

// Get enrolled courses
try {
    if ($db) {
        $stmt = $db->prepare("
            SELECT 
                c.id, 
                c.title, 
                c.description, 
                c.directory_name, 
                e.enrollment_date, 
                e.completion_status
            FROM enrollments e 
            JOIN courses c ON e.course_id = c.id 
            WHERE e.student_id = ? AND c.is_active = 1 
            ORDER BY e.enrollment_date DESC
        ");
        $stmt->execute([$user['id']]);
        $enrolledCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (function_exists('hasAccessToCourse')) {
            $enrolledCourses = array_values(array_filter($enrolledCourses, function ($course) use ($user) {
                return hasAccessToCourse((int) $user['id'], (int) ($course['id'] ?? 0));
            }));
        }
    }
} catch (Exception $e) {
    $error = "Unable to load enrolled courses.";
    error_log("Courses error: " . $e->getMessage());
}

// Get available courses
try {
    if ($db) {
        $stmt = $db->prepare("
            SELECT
                c.id,
                c.title,
                c.description,
                c.directory_name
            FROM courses c
            WHERE c.is_active = 1
            AND c.id NOT IN (SELECT course_id FROM enrollments WHERE student_id = ?)
            ORDER BY c.title
            LIMIT 20
        ");
        $stmt->execute([$user['id']]);
        $availableCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (function_exists('hasAccessToCourse')) {
            $availableCourses = array_values(array_filter($availableCourses, function ($course) use ($user) {
                return hasAccessToCourse($user['id'], $course['id']);
            }));
        }
    }
} catch (Exception $e) {
    error_log("Available courses error: " . $e->getMessage());
}
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8"><?php echo $pageTitle; ?></h1>

    <?php if ($error): ?>
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <p class="text-sm text-red-800"><?php echo htmlspecialchars($error); ?></p>
        </div>
    <?php endif; ?>

    <!-- Enrolled Courses -->
    <?php if (!empty($enrolledCourses)): ?>
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">My Enrolled Courses</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($enrolledCourses as $course):
                    $courseUrl = resolveStudentCourseUrl((int) $course['id'], $course['directory_name'] ?? '');
                    ?>
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">
                            <?php echo htmlspecialchars($course['title']); ?>
                        </h3>
                        <p class="text-gray-600 text-sm mb-4">
                            <?php echo htmlspecialchars(substr($course['description'] ?? 'No description', 0, 100)); ?>...
                        </p>
                        <a href="<?php echo htmlspecialchars($courseUrl); ?>"
                            class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center py-2 px-4 rounded-md text-sm font-medium">
                            <i class="fas fa-play mr-1"></i>Continue Course
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Available Courses -->
    <?php if (!empty($availableCourses)): ?>
        <div>
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Available Courses</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($availableCourses as $course): ?>
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">
                            <?php echo htmlspecialchars($course['title']); ?>
                        </h3>
                        <p class="text-gray-600 text-sm mb-4">
                            <?php echo htmlspecialchars(substr($course['description'] ?? 'No description', 0, 100)); ?>...
                        </p>
                        <form method="POST" action="enroll.php">
                            <input type="hidden" name="csrf_token"
                                value="<?php echo htmlspecialchars($csrfToken); ?>">
                            <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                            <button type="submit"
                                class="block w-full bg-green-600 hover:bg-green-700 text-white text-center py-2 px-4 rounded-md text-sm font-medium cursor-pointer">
                                <i class="fas fa-plus mr-1"></i>Enroll Now
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="bg-gray-50 rounded-lg p-8 text-center">
            <i class="fas fa-book-open text-4xl text-gray-400 mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No Available Courses</h3>
            <p class="text-gray-600">Check back later for new content!</p>
        </div>
    <?php endif; ?>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
