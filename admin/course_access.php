<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once '../includes/auth.php';
checkRole('admin');

$pageTitle = 'Access Courses';
require_once '../includes/header.php';

try {
    $db = getDB();
    
    // Get all active courses
    $stmt = $db->prepare("SELECT id, title, description, directory_name FROM courses WHERE is_active = 1 ORDER BY title");
    $stmt->execute();
    $courses = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $error = "Error loading courses.";
}
?>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-medium text-gray-900">Access Courses</h2>
        <p class="mt-1 text-sm text-gray-500">As an administrator, you can access any course directly without enrollment.</p>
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
        <?php if (empty($courses)): ?>
            <div class="px-6 py-4 text-center text-gray-500">
                No courses available at the moment.
            </div>
        <?php else: ?>
            <?php foreach ($courses as $course):
                $courseDir = $course['directory_name'] ?? '';
                $isSafeCourseDir = is_string($courseDir) && preg_match('/^[a-zA-Z0-9_-]+$/', $courseDir);
                $courseFilePath = ($isSafeCourseDir && $courseDir !== '') ? (__DIR__ . '/../courses/' . $courseDir . '/index.php') : '';
                $courseUrl = ($courseFilePath !== '' && file_exists($courseFilePath))
                    ? "../courses/" . rawurlencode((string) $courseDir) . "/"
                    : "../student/view_course.php?id=" . (int) $course['id'];
                ?>
                <div class="px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                                <i class="fas fa-book text-blue-600"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900"><?php echo htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h3>
                                <p class="text-sm text-gray-500 mt-1"><?php echo htmlspecialchars($course['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <a href="<?php echo htmlspecialchars($courseUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" target="_blank" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none">
                                <i class="fas fa-external-link-alt mr-2"></i>
                                Access Course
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
