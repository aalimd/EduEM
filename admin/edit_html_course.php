<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once '../includes/auth.php';
require_once '../includes/html_sanitizer.php';
checkRole('admin');

$pageTitle = 'Edit Course HTML Content';
require_once '../includes/header.php';

// Get course ID from URL
$courseId = (int) ($_GET['id'] ?? 0);
if ($courseId <= 0) {
    die("Invalid course ID");
}

// Load course data
require_once '../config/db.php';
$db = getDB();
$stmt = $db->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$courseId]);
$course = $stmt->fetch();

if (!$course) {
    die("Course not found");
}

// Load active categories for consistent category/category_id updates
$courseCategories = [];
try {
    $catStmt = $db->query("SELECT id, name FROM categories WHERE is_active = 1 ORDER BY display_order ASC, name ASC");
    $courseCategories = $catStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    error_log("Error loading categories in edit_html_course.php: " . $e->getMessage());
}

// Load existing HTML content
$userHtml = '';

if (!empty($course['html_content'])) {
    // Priority 1: Load from database
    $userHtml = $course['html_content'];
} elseif (!empty($course['directory_name'])) {
    // Priority 2: Fallback to physical file (Legacy)
    $directoryName = (string) $course['directory_name'];
    if (preg_match('/^[a-zA-Z0-9_-]+$/', $directoryName)) {
        $coursesRoot = realpath(__DIR__ . '/../courses');
        $courseFilePath = $coursesRoot ? realpath($coursesRoot . DIRECTORY_SEPARATOR . $directoryName . DIRECTORY_SEPARATOR . 'index.php') : false;
        if ($coursesRoot && $courseFilePath && strncmp($courseFilePath, $coursesRoot . DIRECTORY_SEPARATOR, strlen($coursesRoot) + 1) === 0 && is_file($courseFilePath)) {
            $fileContent = file_get_contents($courseFilePath);
            // Find the user content between the wrapper divs
            if (preg_match('/<div style="max-width: 1200px[^>]*>(.*?)<\/div>\s*<button class="complete-btn"/s', $fileContent, $matches)) {
                $userHtml = $matches[1];
            } elseif (preg_match('/<div class="user-content">(.*?)<\/div>/s', $fileContent, $matches)) {
                $userHtml = $matches[1];
            } else {
                // Fallback: try to get everything inside body
                if (preg_match('/<body[^>]*>(.*?)<\/body>/s', $fileContent, $matches)) {
                    $userHtml = $matches[1];
                }
            }
        }
    }
}

// Simple HTML course updater - SECURITY FIX: Store in DB, no file writes
function updateCourse_simple($courseId, $title, $description, $categoryName, $categoryId, $htmlContent)
{
    require_once '../config/db.php';
    $db = getDB();

    // Sanitize HTML before storing.
    $safeHtmlContent = sanitizeCourseHtmlContent($htmlContent);

    // Update course in database with HTML content
    $stmt = $db->prepare("UPDATE courses SET title = ?, description = ?, category = ?, category_id = ?, html_content = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$title, $description, $categoryName, $categoryId, $safeHtmlContent, $courseId]);

    // NOTE: We no longer write static PHP files - content served via student/view_course.php
    return true;
}

// Handle form submission
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRFToken();
    try {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $categoryId = (int) ($_POST['category_id'] ?? 0);
        $htmlContent = trim($_POST['html_content'] ?? '');

        $categoryStmt = $db->prepare("SELECT id, name FROM categories WHERE id = ? AND is_active = 1");
        $categoryStmt->execute([$categoryId]);
        $categoryRow = $categoryStmt->fetch(PDO::FETCH_ASSOC);

        if (empty($title) || empty($htmlContent) || !$categoryRow) {
            throw new Exception("Title, category, and HTML content are required");
        }

        updateCourse_simple($courseId, $title, $description, $categoryRow['name'], (int) $categoryRow['id'], $htmlContent);
        $message = "Course '{$title}' content updated successfully!";

        // Refresh course data
        $stmt = $db->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->execute([$courseId]);
        $course = $stmt->fetch();

    } catch (Exception $e) {
        $error = "An error occurred while updating the course.";
        error_log("edit_html_course update error: " . $e->getMessage());
    }
}
?>

<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b">
        <h2 class="text-lg font-medium text-gray-900">Edit Course HTML Content</h2>
        <p class="text-sm text-gray-600 mt-1">Editing course: <?php echo htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
    </div>

    <?php if ($message): ?>
        <div class="bg-green-50 p-4 text-green-800">
            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="bg-red-50 p-4 text-red-800">
            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="p-6">
        <?php echo csrfTokenField(); ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Course Title *</label>
                <input type="text" name="title" required value="<?php echo htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                    class="w-full border border-gray-300 rounded-md px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Directory Name</label>
                <input type="text" value="<?php echo htmlspecialchars($course['directory_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" disabled
                    class="w-full border border-gray-300 rounded-md px-3 py-2 bg-gray-50"
                    title="Cannot change directory name">
                <small class="text-xs text-gray-500">Directory name cannot be changed</small>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Category *</label>
                <select name="category_id" required class="w-full border border-gray-300 rounded-md px-3 py-2">
                    <option value="">Select category</option>
                    <?php foreach ($courseCategories as $cat): ?>
                        <option value="<?php echo (int) $cat['id']; ?>" <?php echo ((int) ($course['category_id'] ?? 0)) === (int) $cat['id'] ? ' selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="2"
                    class="w-full border border-gray-300 rounded-md px-3 py-2"><?php echo htmlspecialchars($course['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></textarea>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">HTML Content *</label>
            <textarea name="html_content" rows="20" required
                class="w-full border border-gray-300 rounded-md px-3 py-2 font-mono text-sm"
                placeholder="Paste your complete HTML content here..."><?php echo htmlspecialchars($userHtml, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></textarea>
        </div>

        <div class="flex justify-between">
            <a href="courses.php" class="bg-gray-600 text-white px-6 py-2 rounded-md hover:bg-gray-700">
                <i class="fas fa-arrow-left mr-2"></i> Back to Courses
            </a>
            <div>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                    <i class="fas fa-save mr-2"></i>Update Course
                </button>
            </div>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
