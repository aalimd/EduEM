<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Course Revisions Management
 * Allow instructors to view and manage course content revisions
 */

require_once '../includes/auth.php';
require_once '../includes/instructor_course_manager.php';

// Get user first, then check role
$user = getCurrentUser();

// Admin can access all instructor functions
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

	// Enforce full account activation before rendering anything
	requireFullActivation();
	
	$course_id = isset($_GET['course_id']) ? (int) $_GET['course_id'] : 0;

if (!$course_id) {
    header('Location: courses.php');
    exit;
}

// Verify instructor owns this course (admin can access all courses)
$db = getDB();
try {
    if ($user['role'] === 'admin') {
        // Admins can access any course
        $stmt = $db->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->execute([$course_id]);
    } else {
        // Instructors can only access their own courses
        $stmt = $db->prepare("SELECT * FROM courses WHERE id = ? AND instructor_id = ?");
        $stmt->execute([$course_id, $user['id']]);
    }
    $course = $stmt->fetch();

    if (!$course) {
        die('Course not found or access denied');
    }

    // Get course revisions
    $stmt = $db->prepare("SELECT * FROM course_revisions WHERE course_id = ? ORDER BY revision_number DESC");
    $stmt->execute([$course_id]);
    $revisions = $stmt->fetchAll();

} catch (Exception $e) {
    error_log("Error loading course revisions: " . $e->getMessage());
    die('Error loading course revisions');
}

// Handle form submission for creating new revision
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = 'Security validation failed. Please try again.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'create_revision') {
            try {
                // Get the latest revision number
                $stmt = $db->prepare("SELECT MAX(revision_number) as max_revision FROM course_revisions WHERE course_id = ?");
                $stmt->execute([$course_id]);
                $result = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
                $next_revision = ($result['max_revision'] ?? 0) + 1;

                // Fix: Read the actual course content from file
                require_once __DIR__ . '/../includes/security.php';
                $courseFilePath = resolveSafeCourseFilePath((string) ($course['directory_name'] ?? ''), 'index.php') ?? '';
                $content = '';

                if (file_exists($courseFilePath)) {
                    $fileContent = file_get_contents($courseFilePath);
                    // Extract the HTML content from the PHP file (between the content divs or comments)
                    // Logic consistent with edit_course_content.php
                    if (preg_match('/<div[^>]*class="[^"]*content[^"]*"[^>]*>(.*?)<\/div>/s', $fileContent, $matches)) {
                        $content = $matches[1];
                    } elseif (preg_match('/<!-- Course Content Start -->(.*?)<!-- Course Content End -->/s', $fileContent, $matches)) {
                        $content = $matches[1];
                    } else {
                        // Fallback: try to grab reasonable content if standard markers missing
                        // But for now, save nothing if structure is unrecognized is safer than saving garbage
                        $content = '';
                    }
                }

                // Create new revision
                $stmt = $db->prepare("
                    INSERT INTO course_revisions (course_id, revision_number, title, description, content, created_by) 
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $course_id,
                    $next_revision,
                    $course['title'],
                    $course['description'],
                    $content,
                    $user['id']
                ]);

                $success = 'Revision ' . $next_revision . ' created successfully!';

                // Refresh revisions list
                $stmt = $db->prepare("SELECT * FROM course_revisions WHERE course_id = ? ORDER BY revision_number DESC");
                $stmt->execute([$course_id]);
                $revisions = $stmt->fetchAll();

            } catch (Exception $e) {
                error_log("Error creating revision: " . $e->getMessage());
                $error = 'Failed to create revision. Please try again.';
            }
        }
    }
}

$pageTitle = 'Course Revisions: ' . htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
require_once '../includes/header.php';
?>

<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Course Revisions</h1>
                <p class="text-gray-600 mt-2">Manage content versions for
                    "<?php echo htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"</p>
            </div>
            <a href="course_edit.php?id=<?php echo $course['id']; ?>&tab=advanced"
                class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium">
                <i class="fas fa-arrow-left mr-2"></i>Back to Course
            </a>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-6 flex items-center">
            <i class="fas fa-exclamation-circle mr-2"></i>
            <?php echo htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-6 flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            <?php echo htmlspecialchars($success, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <!-- Create New Revision -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Create New Revision</h2>
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-info-circle text-blue-400"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-blue-800">About Course Revisions</h3>
                    <div class="mt-2 text-sm text-blue-700">
                        <p>Creating a new revision will save the current state of your course content. You can later
                            restore to any previous revision if needed.</p>
                    </div>
                </div>
            </div>
        </div>
        <form method="POST" class="flex justify-end">
            <input type="hidden" name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="action" value="create_revision">
            <button type="submit"
                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <i class="fas fa-plus-circle mr-2"></i>Create Revision
            </button>
        </form>
    </div>

    <!-- Revision History -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-900">Revision History</h2>
        </div>

        <?php if (empty($revisions)): ?>
            <div class="px-6 py-8 text-center text-gray-500">
                <i class="fas fa-history text-4xl mb-4"></i>
                <p>No revisions created yet</p>
                <p class="mt-2 text-sm">Create your first revision using the button above</p>
            </div>
        <?php else: ?>
            <div class="divide-y divide-gray-200">
                <?php foreach ($revisions as $revision): ?>
                    <div class="px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                                    <span
                                        class="text-lg font-bold text-blue-800">v<?php echo $revision['revision_number']; ?></span>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-medium text-gray-900">Revision
                                        <?php echo $revision['revision_number']; ?>
                                    </h3>
                                    <p class="text-sm text-gray-500">Created on
                                        <?php echo date('M j, Y g:i A', strtotime($revision['created_at'])); ?>
                                    </p>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <button class="px-3 py-1 bg-blue-100 text-blue-700 rounded-md text-sm hover:bg-blue-200">
                                    <i class="fas fa-eye mr-1"></i>View
                                </button>
                                <button class="px-3 py-1 bg-green-100 text-green-700 rounded-md text-sm hover:bg-green-200">
                                    <i class="fas fa-undo mr-1"></i>Restore
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Revision Comparison -->
    <div class="mt-8 bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Compare Revisions</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Select Revision</label>
                <select
                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option>Select a revision...</option>
                    <?php foreach ($revisions as $revision): ?>
                        <option value="<?php echo $revision['revision_number']; ?>">Revision
                            <?php echo $revision['revision_number']; ?>
                            (<?php echo date('M j, Y', strtotime($revision['created_at'])); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Compare With</label>
                <select
                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option>Select a revision...</option>
                    <?php foreach ($revisions as $revision): ?>
                        <option value="<?php echo $revision['revision_number']; ?>">Revision
                            <?php echo $revision['revision_number']; ?>
                            (<?php echo date('M j, Y', strtotime($revision['created_at'])); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="mt-4 flex justify-end">
            <button
                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <i class="fas fa-columns mr-2"></i>Compare Revisions
            </button>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
