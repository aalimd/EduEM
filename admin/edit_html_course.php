<?php
require_once '../includes/auth.php';
checkRole('admin');

$pageTitle = 'Edit Course HTML Content';
require_once '../includes/header.php';

// Get course ID from URL
$courseId = $_GET['id'] ?? 0;
if (!$courseId || !is_numeric($courseId)) {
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

// Load existing HTML content
$userHtml = '';

if (!empty($course['html_content'])) {
    // Priority 1: Load from database
    $userHtml = $course['html_content'];
} elseif (!empty($course['directory_name'])) {
    // Priority 2: Fallback to physical file (Legacy)
    $courseFilePath = __DIR__ . '/../courses/' . $course['directory_name'] . '/index.php';
    if (file_exists($courseFilePath)) {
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

// Simple HTML course updater - SECURITY FIX: Store in DB, no file writes
function updateCourse_simple($courseId, $title, $description, $category, $htmlContent)
{
    require_once '../config/db.php';
    $db = getDB();

    // Sanitize HTML - remove PHP code to prevent RCE
    $safeHtmlContent = preg_replace('/<\?php.*?\?>/s', '', $htmlContent);
    $safeHtmlContent = preg_replace('/<\?=.*?\?>/s', '', $safeHtmlContent);
    $safeHtmlContent = preg_replace('/<\?.*?\?>/s', '', $safeHtmlContent);

    // Update course in database with HTML content
    $stmt = $db->prepare("UPDATE courses SET title = ?, description = ?, category = ?, html_content = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$title, $description, $category, $safeHtmlContent, $courseId]);

    // NOTE: We no longer write static PHP files - content served via student/view_course.php
    return true;
}

// Handle form submission
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $newCategory = trim($_POST['new_category'] ?? '');
        $htmlContent = trim($_POST['html_content'] ?? '');

        // Handle new category
        if ($category === '+ Add New' && !empty($newCategory)) {
            $category = $newCategory;
        }

        if (empty($title) || empty($category) || empty($htmlContent)) {
            throw new Exception("Title, category, and HTML content are required");
        }

        updateCourse_simple($courseId, $title, $description, $category, $htmlContent);
        $message = "Course '{$title}' content updated successfully!";

        // Refresh course data
        $stmt = $db->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->execute([$courseId]);
        $course = $stmt->fetch();

    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b">
        <h2 class="text-lg font-medium text-gray-900">Edit Course HTML Content</h2>
        <p class="text-sm text-gray-600 mt-1">Editing course: <?php echo htmlspecialchars($course['title']); ?></p>
    </div>

    <?php if ($message): ?>
        <div class="bg-green-50 p-4 text-green-800">
            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="bg-red-50 p-4 text-red-800">
            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Course Title *</label>
                <input type="text" name="title" required value="<?php echo htmlspecialchars($course['title']); ?>"
                    class="w-full border border-gray-300 rounded-md px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Directory Name</label>
                <input type="text" value="<?php echo htmlspecialchars($course['directory_name']); ?>" disabled
                    class="w-full border border-gray-300 rounded-md px-3 py-2 bg-gray-50"
                    title="Cannot change directory name">
                <small class="text-xs text-gray-500">Directory name cannot be changed</small>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Category *</label>
                <select name="category" required class="w-full border border-gray-300 rounded-md px-3 py-2">
                    <option value="">Select category</option>
                    <?php
                    // Get existing categories from database
                    try {
                        $stmt = $db->prepare("SELECT DISTINCT category FROM courses ORDER BY category");
                        $stmt->execute();
                        $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

                        foreach ($categories as $cat) {
                            $selected = ($cat === $course['category']) ? ' selected' : '';
                            echo '<option value="' . htmlspecialchars($cat) . '"' . $selected . '>' . htmlspecialchars($cat) . '</option>';
                        }
                    } catch (PDOException $e) {
                        // Ignore errors
                    }
                    ?>
                    <option value="Other">Other</option>
                    <option value="+ Add New">+ Add New Category</option>
                </select>
                <input type="text" name="new_category" placeholder="Or type new category name"
                    class="mt-2 w-full border border-gray-300 rounded-md px-3 py-2" style="display: none;">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="2"
                    class="w-full border border-gray-300 rounded-md px-3 py-2"><?php echo htmlspecialchars($course['description']); ?></textarea>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">HTML Content *</label>
            <textarea name="html_content" rows="20" required
                class="w-full border border-gray-300 rounded-md px-3 py-2 font-mono text-sm"
                placeholder="Paste your complete HTML content here..."><?php echo htmlspecialchars($userHtml); ?></textarea>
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

<script>
    // Handle category selection
    document.addEventListener('DOMContentLoaded', function () {
        const categorySelect = document.querySelector('select[name="category"]');
        const newCategoryInput = document.querySelector('input[name="new_category"]');

        if (categorySelect) {
            categorySelect.addEventListener('change', function () {
                if (this.value === '+ Add New') {
                    newCategoryInput.style.display = 'block';
                    newCategoryInput.required = true;
                    this.required = false;
                } else {
                    newCategoryInput.style.display = 'none';
                    newCategoryInput.required = false;
                    this.required = true;
                }
            });
        }
    });
</script>

<?php require_once '../includes/footer.php'; ?>