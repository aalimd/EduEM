<?php
/**
 * Instructor Course Creation and Editing Interface
 * Secure course creation and editing with proper validation and error handling
 */

require_once '../includes/auth.php';

$pageTitle = 'Create Course';

// Get user before loading header
$user = getCurrentUser();

// Check role BEFORE loading header to prevent "headers already sent" error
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

// Check activation BEFORE loading header
requireFullActivation();

require_once '../includes/header.php';

require_once '../includes/instructor_course_manager.php';
require_once '../config/db.php';
require_once '../includes/subscription_functions.php';

$db = getDB();
$allowedLevels = function_exists('getAllowedCourseLevels') ? getAllowedCourseLevels() : ['beginner', 'intermediate', 'advanced'];
$categories = [];
try {
    $stmt = $db->query("SELECT id, name FROM categories WHERE is_active = 1 ORDER BY display_order ASC, name ASC");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    error_log("Error loading categories: " . $e->getMessage());
}

// Generate CSRF token
$csrfToken = generateCSRFToken();

$error = '';
$success = '';
$courses = [];

// Check if we're editing an existing course
$isEditMode = false;
$editingCourse = null;
$editCourseId = (int)($_GET['edit'] ?? 0);

if ($editCourseId > 0) {
    // Validate course ownership
    if (InstructorCourseManager::validateCourseOwnership($editCourseId, $user['id'])) {
        $isEditMode = true;
        $pageTitle = 'Edit Course';

        // Get course data for editing
        $stmt = $db->prepare("
            SELECT c.id, c.title, c.description, c.category, c.category_id, c.level, c.duration_hours,
                   c.directory_name, c.is_active, c.created_at, c.updated_at
            FROM courses c
            WHERE c.id = ? AND c.instructor_id = ?
        ");
        $stmt->execute([$editCourseId, $user['id']]);
        $editingCourse = $stmt->fetch(PDO::FETCH_ASSOC);

        // Get HTML content for HTML courses
        if ($editingCourse && $editingCourse['directory_name']) {
            $courseFilePath = __DIR__ . '/../courses/' . $editingCourse['directory_name'] . '/index.php';
            if (file_exists($courseFilePath)) {
                $fileContent = file_get_contents($courseFilePath);
                // Extract HTML content from the course template
                if (preg_match('/<div class="course-content">\s*(.*?)\s*<\/div>/s', $fileContent, $matches)) {
                    $editingCourse['html_content'] = $matches[1];
                } else {
                    // Fallback: try to get content between body tags
                    if (preg_match('/<body[^>]*>(.*?)<\/body>/s', $fileContent, $matches)) {
                        $bodyContent = $matches[1];
                        // Remove script tags and other non-content elements
                        $bodyContent = preg_replace('/<script[^>]*>.*?<\/script>/s', '', $bodyContent);
                        $bodyContent = preg_replace('/<div class="course-header">.*?<\/div>/s', '', $bodyContent);
                        $editingCourse['html_content'] = trim($bodyContent);
                    }
                }
            }
        }

        if (!$editingCourse) {
            $error = 'Course not found or access denied.';
            $isEditMode = false;
        }
    } else {
        $error = 'Course not found or access denied.';
    }
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = 'Security validation failed. Please try again.';
    } else {
        try {
            switch ($_POST['action']) {
                case 'create_basic_course':
                    if ($isEditMode) {
                        // Update existing course
                        $result = InstructorCourseManager::updateBasicCourse(
                            $editCourseId,
                            $_POST['title'] ?? '',
                            $_POST['description'] ?? '',
                            (int) ($_POST['category_id'] ?? 0),
                            $_POST['level'] ?? 'beginner',
                            (int)($_POST['duration'] ?? 1),
                            isset($_POST['is_active']) ? 1 : 0
                        );
                        $success = 'Basic course updated successfully!';
                    } else {
                        // Create new course
                        $result = InstructorCourseManager::createBasicCourse(
                            $user['id'],
                            $_POST['title'] ?? '',
                            $_POST['description'] ?? '',
                            (int) ($_POST['category_id'] ?? 0),
                            $_POST['level'] ?? 'beginner',
                            (int)($_POST['duration'] ?? 1)
                        );
                        $success = 'Basic course created successfully!';
                    }
                    break;

                case 'create_html_course':
                    if ($isEditMode) {
                        // Update existing course
                        $result = InstructorCourseManager::updateHtmlCourse(
                            $editCourseId,
                            $_POST['title'] ?? '',
                            $_POST['description'] ?? '',
                            (int) ($_POST['category_id'] ?? 0),
                            $_POST['level'] ?? 'beginner',
                            $_POST['html_content'] ?? '',
                            isset($_POST['is_active']) ? 1 : 0
                        );
                        $success = 'HTML course updated successfully!';
                    } else {
                        // Create new course
                        $result = InstructorCourseManager::createHtmlCourse(
                            $user['id'],
                            $_POST['title'] ?? '',
                            $_POST['description'] ?? '',
                            (int) ($_POST['category_id'] ?? 0),
                            $_POST['level'] ?? 'beginner',
                            $_POST['html_content'] ?? ''
                        );
                        $success = 'HTML course created successfully!';
                    }
                    break;

                default:
                    $error = 'Invalid action specified.';
            }
        } catch (Exception $e) {
            $error = $e->getMessage();
            error_log("Course creation/update error: " . $e->getMessage());
        }
    }
}

// Get instructor's existing courses
$courses = InstructorCourseManager::getInstructorCourses($user['id']);

// Page metadata
$pageTitle = $isEditMode ? 'Edit Course' : 'Create Course';
$pageDescription = 'Create and manage your educational courses';
$selectedCategoryId = (int) ($_POST['category_id'] ?? ($editingCourse['category_id'] ?? 0));
?>

<!-- Gradient Welcome Banner -->
<div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 rounded-2xl shadow-lg p-6 md:p-8 mb-8 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-64 h-64 opacity-10">
        <svg viewBox="0 0 200 200" class="w-full h-full">
            <path fill="currentColor" d="M45,-78.1C58.3,-71.3,69.1,-58.6,76.8,-44.1C84.4,-29.6,88.9,-13.2,87.5,2.3C86.1,17.9,78.9,32.6,69.3,45.3C59.7,58,47.8,68.7,34,75.5C20.2,82.3,4.6,85.2,-10.7,83.4C-26,81.6,-41,75,-53.3,65.1C-65.6,55.2,-75.2,42,-80.4,27.1C-85.6,12.2,-86.4,-4.4,-82.6,-19.8C-78.8,-35.2,-70.4,-49.4,-58.3,-56.8C-46.2,-64.2,-30.4,-64.8,-16.1,-67.8C-1.8,-70.8,11,-76.2,25.1,-78.4C39.2,-80.6,54.7,-79.6,45,-78.1Z" transform="translate(100 100)"></path>
        </svg>
    </div>
    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-white mb-2">
                <?php echo $isEditMode ? 'Edit Course ✏️' : 'Create New Course 🎓'; ?>
            </h1>
            <p class="text-white/80 text-sm md:text-base">
                <?php echo $isEditMode ? 'Update your course information and settings' : 'Design and publish your educational content'; ?>
            </p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="courses.php" class="inline-flex items-center px-4 py-2 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all backdrop-blur-sm">
                <i class="fas fa-arrow-left mr-2"></i> Back to Courses
            </a>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="grid grid-cols-1 gap-8">

    <!-- Error and Success Messages -->
    <?php if (!empty($error)): ?>
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg flex items-center">
            <i class="fas fa-exclamation-circle mr-3 text-red-500"></i>
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg flex items-center">
            <i class="fas fa-check-circle mr-3 text-green-500"></i>
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Course Creation Options</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <button id="basic-tab" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                    <i class="fas fa-cube text-blue-500 mr-3 text-xl"></i>
                    <div>
                        <h3 class="font-medium text-gray-900">Basic Course</h3>
                        <p class="text-sm text-gray-600">Simple setup with title and description</p>
                    </div>
                </button>

                <button id="html-tab" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                    <i class="fas fa-code text-green-500 mr-3 text-xl"></i>
                    <div>
                        <h3 class="font-medium text-gray-900">HTML Course</h3>
                        <p class="text-sm text-gray-600">Full control with custom HTML content</p>
                    </div>
                </button>
            </div>
        </div>

        <!-- Basic Course Form -->
        <div id="basic-form" class="bg-white rounded-lg shadow-md p-6 mb-8">
            <div class="flex items-center mb-6">
                <div class="flex-shrink-0 w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center mr-4">
                    <i class="fas fa-cube text-blue-600 text-xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">
                        <?php echo $isEditMode ? 'Edit Basic Course' : 'Create Basic Course'; ?>
                    </h2>
                    <p class="text-gray-600">
                        <?php echo $isEditMode ? 'Update your course with title, description, and basic settings' : 'Set up a simple course with title, description, and basic settings'; ?>
                    </p>
                </div>
            </div>
            <form method="POST" class="space-y-6">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="action" value="create_basic_course">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="basic_title" class="block text-sm font-medium text-gray-700 mb-2">
                            Course Title *
                        </label>
                        <input type="text" id="basic_title" name="title" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Enter course title"
                               value="<?php echo htmlspecialchars($_POST['title'] ?? ($editingCourse['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <div>
                        <label for="basic_category" class="block text-sm font-medium text-gray-700 mb-2">
                            Category
                        </label>
                        <select id="basic_category" name="category_id"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo (int) $cat['id']; ?>" <?php echo $selectedCategoryId === (int) $cat['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="basic_description" class="block text-sm font-medium text-gray-700 mb-2">
                        Description
                    </label>
                    <textarea id="basic_description" name="description" rows="4"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Describe your course content and objectives"><?php echo htmlspecialchars($_POST['description'] ?? ($editingCourse['description'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="basic_level" class="block text-sm font-medium text-gray-700 mb-2">
                            Difficulty Level
                        </label>
                        <select id="basic_level" name="level"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <?php foreach ($allowedLevels as $level): ?>
                                <option value="<?php echo htmlspecialchars($level); ?>" <?php echo (isset($_POST['level']) ? $_POST['level'] : ($editingCourse['level'] ?? '')) === $level ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $level))); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="basic_duration" class="block text-sm font-medium text-gray-700 mb-2">
                            Duration (hours)
                        </label>
                        <input type="number" id="basic_duration" name="duration" min="1" max="100"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               value="<?php echo htmlspecialchars($_POST['duration'] ?? ($editingCourse['duration_hours'] ?? '1'), ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                </div>

                <?php if ($isEditMode): ?>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="basic_is_active" value="1"
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                               <?php echo (isset($_POST['is_active']) ? $_POST['is_active'] : ($editingCourse['is_active'] ?? 0)) ? 'checked' : ''; ?>>
                        <label for="basic_is_active" class="ml-2 block text-sm text-gray-900">
                            Active (visible to students)
                        </label>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Uncheck to hide this course from students</p>
                </div>
                <?php endif; ?>

                <div class="flex justify-end gap-3">
                    <?php if ($isEditMode): ?>
                    <a href="courses.php" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </a>
                    <?php endif; ?>
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-<?php echo $isEditMode ? 'save' : 'plus'; ?> mr-2"></i>
                        <?php echo $isEditMode ? 'Update Basic Course' : 'Create Basic Course'; ?>
                    </button>
                </div>
            </form>
        </div>

        <!-- HTML Course Form -->
        <div id="html-form" class="bg-white rounded-lg shadow-md p-6 mb-8 hidden">
            <div class="flex items-center mb-6">
                <div class="flex-shrink-0 w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center mr-4">
                    <i class="fas fa-code text-green-600 text-xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">
                        <?php echo $isEditMode ? 'Edit HTML Course' : 'Create HTML Course'; ?>
                    </h2>
                    <p class="text-gray-600">
                        <?php echo $isEditMode ? 'Update your HTML course content and settings' : 'Build rich course content using HTML with full control over presentation'; ?>
                    </p>
                </div>
            </div>
            <form method="POST" class="space-y-6">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="action" value="create_html_course">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="html_title" class="block text-sm font-medium text-gray-700 mb-2">
                            Course Title *
                        </label>
                        <input type="text" id="html_title" name="title" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Enter course title"
                               value="<?php echo htmlspecialchars($_POST['title'] ?? ($editingCourse['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <div>
                        <label for="html_category" class="block text-sm font-medium text-gray-700 mb-2">
                            Category
                        </label>
                        <select id="html_category" name="category_id"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo (int) $cat['id']; ?>" <?php echo $selectedCategoryId === (int) $cat['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="html_description" class="block text-sm font-medium text-gray-700 mb-2">
                        Description
                    </label>
                    <textarea id="html_description" name="description" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Describe your course content"><?php echo htmlspecialchars($_POST['description'] ?? ($editingCourse['description'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="html_level" class="block text-sm font-medium text-gray-700 mb-2">
                            Difficulty Level
                        </label>
                        <select id="html_level" name="level"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <?php foreach ($allowedLevels as $level): ?>
                                <option value="<?php echo htmlspecialchars($level); ?>" <?php echo (isset($_POST['level']) ? $_POST['level'] : ($editingCourse['level'] ?? '')) === $level ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $level))); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="html_content" class="block text-sm font-medium text-gray-700 mb-2">
                        Course Content (HTML) *
                    </label>
                    <textarea id="html_content" name="html_content" rows="15" required
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 font-mono text-sm"
                              placeholder="<h1>Welcome to my course</h1><p>This is the content...</p>"><?php echo htmlspecialchars($_POST['html_content'] ?? ($isEditMode ? $editingCourse['html_content'] ?? '' : ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
                    <p class="text-sm text-gray-500 mt-1">
                        Enter your course content using HTML. Only safe HTML tags are allowed.
                        <a href="#" class="text-blue-600 hover:text-blue-800" onclick="showHtmlHelp()">View allowed tags</a>
                    </p>
                </div>

                <?php if ($isEditMode): ?>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="html_is_active" value="1"
                               class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded"
                               <?php echo (isset($_POST['is_active']) ? $_POST['is_active'] : ($editingCourse['is_active'] ?? 0)) ? 'checked' : ''; ?>>
                        <label for="html_is_active" class="ml-2 block text-sm text-gray-900">
                            Active (visible to students)
                        </label>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Uncheck to hide this course from students</p>
                </div>
                <?php endif; ?>

                <div class="flex justify-end gap-3">
                    <?php if ($isEditMode): ?>
                    <a href="courses.php" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </a>
                    <?php endif; ?>
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        <i class="fas fa-<?php echo $isEditMode ? 'save' : 'code'; ?> mr-2"></i>
                        <?php echo $isEditMode ? 'Update HTML Course' : 'Create HTML Course'; ?>
                    </button>
                </div>
            </form>
        </div>

        <!-- Your Courses -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-xl font-bold text-gray-900">Your Courses</h2>
                <a href="courses.php" class="text-blue-600 hover:text-blue-800 text-sm font-medium">View All</a>
            </div>

            <?php if (empty($courses)): ?>
            <div class="px-6 py-8 text-center text-gray-500">
                <i class="fas fa-book-open text-4xl mb-4"></i>
                <p class="text-lg mb-2">No courses yet</p>
                <p class="text-sm">Create your first course to get started</p>
                <button onclick="document.getElementById('basic-tab').click()" class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-plus mr-2"></i>Create Course
                </button>
            </div>
            <?php else: ?>
            <div class="divide-y divide-gray-200">
                <?php foreach (array_slice($courses, 0, 5) as $course): ?>
                <div class="px-6 py-4 hover:bg-gray-50">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                                <i class="fas fa-book-open text-blue-600"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900">
                                    <a href="course_detail.php?id=<?php echo $course['id']; ?>" class="hover:text-blue-600">
                                        <?php echo htmlspecialchars($course['title']); ?>
                                    </a>
                                </h3>
                                <p class="text-sm text-gray-500"><?php echo htmlspecialchars($course['category']); ?> • <?php echo htmlspecialchars($course['level']); ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $course['is_active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                <?php echo $course['is_active'] ? 'Active' : 'Inactive'; ?>
                            </span>
                            <div class="text-right">
                                <p class="text-sm text-gray-500"><?php echo date('M j, Y', strtotime($course['created_at'])); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- HTML Help Modal -->
    <div id="html-help-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-96 overflow-y-auto">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Allowed HTML Tags</h3>
                        <button onclick="hideHtmlHelp()" class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-2 text-sm">
                        <?php
                        $allowedTags = ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
                                      'ul', 'ol', 'li', 'blockquote', 'code', 'pre', 'table', 'thead', 'tbody',
                                      'tr', 'th', 'td', 'a', 'img', 'div', 'span', 'hr'];
                        foreach ($allowedTags as $tag) {
                            echo '<code class="bg-gray-100 px-2 py-1 rounded">' . htmlspecialchars('<' . $tag . '>', ENT_QUOTES, 'UTF-8') . '</code>';
                        }
                        ?>
                    </div>
                    <p class="text-sm text-gray-600 mt-4">
                        <strong>Note:</strong> JavaScript, forms, iframes, and other potentially dangerous elements are automatically removed for security.
                    </p>
                </div>
            </div>
        </div>
    </div>

</div> <!-- End of main grid -->

<script>
    // Tab switching
    document.getElementById('basic-tab').addEventListener('click', function() {
        showTab('basic');
    });

    document.getElementById('html-tab').addEventListener('click', function() {
        showTab('html');
    });

    function showTab(type) {
        // Update tab styles
        document.getElementById('basic-tab').className = type === 'basic' ? 'flex items-center p-4 bg-blue-100 rounded-lg hover:bg-blue-100 transition-colors ring-2 ring-blue-500' : 'flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors';
        document.getElementById('html-tab').className = type === 'html' ? 'flex items-center p-4 bg-green-100 rounded-lg hover:bg-green-100 transition-colors ring-2 ring-green-500' : 'flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors';

        // Show/hide forms
        document.getElementById('basic-form').classList.toggle('hidden', type !== 'basic');
        document.getElementById('html-form').classList.toggle('hidden', type !== 'html');
    }

    // HTML Help functions
    function showHtmlHelp() {
        document.getElementById('html-help-modal').classList.remove('hidden');
    }

    function hideHtmlHelp() {
        document.getElementById('html-help-modal').classList.add('hidden');
    }

    // Auto-resize textarea
    document.getElementById('html_content')?.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = this.scrollHeight + 'px';
    });
</script>

<?php require_once '../includes/footer.php'; ?>
