<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Course Assessments Management
 * Allow instructors to create and manage course assessments
 */

require_once '../includes/auth.php';
require_once '../includes/instructor_course_manager.php';

// Standard authentication protocol
	requireLogin();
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
	$course_id = isset($_GET['course_id']) ? (int) $_GET['course_id'] : (isset($_GET['id']) ? (int) $_GET['id'] : 0);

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
} catch (Exception $e) {
    error_log("Error loading course: " . $e->getMessage());
    die('Error loading course');
}

// Handle form submission for new assessment
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = 'Security validation failed. Please try again.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'create_quiz') {
            $title = trim($_POST['title']);
            $description = trim($_POST['description']);
            $passing_score = (int) $_POST['passing_score'];

            if (empty($title)) {
                $error = 'Assessment title is required.';
            } else {
                try {
                    $stmt = $db->prepare("
                        INSERT INTO assessments (course_id, title, description, type, passing_score, created_at) 
                        VALUES (?, ?, ?, 'quiz', ?, NOW())
                    ");
                    $stmt->execute([$course_id, $title, $description, $passing_score]);
                    $new_quiz_id = $db->lastInsertId();
                    header("Location: edit_assessment.php?id=" . $new_quiz_id);
                    exit;
                } catch (Exception $e) {
                    error_log("Error creating quiz: " . $e->getMessage());
                    $error = 'Failed to create quiz. Please try again.';
                }
            }
        }
    }
}

// Get existing assessments
try {
    $stmt = $db->prepare("SELECT * FROM assessments WHERE course_id = ? ORDER BY created_at DESC");
    $stmt->execute([$course_id]);
    $assessments = $stmt->fetchAll();
} catch (Exception $e) {
    $assessments = [];
}

$pageTitle = 'Course Assessments: ' . htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
require_once '../includes/header.php';
?>

<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Course Assessments</h1>
                <p class="text-gray-600 mt-2">Manage quizzes and assignments for
                    "<?php echo htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"</p>
            </div>
            <a href="course_edit.php?id=<?php echo $course['id']; ?>&tab=assessments"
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

    <!-- Create New Assessment -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Create New Assessment</h2>
        <form method="POST" class="space-y-6"
            onsubmit="this.querySelector('button[type=submit]').disabled = true; this.querySelector('button[type=submit]').innerHTML = '<i class=\'fas fa-spinner fa-spin mr-2\'></i>Creating...';">
            <input type="hidden" name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="action" value="create_quiz">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700">Assessment Title *</label>
                    <input type="text" name="title" id="title"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        required>
                </div>

                <div>
                    <label for="passing_score" class="block text-sm font-medium text-gray-700">Passing Score (%)</label>
                    <input type="number" name="passing_score" id="passing_score" min="0" max="100" value="70"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <textarea name="description" id="description" rows="3"
                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    <i class="fas fa-plus mr-2"></i>Create Quiz
                </button>
            </div>
        </form>
    </div>

    <!-- Existing Assessments -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-900">Existing Assessments</h2>
        </div>

        <?php if (empty($assessments)): ?>
            <div class="px-6 py-8 text-center text-gray-500">
                <i class="fas fa-tasks text-4xl mb-4"></i>
                <p>No assessments created yet</p>
                <p class="mt-2 text-sm">Create your first quiz or assignment above</p>
            </div>
        <?php else: ?>
            <div class="divide-y divide-gray-200">
                <?php foreach ($assessments as $assessment): ?>
                    <div class="px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-medium text-gray-900">
                                    <?php echo htmlspecialchars($assessment['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </h3>
                                <p class="text-sm text-gray-500 mt-1">
                                    <?php echo htmlspecialchars($assessment['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </p>
                                <div class="flex items-center mt-2 space-x-4">
                                    <span class="inline-flex items-center text-sm text-gray-500">
                                        <i class="fas fa-tag mr-1"></i><?php echo ucfirst($assessment['type']); ?>
                                    </span>
                                    <span class="inline-flex items-center text-sm text-gray-500">
                                        <i class="fas fa-check-circle mr-1"></i>Passing Score:
                                        <?php echo $assessment['passing_score']; ?>%
                                    </span>
                                    <span class="inline-flex items-center text-sm text-gray-500">
                                        <i class="fas fa-calendar mr-1"></i>Created:
                                        <?php echo date('M j, Y', strtotime($assessment['created_at'])); ?>
                                    </span>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <a href="edit_assessment.php?id=<?php echo $assessment['id']; ?>"
                                    class="px-3 py-1 bg-blue-100 text-blue-700 rounded-md text-sm hover:bg-blue-200">
                                    <i class="fas fa-edit mr-1"></i>Edit
                                </a>
                                <button class="px-3 py-1 bg-gray-100 text-gray-700 rounded-md text-sm hover:bg-gray-200">
                                    <i class="fas fa-trash mr-1"></i>Delete
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
