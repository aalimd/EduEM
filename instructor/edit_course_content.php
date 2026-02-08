<?php
require_once '../includes/auth.php';

$pageTitle = 'Edit Course Content';

// Check role first - Admin can access all instructor functions
$user = getCurrentUser();
if (!$user || ($user['role'] !== 'instructor' && $user['role'] !== 'admin')) {
    $redirects = [
        'admin' => '../admin/dashboard.php',
        'supervisor' => '../supervisor/dashboard.php',
        'mentor' => '../mentor/dashboard.php',
        'student' => '../student/dashboard.php'
    ];
    $target = $redirects[$user['role'] ?? 'student'] ?? '../student/dashboard.php';
    header('Location: ' . $target);
    exit;
}

requireFullActivation();

require_once '../includes/header.php';

// Get course ID from URL
$courseId = $_GET['id'] ?? 0;
if (!$courseId || !is_numeric($courseId)) {
    die("Access denied");
}

// Load course data and verify ownership (admin can access all courses)
$db = getDB();
if ($user['role'] === 'admin') {
    // Admins can edit any course
    $stmt = $db->prepare("SELECT * FROM courses WHERE id = ?");
    $stmt->execute([$courseId]);
    $course = $stmt->fetch();
    if (!$course) {
        die("Access denied");
    }
} else {
    // Instructors can only edit their own courses
    $stmt = $db->prepare("SELECT * FROM courses WHERE id = ? AND instructor_id = ?");
    $stmt->execute([$courseId, $user['id']]);
    $course = $stmt->fetch();
    if (!$course) {
        // Provide helpful error message
        $stmt = $db->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->execute([$courseId]);
        $courseExists = $stmt->fetch();
        if ($courseExists) {
            error_log("Access denied: User {$user['id']} tried to edit course {$courseId} owned by {$courseExists['instructor_id']}");
            die("Access denied");
        } else {
            die("Access denied");
        }
    }
}

// Load existing course content
$courseFilePath = __DIR__ . '/../courses/' . $course['directory_name'] . '/index.php';
$content = '';
$canEdit = true;

if (file_exists($courseFilePath)) {
    $content = file_get_contents($courseFilePath);

    // Extract the HTML content from the PHP file (between the content divs)
    if (preg_match('/<div[^>]*class="[^"]*content[^"]*"[^>]*>(.*?)<\/div>/s', $content, $matches)) {
        $content = $matches[1];
    } elseif (preg_match('/<!-- Course Content Start -->(.*?)<!-- Course Content End -->/s', $content, $matches)) {
        $content = $matches[1];
    }
} else {
    $canEdit = false;
    $error = "Course file not found. Please contact administrator.";
}

// Handle form submission
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_content'])) {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $message = '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">Security validation failed. Please try again.</div>';
    } else {
        $newContent = $_POST['course_content'] ?? '';

        // Sanitize: strip dangerous tags and PHP code
        $newContent = strip_tags($newContent, '<p><br><strong><em><u><h1><h2><h3><h4><h5><h6><ul><ol><li><a><img><table><tr><td><th><thead><tbody><div><span>');

        // SECURITY FIX: Remove dangerous event handlers and javascript: URLs to prevent XSS
        // Remove all on* attributes (onclick, onerror, onload, onmouseover, etc.)
        $newContent = preg_replace('/\s+on\w+\s*=\s*(["\'])[^"\']*\1/i', '', $newContent);
        $newContent = preg_replace('/\s+on\w+\s*=\s*[^\s>]*/i', '', $newContent);

        // Remove javascript: and data: URLs from href and src attributes
        $newContent = preg_replace('/href\s*=\s*(["\'])javascript:[^"\']*\1/i', 'href=$1#$1', $newContent);
        $newContent = preg_replace('/src\s*=\s*(["\'])javascript:[^"\']*\1/i', 'src=$1#$1', $newContent);
        $newContent = preg_replace('/href\s*=\s*(["\'])data:[^"\']*\1/i', 'href=$1#$1', $newContent);
        $newContent = preg_replace('/src\s*=\s*(["\'])data:[^"\']*\1/i', 'src=$1#$1', $newContent);

        // SECURITY FIX: Remove any PHP code to prevent RCE
        $newContent = preg_replace('/<\?php.*?\?>/s', '', $newContent);
        $newContent = preg_replace('/<\?=.*?\?>/s', '', $newContent);
        $newContent = preg_replace('/<\?.*?\?>/s', '', $newContent);

        try {
            // Update database with new content instead of writing to file
            $stmt = $db->prepare("UPDATE courses SET html_content = ?, updated_at = NOW() WHERE id = ?");
            $result = $stmt->execute([$newContent, $courseId]);

            if ($result) {
                $message = '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">Course content updated successfully!</div>';

                // Log the action
                if (class_exists('AuditLog')) {
                    AuditLog::log($user['id'], 'course_content_edit', 'Updated course content', [
                        'course_id' => $courseId,
                        'course_title' => $course['title']
                    ]);
                }
            } else {
                $message = '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">Failed to save course content. Please try again.</div>';
            }
        } catch (Exception $e) {
            error_log("Error updating course content: " . $e->getMessage());
            $message = '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">Error updating course content. Please try again.</div>';
        }
    }
}
?>

<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Edit Course Content</h1>
                <p class="text-gray-600 mt-2">Modify the content of:
                    <strong><?php echo htmlspecialchars($course['title']); ?></strong>
                </p>
            </div>
            <div class="flex gap-3">
                <a href="course_detail.php?id=<?php echo $course['id']; ?>"
                    class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Course
                </a>
                <a href="courses.php" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg font-medium">
                    <i class="fas fa-list mr-2"></i>All Courses
                </a>
            </div>
        </div>
    </div>

    <?php echo $message; ?>

    <?php if ($canEdit): ?>
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-800">Course Content Editor</h2>
                <p class="text-sm text-gray-600 mt-1">Edit the HTML content of your course. Changes will be reflected
                    immediately.</p>
            </div>

            <form method="POST" class="p-6">
                <input type="hidden" name="csrf_token"
                    value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="save_content" value="1">

                <div class="mb-4">
                    <label for="course_content" class="block text-sm font-medium text-gray-700 mb-2">
                        Course Content (HTML)
                    </label>
                    <div class="mb-2">
                        <button type="button" onclick="insertTag('<p>', '</p>')"
                            class="px-3 py-1 bg-gray-200 hover:bg-gray-300 rounded text-sm mr-1 mb-1">Paragraph</button>
                        <button type="button" onclick="insertTag('<strong>', '</strong>')"
                            class="px-3 py-1 bg-gray-200 hover:bg-gray-300 rounded text-sm mr-1 mb-1">Bold</button>
                        <button type="button" onclick="insertTag('<em>', '</em>')"
                            class="px-3 py-1 bg-gray-200 hover:bg-gray-300 rounded text-sm mr-1 mb-1">Italic</button>
                        <button type="button" onclick="insertTag('<h2>', '</h2>')"
                            class="px-3 py-1 bg-gray-200 hover:bg-gray-300 rounded text-sm mr-1 mb-1">Heading 2</button>
                        <button type="button" onclick="insertTag('<h3>', '</h3>')"
                            class="px-3 py-1 bg-gray-200 hover:bg-gray-300 rounded text-sm mr-1 mb-1">Heading 3</button>
                        <button type="button" onclick="insertTag('<ul>', '</ul>')"
                            class="px-3 py-1 bg-gray-200 hover:bg-gray-300 rounded text-sm mr-1 mb-1">List</button>
                        <button type="button" onclick="insertTag('<li>', '</li>')"
                            class="px-3 py-1 bg-gray-200 hover:bg-gray-300 rounded text-sm mr-1 mb-1">List Item</button>
                    </div>
                    <textarea id="course_content" name="course_content" rows="20"
                        class="w-full border border-gray-300 rounded-md shadow-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 font-mono text-sm"
                        placeholder="Enter your course content here..."><?php echo htmlspecialchars($content); ?></textarea>
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="course_detail.php?id=<?php echo $course['id']; ?>"
                        class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <i class="fas fa-save mr-2"></i>Save Content
                    </button>
                </div>
            </form>
        </div>

        <script>
            function insertTag(openTag, closeTag) {
                const textarea = document.getElementById('course_content');
                const start = textarea.selectionStart;
                const end = textarea.selectionEnd;
                const selectedText = textarea.value.substring(start, end);
                const replacement = openTag + selectedText + closeTag;

                textarea.value = textarea.value.substring(0, start) + replacement + textarea.value.substring(end);
                textarea.focus();
                textarea.selectionStart = start + openTag.length;
                textarea.selectionEnd = start + openTag.length + selectedText.length;
            }
        </script>

    <?php else: ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <strong>Error:</strong> <?php echo htmlspecialchars($error ?? 'Unable to edit course content.'); ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>