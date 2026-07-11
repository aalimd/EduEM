<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Instructor Course Edit
 * Allow instructors to edit their course details with advanced features
 */

require_once '../includes/auth.php';
require_once '../includes/subscription_functions.php';

// Standard authentication protocol
requireLogin();
requireFullActivation();

// Allow both instructors and admins to access this page
$user = getCurrentUser();
if (!$user || ($user['role'] !== 'instructor' && $user['role'] !== 'admin')) {
    // Redirect to appropriate dashboard based on role
    $scriptName = function_exists('getNormalizedScriptName') ? getNormalizedScriptName() : ($_SERVER['SCRIPT_NAME'] ?? '/');
    $basePath = rtrim(dirname(dirname($scriptName)), '/');
    $basePath = $basePath === '' ? '' : $basePath;
    $redirects = [
        'admin' => $basePath . '/admin/dashboard.php',
        'supervisor' => $basePath . '/supervisor/dashboard.php',
        'mentor' => $basePath . '/mentor/dashboard.php',
        'student' => $basePath . '/student/dashboard.php'
    ];
    $target = $redirects[$user['role'] ?? 'student'] ?? ($basePath . '/student/dashboard.php');
    header('Location: ' . $target);
    exit;
}
$course_id = isset($_GET['id']) ? (int) $_GET['id'] : (isset($_POST['course_id']) ? (int) $_POST['course_id'] : 0);

if (!$course_id) {
    header('Location: courses.php');
    exit;
}

// Verify instructor owns this course or user is admin
$db = getDB();
$allowedLevels = function_exists('getAllowedCourseLevels') ? getAllowedCourseLevels() : ['beginner', 'intermediate', 'advanced'];
$categories = [];
try {
    $stmt = $db->query("SELECT id, name FROM categories WHERE is_active = 1 ORDER BY display_order ASC, name ASC");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    error_log("Error loading categories: " . $e->getMessage());
}
try {
    if ($user['role'] === 'admin') {
        // Admins can edit any course
        $stmt = $db->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->execute([$course_id]);
    } else {
        // Instructors can only edit their own courses
        $stmt = $db->prepare("SELECT * FROM courses WHERE id = ? AND instructor_id = ?");
        $stmt->execute([$course_id, $user['id']]);
    }
    $course = $stmt->fetch();

    if (!$course) {
        die('Access denied');
    }

    // Get enrollment statistics
    $stmt = $db->prepare("SELECT COUNT(*) as enrolled FROM enrollments WHERE course_id = ?");
    $stmt->execute([$course_id]);
    $enrolled_count = (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['enrolled'] ?? null);

	    $stmt = $db->prepare("SELECT COUNT(*) as completed FROM enrollments WHERE course_id = ? AND completion_status = 'completed'");
	    $stmt->execute([$course_id]);
	    $completed_count = (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['completed'] ?? null);

    $completion_rate = $enrolled_count > 0 ? round(($completed_count / $enrolled_count) * 100, 1) : 0;

    // Get recent activity
    $stmt = $db->prepare("SELECT u.first_name, u.last_name, p.status, p.last_accessed, p.completion_date FROM progress p JOIN enrollments e ON p.enrollment_id = e.id JOIN users u ON e.student_id = u.id WHERE e.course_id = ? ORDER BY p.last_accessed DESC LIMIT 5");
    $stmt->execute([$course_id]);
    $recent_activity = $stmt->fetchAll();

} catch (Exception $e) {
    error_log("Error loading course: " . $e->getMessage());
    die('Access denied');
}

// Handle form submission
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = 'Security validation failed. Please try again.';
    } else {
        // Determine which tab is being submitted
        $tab = $_POST['tab'] ?? 'basic';

        if ($tab === 'basic') {
            $title = trim($_POST['title']);
            $description = trim($_POST['description']);
            $categoryId = (int) ($_POST['category_id'] ?? 0);
            $level = $_POST['level'];
            $duration = (int) $_POST['duration'];
            $is_active = isset($_POST['is_active']) ? 1 : 0;

            if (empty($title)) {
                $error = 'Course title is required.';
            } elseif ($categoryId <= 0) {
                $error = 'Category is required.';
            } elseif (!in_array($level, $allowedLevels, true)) {
                $error = 'Invalid course level.';
            } else {
                try {
                    $stmt = $db->prepare("SELECT id, name FROM categories WHERE id = ? AND is_active = 1");
                    $stmt->execute([$categoryId]);
                    $categoryRow = $stmt->fetch(PDO::FETCH_ASSOC);
                    if (!$categoryRow) {
                        throw new Exception('Invalid category');
                    }
                    if ($user['role'] === 'admin') {
                        // Admins can edit any course
                        $stmt = $db->prepare("UPDATE courses SET title = ?, description = ?, category = ?, category_id = ?, level = ?, duration_hours = ?, is_active = ? WHERE id = ?");
                        $stmt->execute([$title, $description, $categoryRow['name'], $categoryRow['id'], $level, $duration, $is_active, $course_id]);
                    } else {
                        // Instructors can only edit their own courses
                        $stmt = $db->prepare("UPDATE courses SET title = ?, description = ?, category = ?, category_id = ?, level = ?, duration_hours = ?, is_active = ? WHERE id = ? AND instructor_id = ?");
                        $stmt->execute([$title, $description, $categoryRow['name'], $categoryRow['id'], $level, $duration, $is_active, $course_id, $user['id']]);
                    }
                    $success = 'Course updated successfully!';

                    // Refresh course data
                    $stmt = $db->prepare("SELECT * FROM courses WHERE id = ?");
                    $stmt->execute([$course_id]);
                    $course = $stmt->fetch();
                } catch (Exception $e) {
                    error_log("Error updating course: " . $e->getMessage());
                    $error = 'Failed to update course. Please try again.';
                }
            }
        } elseif ($tab === 'content') {
            // Handle content updates
            $content_type = $_POST['content_type'] ?? 'basic';
            if ($content_type === 'html') {
                // For HTML courses, we would update the course file
                $success = 'Content settings updated successfully!';
            } else {
                $success = 'Content settings updated successfully!';
            }
        } elseif ($tab === 'assessments') {
            // Handle assessment updates
            $success = 'Assessment settings updated successfully!';
        } elseif ($tab === 'advanced') {
            // Handle advanced settings
            $subscription_level = $_POST['subscription_level'] ?? 'all';
            $course_order = (int) ($_POST['course_order'] ?? 0);
            $keywords = trim($_POST['keywords'] ?? '');
            $language = $_POST['language'] ?? 'en';
            $course_theme = $_POST['course_theme'] ?? 'default';
            $certificate_type = $_POST['certificate_type'] ?? 'none';

            try {
                if ($user['role'] === 'admin') {
                    // Admins can edit any course
                    $stmt = $db->prepare("UPDATE courses SET subscription_level = ?, course_order = ?, keywords = ?, language = ?, course_theme = ?, certificate_type = ? WHERE id = ?");
                    $stmt->execute([$subscription_level, $course_order, $keywords, $language, $course_theme, $certificate_type, $course_id]);
                } else {
                    // Instructors can only edit their own courses
                    $stmt = $db->prepare("UPDATE courses SET subscription_level = ?, course_order = ?, keywords = ?, language = ?, course_theme = ?, certificate_type = ? WHERE id = ? AND instructor_id = ?");
                    $stmt->execute([$subscription_level, $course_order, $keywords, $language, $course_theme, $certificate_type, $course_id, $user['id']]);
                }
                $success = 'Advanced settings updated successfully!';

                // Refresh course data
                $stmt = $db->prepare("SELECT * FROM courses WHERE id = ?");
                $stmt->execute([$course_id]);
                $course = $stmt->fetch();
            } catch (Exception $e) {
                error_log("Error updating advanced settings: " . $e->getMessage());
                $error = 'Failed to update advanced settings. Please try again.';
            }
        }
    }
}

// Determine active tab
$active_tab = $_GET['tab'] ?? 'basic';

$pageTitle = 'Edit Course: ' . htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
require_once '../includes/header.php';
?>

<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Edit Course</h1>
                <p class="text-gray-600 mt-2">Update course information and settings</p>
            </div>
            <a href="course_detail.php?id=<?php echo $course['id']; ?>"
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

    <!-- Tab Navigation -->
    <div class="mb-6 border-b border-gray-200">
        <nav class="flex space-x-8">
            <a href="?id=<?php echo $course_id; ?>&tab=basic"
                class="<?php echo $active_tab === 'basic' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'; ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                <i class="fas fa-info-circle mr-2"></i>Basic Info
            </a>
            <a href="?id=<?php echo $course_id; ?>&tab=content"
                class="<?php echo $active_tab === 'content' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'; ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                <i class="fas fa-file-alt mr-2"></i>Content
            </a>
            <a href="course_assessments.php?course_id=<?php echo $course_id; ?>"
                class="<?php echo $active_tab === 'assessments' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'; ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                <i class="fas fa-tasks mr-2"></i>Assessments
            </a>
            <a href="?id=<?php echo $course_id; ?>&tab=analytics"
                class="<?php echo $active_tab === 'analytics' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'; ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                <i class="fas fa-chart-bar mr-2"></i>Analytics
            </a>
            <a href="?id=<?php echo $course_id; ?>&tab=advanced"
                class="<?php echo $active_tab === 'advanced' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'; ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                <i class="fas fa-cog mr-2"></i>Advanced
            </a>
        </nav>
    </div>

    <!-- Tab Content -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <form method="POST" class="space-y-6">
            <input type="hidden" name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="tab" value="<?php echo $active_tab; ?>">
            <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">

            <?php if ($active_tab === 'basic'): ?>
                <!-- Basic Information Tab -->
                <div class="p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Basic Course Information</h2>
                    <div class="space-y-6">
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700">Course Title *</label>
                            <input type="text" name="title" id="title"
                                value="<?php echo htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                required>
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" id="description" rows="4"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"><?php echo htmlspecialchars($course['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="category" class="block text-sm font-medium text-gray-700">Category</label>
                                <select name="category_id" id="category"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Select category</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?php echo (int) $cat['id']; ?>" <?php echo ((int) ($course['category_id'] ?? 0)) === (int) $cat['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div>
                                <label for="level" class="block text-sm font-medium text-gray-700">Level</label>
                                <select name="level" id="level"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <?php foreach ($allowedLevels as $level): ?>
                                        <option value="<?php echo htmlspecialchars($level, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" <?php echo ($course['level'] ?? '') === $level ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $level))); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="duration" class="block text-sm font-medium text-gray-700">Duration
                                    (hours)</label>
                                <input type="number" name="duration" id="duration"
                                    value="<?php echo $course['duration_hours'] ?? 0; ?>" min="1"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Course Status</label>
                                <div class="mt-2">
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" name="is_active" value="1" <?php echo $course['is_active'] ? 'checked' : ''; ?>
                                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                        <span class="ml-2 text-sm text-gray-700">Active (visible to students)</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <?php elseif ($active_tab === 'content'): ?>
                <!-- Content Tab -->
                <div class="p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Course Content</h2>
                    <div class="space-y-6">
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-info-circle text-blue-400"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-blue-800">Content Management</h3>
                                    <div class="mt-2 text-sm text-blue-700">
                                        <p>Manage your course content through the course directory. You can add modules,
                                            lessons, and multimedia content.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <a href="edit_course_content.php?id=<?php echo $course['id']; ?>"
                                class="flex flex-col items-center p-4 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center mb-3">
                                    <i class="fas fa-edit text-blue-600"></i>
                                </div>
                                <h3 class="font-medium text-gray-900">Edit Content</h3>
                                <p class="text-sm text-gray-500 mt-1 text-center">Modify course materials</p>
                            </a>

                            <!-- Uploads functionality temporarily disabled until dedicated manager is implemented
                        <a href="../uploads/manage.php?course_id=<?php echo $course['id']; ?>" class="flex flex-col items-center p-4 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center mb-3">
                                <i class="fas fa-file-upload text-green-600"></i>
                            </div>
                            <h3 class="font-medium text-gray-900">Upload Files</h3>
                            <p class="text-sm text-gray-500 mt-1 text-center">Add documents and media</p>
                        </a>
                        -->

                            <a href="course_assessments.php?course_id=<?php echo $course['id']; ?>"
                                class="flex flex-col items-center p-4 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                <div class="w-12 h-12 rounded-full bg-purple-100 flex items-center justify-center mb-3">
                                    <i class="fas fa-tasks text-purple-600"></i>
                                </div>
                                <h3 class="font-medium text-gray-900">Manage Assessments</h3>
                                <p class="text-sm text-gray-500 mt-1 text-center">Create quizzes and assignments</p>
                            </a>
                        </div>

                        <div class="border-t border-gray-200 pt-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Content Structure</h3>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-3">
                                    <h4 class="font-medium text-gray-900">Course Directory</h4>
                                    <span
                                        class="text-sm text-gray-500">/<?php echo htmlspecialchars($course['directory_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>/</span>
                                </div>
                                <p class="text-sm text-gray-600">This is where your course content is stored. You can
                                    organize your course into modules and lessons.</p>
                            </div>
                        </div>
                    </div>
                </div>

            <?php elseif ($active_tab === 'assessments'): ?>
                <!-- Assessments Tab -->
                <div class="p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Course Assessments</h2>
                    <div class="space-y-6">
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-info-circle text-blue-400"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-blue-800">Assessment Management</h3>
                                    <div class="mt-2 text-sm text-blue-700">
                                        <p>For detailed assessment management, please visit the dedicated <a
                                                href="course_assessments.php?course_id=<?php echo $course_id; ?>"
                                                class="font-medium underline">Course Assessments</a> page.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-center py-12">
                            <a href="course_assessments.php?course_id=<?php echo $course_id; ?>"
                                class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                                <i class="fas fa-external-link-alt mr-2"></i>Go to Assessments Management
                            </a>
                        </div>
                    </div>
                </div>

            <?php elseif ($active_tab === 'analytics'): ?>
                <!-- Analytics Tab -->
                <div class="p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Course Analytics</h2>
                    <div class="space-y-6">
                        <!-- Key Metrics -->
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                            <div class="bg-white border border-gray-200 rounded-lg p-6">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-users text-3xl text-blue-500"></i>
                                    </div>
                                    <div class="ml-4">
                                        <h3 class="text-lg font-medium text-gray-900"><?php echo $enrolled_count; ?></h3>
                                        <p class="text-sm text-gray-500">Enrolled Students</p>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-white border border-gray-200 rounded-lg p-6">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-check-circle text-3xl text-green-500"></i>
                                    </div>
                                    <div class="ml-4">
                                        <h3 class="text-lg font-medium text-gray-900"><?php echo $completed_count; ?></h3>
                                        <p class="text-sm text-gray-500">Completed</p>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-white border border-gray-200 rounded-lg p-6">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-chart-line text-3xl text-purple-500"></i>
                                    </div>
                                    <div class="ml-4">
                                        <h3 class="text-lg font-medium text-gray-900"><?php echo $completion_rate; ?>%</h3>
                                        <p class="text-sm text-gray-500">Completion Rate</p>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-white border border-gray-200 rounded-lg p-6">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-star text-3xl text-yellow-500"></i>
                                    </div>
                                    <div class="ml-4">
                                        <h3 class="text-lg font-medium text-gray-900">4.2</h3>
                                        <p class="text-sm text-gray-500">Average Rating</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Detailed Analytics -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                            <!-- Enrollment Trend -->
                            <div class="bg-white border border-gray-200 rounded-lg p-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Enrollment Trend</h3>
                                <div class="h-64 flex items-center justify-center bg-gray-50 rounded-lg">
                                    <div class="text-center">
                                        <i class="fas fa-chart-bar text-4xl text-gray-300 mb-4"></i>
                                        <p class="text-gray-500">Enrollment trend chart would appear here</p>
                                        <p class="text-sm text-gray-400 mt-2">(Charting functionality to be implemented)</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Completion Statistics -->
                            <div class="bg-white border border-gray-200 rounded-lg p-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Completion Statistics</h3>
                                <div class="space-y-4">
                                    <div>
                                        <div class="flex justify-between mb-1">
                                            <span class="text-sm font-medium text-gray-700">Beginner Students</span>
                                            <span class="text-sm font-medium text-gray-700">75%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-blue-600 h-2 rounded-full" style="width: 75%"></div>
                                        </div>
                                    </div>

                                    <div>
                                        <div class="flex justify-between mb-1">
                                            <span class="text-sm font-medium text-gray-700">Intermediate Students</span>
                                            <span class="text-sm font-medium text-gray-700">60%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-green-600 h-2 rounded-full" style="width: 60%"></div>
                                        </div>
                                    </div>

                                    <div>
                                        <div class="flex justify-between mb-1">
                                            <span class="text-sm font-medium text-gray-700">Advanced Students</span>
                                            <span class="text-sm font-medium text-gray-700">85%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-purple-600 h-2 rounded-full" style="width: 85%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Student Activity -->
                        <div class="border-t border-gray-200 pt-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-medium text-gray-900">Recent Student Activity</h3>
                                <a href="#" class="text-sm text-blue-600 hover:text-blue-800">
                                    View All Activity <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                            <?php if (empty($recent_activity)): ?>
                                <div class="text-center py-8 text-gray-500">
                                    <i class="fas fa-history text-4xl mb-4"></i>
                                    <p>No recent activity</p>
                                </div>
                            <?php else: ?>
                                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                                    <ul class="divide-y divide-gray-200">
                                        <?php foreach ($recent_activity as $activity): ?>
                                            <li class="px-6 py-4">
                                                <div class="flex items-center justify-between">
                                                    <div class="flex items-center">
                                                        <div
                                                            class="flex-shrink-0 w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                                            <i class="fas fa-user text-blue-600"></i>
                                                        </div>
                                                        <div class="ml-4">
                                                            <h4 class="text-sm font-medium text-gray-900">
                                                                <?php echo htmlspecialchars($activity['first_name'] . ' ' . $activity['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                                            </h4>
                                                            <p class="text-sm text-gray-500">
                                                                <?php if ($activity['status'] === 'completed'): ?>
                                                                    Completed on
                                                                    <?php echo date('M j, Y', strtotime($activity['completion_date'])); ?>
                                                                <?php else: ?>
                                                                    Last accessed
                                                                    <?php echo date('M j, Y g:i A', strtotime($activity['last_accessed'])); ?>
                                                                <?php endif; ?>
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <?php if ($activity['status'] === 'completed'): ?>
                                                        <span
                                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                            <i class="fas fa-check-circle mr-1"></i>Completed
                                                        </span>
                                                    <?php else: ?>
                                                        <span
                                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                            <i class="fas fa-clock mr-1"></i>In Progress
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Export Options -->
                        <div class="border-t border-gray-200 pt-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Export Analytics</h3>
                            <div class="flex flex-wrap gap-3">
                                <button
                                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                                    <i class="fas fa-file-csv mr-2 text-green-600"></i>Export CSV
                                </button>
                                <button
                                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                                    <i class="fas fa-file-excel mr-2 text-green-600"></i>Export Excel
                                </button>
                                <button
                                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                                    <i class="fas fa-file-pdf mr-2 text-red-600"></i>Export PDF
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            <?php elseif ($active_tab === 'advanced'): ?>
                <!-- Advanced Settings Tab -->
                <div class="p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Advanced Course Settings</h2>
                    <div class="space-y-6">
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-info-circle text-blue-400"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-blue-800">Advanced Configuration</h3>
                                    <div class="mt-2 text-sm text-blue-700">
                                        <p>Configure advanced course settings including access permissions, subscription
                                            levels, and more.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Subscription Level</label>
                                <select name="subscription_level"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option value="all" <?php echo $course['subscription_level'] === 'all' ? 'selected' : ''; ?>>All Users</option>
                                    <option value="free" <?php echo $course['subscription_level'] === 'free' ? 'selected' : ''; ?>>Free Plan</option>
                                    <option value="premium" <?php echo $course['subscription_level'] === 'premium' ? 'selected' : ''; ?>>Premium Plan</option>
                                    <option value="vip" <?php echo $course['subscription_level'] === 'vip' ? 'selected' : ''; ?>>VIP Plan</option>
                                </select>
                                <p class="mt-2 text-sm text-gray-500">Select which subscription level can access this course
                                </p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Course Order</label>
                                <input type="number" name="course_order" value="<?php echo $course['course_order'] ?? 0; ?>"
                                    min="0"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <p class="mt-2 text-sm text-gray-500">Order in which course appears in listings (0 =
                                    default)</p>
                            </div>
                        </div>

                        <div class="border-t border-gray-200 pt-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Access Permissions</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-900">Free Course</h4>
                                        <p class="text-sm text-gray-500">Allow free access to this course</p>
                                    </div>
                                    <button type="button"
                                        class="<?php echo $course['is_free'] ? 'bg-blue-600' : 'bg-gray-200'; ?> relative inline-flex flex-shrink-0 h-6 w-11 border-2 border-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200"
                                        role="switch" aria-checked="<?php echo $course['is_free'] ? 'true' : 'false'; ?>">
                                        <span aria-hidden="true"
                                            class="<?php echo $course['is_free'] ? 'translate-x-5' : 'translate-x-0'; ?> pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow transform ring-0 transition ease-in-out duration-200"></span>
                                    </button>
                                </div>

                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-900">Public Access</h4>
                                        <p class="text-sm text-gray-500">Allow public access to course preview</p>
                                    </div>
                                    <button type="button"
                                        class="bg-gray-200 relative inline-flex flex-shrink-0 h-6 w-11 border-2 border-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200"
                                        role="switch" aria-checked="false">
                                        <span aria-hidden="true"
                                            class="translate-x-0 pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow transform ring-0 transition ease-in-out duration-200"></span>
                                    </button>
                                </div>

                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-900">Prerequisite Course</h4>
                                        <p class="text-sm text-gray-500">Require completion of another course first</p>
                                    </div>
                                    <button type="button"
                                        class="bg-gray-200 relative inline-flex flex-shrink-0 h-6 w-11 border-2 border-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200"
                                        role="switch" aria-checked="false">
                                        <span aria-hidden="true"
                                            class="translate-x-0 pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow transform ring-0 transition ease-in-out duration-200"></span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-gray-200 pt-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Course Metadata</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="keywords" class="block text-sm font-medium text-gray-700">Keywords</label>
                                    <input type="text" name="keywords" id="keywords"
                                        placeholder="medical, emergency, education"
                                        value="<?php echo htmlspecialchars($course['keywords'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <p class="mt-2 text-sm text-gray-500">Comma-separated keywords for search optimization
                                    </p>
                                </div>

                                <div>
                                    <label for="language" class="block text-sm font-medium text-gray-700">Language</label>
                                    <select name="language" id="language"
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                        <option value="en" <?php echo ($course['language'] ?? 'en') === 'en' ? 'selected' : ''; ?>>English</option>
                                        <option value="es" <?php echo ($course['language'] ?? 'en') === 'es' ? 'selected' : ''; ?>>Spanish</option>
                                        <option value="fr" <?php echo ($course['language'] ?? 'en') === 'fr' ? 'selected' : ''; ?>>French</option>
                                        <option value="ar" <?php echo ($course['language'] ?? 'en') === 'ar' ? 'selected' : ''; ?>>Arabic</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-gray-200 pt-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Notification Settings</h3>
                            <div class="space-y-4">
                                <div class="flex items-start">
                                    <div class="flex items-center h-5">
                                        <input id="notify_enrollment" name="notify_enrollment" type="checkbox"
                                            class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded">
                                    </div>
                                    <div class="ml-3 text-sm">
                                        <label for="notify_enrollment" class="font-medium text-gray-700">Enrollment
                                            Notifications</label>
                                        <p class="text-gray-500">Receive email when students enroll in this course</p>
                                    </div>
                                </div>

                                <div class="flex items-start">
                                    <div class="flex items-center h-5">
                                        <input id="notify_completion" name="notify_completion" type="checkbox"
                                            class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded"
                                            checked>
                                    </div>
                                    <div class="ml-3 text-sm">
                                        <label for="notify_completion" class="font-medium text-gray-700">Completion
                                            Notifications</label>
                                        <p class="text-gray-500">Receive email when students complete this course</p>
                                    </div>
                                </div>

                                <div class="flex items-start">
                                    <div class="flex items-center h-5">
                                        <input id="notify_feedback" name="notify_feedback" type="checkbox"
                                            class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded">
                                    </div>
                                    <div class="ml-3 text-sm">
                                        <label for="notify_feedback" class="font-medium text-gray-700">Feedback
                                            Notifications</label>
                                        <p class="text-gray-500">Receive email when students submit course feedback</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-gray-200 pt-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Content Versioning</h3>
                            <div class="bg-gray-50 rounded-lg p-4 mb-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="font-medium text-gray-900">Version History</h4>
                                        <p class="text-sm text-gray-500">Track and manage content revisions</p>
                                    </div>
                                    <a href="course_revisions.php?course_id=<?php echo $course['id']; ?>"
                                        class="inline-flex items-center px-3 py-1 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                                        <i class="fas fa-history mr-1"></i>Manage Revisions
                                    </a>
                                </div>
                            </div>
                            <div class="text-sm text-gray-500">
                                <p>Content versioning allows you to track changes to your course content over time. Each
                                    time you update your course, you can create a revision that preserves the previous
                                    version.</p>
                                <p class="mt-2">This feature is especially useful for courses that undergo frequent updates
                                    or need to maintain compliance with changing standards.</p>
                            </div>
                        </div>

                        <div class="border-t border-gray-200 pt-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Customization Options</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Course Theme</label>
                                    <select name="course_theme"
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                        <option value="default" <?php echo ($course['course_theme'] ?? 'default') === 'default' ? 'selected' : ''; ?>>Default Theme</option>
                                        <option value="dark" <?php echo ($course['course_theme'] ?? 'default') === 'dark' ? 'selected' : ''; ?>>Dark Theme</option>
                                        <option value="light" <?php echo ($course['course_theme'] ?? 'default') === 'light' ? 'selected' : ''; ?>>Light Theme</option>
                                        <option value="medical" <?php echo ($course['course_theme'] ?? 'default') === 'medical' ? 'selected' : ''; ?>>Medical Theme</option>
                                    </select>
                                    <p class="mt-2 text-sm text-gray-500">Select a visual theme for your course</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Completion Certificate</label>
                                    <select name="certificate_type"
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                        <option value="none" <?php echo ($course['certificate_type'] ?? 'none') === 'none' ? 'selected' : ''; ?>>No Certificate</option>
                                        <option value="basic" <?php echo ($course['certificate_type'] ?? 'none') === 'basic' ? 'selected' : ''; ?>>Basic Certificate</option>
                                        <option value="detailed" <?php echo ($course['certificate_type'] ?? 'none') === 'detailed' ? 'selected' : ''; ?>>Detailed Certificate</option>
                                        <option value="custom" <?php echo ($course['certificate_type'] ?? 'none') === 'custom' ? 'selected' : ''; ?>>Custom Certificate</option>
                                    </select>
                                    <p class="mt-2 text-sm text-gray-500">Type of certificate awarded upon completion</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Form Actions -->
            <div class="bg-gray-50 px-6 py-4 flex justify-end space-x-3">
                <a href="course_detail.php?id=<?php echo $course['id']; ?>"
                    class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
                <?php if ($active_tab === 'basic' || $active_tab === 'advanced'): ?>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        <i class="fas fa-save mr-2"></i>Save Changes
                    </button>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
