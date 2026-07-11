<?php
/**
 * Admin Course Management
 * Complete course administration interface with HTML content editing and quick course creation
 *
 * New Features:
 * - HTML Content Editing: Administrators can edit course content using raw HTML directly in the admin panel
 * - Enhanced Edit Modal: Tabbed interface with Basic Info and HTML Content tabs
 * - Quick HTML Edit Button: Orange code icon button for direct HTML editing access
 * - Integrated HTML Updates: Updates both database records and course files simultaneously
 * - Security: HTML content is sanitized to prevent XSS and other security issues
 * - Quick Course Creation: One-click buttons to create comprehensive medical courses
 * - PascalCase Naming: All new courses follow proper naming conventions (BackPainManagement, CardiacResuscitation, etc.)
 * - Medical Content: Specialized courses for emergency medicine education
 */

require_once __DIR__ . '/../bootstrap.php';
checkRole('admin');
requireFullActivation();

require_once __DIR__ . '/../includes/audit_log.php';

$pageTitle = 'Course Management';
$user = getCurrentUser();

require_once __DIR__ . '/../includes/header.php';
$db = getDB();

// Define constant to allow access to course functions
define('IN_EDU_PLATFORM', true);


// Include course functions for standardized operations
require_once __DIR__ . '/includes/course_functions.php';

// Handle form submissions
$success_message = '';
$error_message = '';
$csrfToken = generateCSRFToken();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action'])) {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error_message = 'Security validation failed. Please try again.';
    } else {
        try {
            switch ($_POST['action']) {
                case 'create_course':
                    $title = trim($_POST['title']);
                    $description = trim($_POST['description']);
                    $directoryName = trim($_POST['directory_name']);
                    $instructorId = (int) $_POST['instructor_id'];
                    $isActive = isset($_POST['is_active']) ? 1 : 0;

                    // Validate input
                    if (empty($title) || empty($directoryName)) {
                        throw new Exception('Title and directory name are required');
                    }

                    // Validate title length (consistent with other creation paths)
                    if (strlen(trim($title)) < 3) {
                        throw new Exception('Course title must be at least 3 characters');
                    }

                    // Validate directory name format
                    if (!preg_match('/^[a-zA-Z0-9_-]+$/', $directoryName)) {
                        throw new Exception('Directory name can only contain letters, numbers, hyphens, and underscores');
                    }

                    // Debug logging
                    error_log("Creating course: title='$title', directory='$directoryName', instructor=$instructorId");

                    // Start transaction to ensure atomicity
                    $db->beginTransaction();

                    try {
                        // Check if directory name already exists (inside transaction to prevent race conditions)
                        $stmt = $db->prepare("SELECT id FROM courses WHERE directory_name = ? FOR UPDATE");
                        $stmt->execute([$directoryName]);
                        if ($stmt->fetchColumn() !== false) {
                            $db->rollBack();
                            throw new Exception('Directory name already exists');
                        }

                        // Check if directory already exists on filesystem
                        $courseDir = __DIR__ . '/../courses/' . $directoryName;
                        if (file_exists($courseDir)) {
                            $db->rollBack();
                            throw new Exception('Course directory already exists on filesystem');
                        }

                        // Create course in database with consistent fields
                        $stmt = $db->prepare("
                        INSERT INTO courses (
                            title, description, directory_name, instructor_id, category, category_id, 
                            level, duration_hours, subscription_level, is_active, created_at, updated_at
                        ) VALUES (?, ?, ?, ?, ?, ?, 'beginner', 1, 'all', ?, NOW(), NOW())
                    ");
                        $categoryRow = $db->query("SELECT id, name FROM categories WHERE is_active = 1 ORDER BY display_order ASC, name ASC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
                        if (!$categoryRow || !isset($categoryRow['id'])) {
                            $db->rollBack();
                            throw new Exception('No active course categories found. Please create a category first.');
                        }
                        $category = $categoryRow['name'];
                        $categoryId = (int) $categoryRow['id'];
                        $result = $stmt->execute([$title, $description, $directoryName, $instructorId, $category, $categoryId, $isActive]);

                        if (!$result) {
                            $db->rollBack();
                            throw new Exception('Failed to insert course into database');
                        }

                        $courseId = $db->lastInsertId();
                        error_log("Course created successfully with ID: $courseId");

                        // Create course directory and files using course_functions.php
                        require_once __DIR__ . '/includes/course_functions.php';
                        $htmlContent = ''; // Empty content for basic course
                        $directoryCreated = createCourseIndexFileWithContent(
                            $title,
                            $description,
                            $courseId,
                            $directoryName,
                            $htmlContent
                        );

                        if (!$directoryCreated) {
                            // Rollback if directory creation fails
                            $db->rollBack();
                            throw new Exception('Failed to create course directory and files. Please check permissions and try again.');
                        }

                        // Commit transaction only if everything succeeded
                        $db->commit();
                        $success_message = 'Course created successfully!';

                    } catch (Exception $e) {
                        // Rollback transaction on any error
                        if ($db->inTransaction()) {
                            $db->rollBack();
                        }
                        throw $e;
                    }

                    // Log the action
                    require_once '../includes/audit_log.php';
                    AuditLog::logCourseAction('course_created', $courseId, $user['id'], [
                        'title' => $title,
                        'directory_name' => $directoryName,
                        'instructor_id' => $instructorId,
                        'directory_created' => $directoryCreated
                    ]);

                    break;

                case 'update_course':
                    $courseId = (int) $_POST['course_id'];
                    $title = trim($_POST['title']);
                    $description = trim($_POST['description']);
                    $instructorId = (int) $_POST['instructor_id'];
                    $isActive = isset($_POST['is_active']) ? 1 : 0;
                    $htmlContent = trim($_POST['html_content'] ?? '');
                    if ($courseId <= 0) {
                        throw new Exception('Invalid course ID');
                    }
                    if ($title === '') {
                        throw new Exception('Course title is required');
                    }

                    // Get old course data
                    $stmt = $db->prepare("SELECT title, description, directory_name, instructor_id FROM courses WHERE id = ?");
                    $stmt->execute([$courseId]);
                    $oldCourse = $stmt->fetch(PDO::FETCH_ASSOC);
                    if (!$oldCourse) {
                        throw new Exception('Course not found');
                    }
                    $directoryName = (string) ($oldCourse['directory_name'] ?? '');

                    // Update course basic information (don't update directory_name since it's readonly)
                    $stmt = $db->prepare("
                    UPDATE courses
                    SET title = ?, description = ?, instructor_id = ?, is_active = ?, updated_at = NOW()
                    WHERE id = ?
                ");
                    $stmt->execute([$title, $description, $instructorId, $isActive, $courseId]);

                    // Update HTML content if provided
                    if (!empty($htmlContent)) {
                        // Use unified function from course_functions.php
                        require_once __DIR__ . '/includes/course_functions.php';
                        $result = createCourseIndexFileWithContent(
                            $title,
                            $description,
                            $courseId,
                            $directoryName, // directory_name from old set
                            $htmlContent
                        );
                        if (!$result) {
                            throw new Exception('Failed to update HTML content');
                        }
                    }

                    // Log the action
                    AuditLog::logCourseAction('course_updated', $courseId, $user['id'], [
                        'changes' => 'Course information and HTML content updated'
                    ], $oldCourse, [
                        'title' => $title,
                        'description' => $description,
                        'directory_name' => $directoryName,
                        'instructor_id' => $instructorId,
                        'html_updated' => !empty($htmlContent)
                    ]);

                    $success_message = 'Course updated successfully';
                    break;

                case 'delete_course':
                    $courseId = (int) $_POST['course_id'];

                    // Get course data for logging
                    $stmt = $db->prepare("SELECT title, directory_name FROM courses WHERE id = ?");
                    $stmt->execute([$courseId]);
                    $courseData = $stmt->fetch(PDO::FETCH_ASSOC);
                    if (!$courseData) {
                        throw new Exception('Course not found');
                    }

                    // Delete course
                    $stmt = $db->prepare("DELETE FROM courses WHERE id = ?");
                    $stmt->execute([$courseId]);

                    // Log the action
                    AuditLog::logCourseAction('course_deleted', $courseId, $user['id'], [
                        'title' => $courseData['title'],
                        'directory_name' => $courseData['directory_name']
                    ]);

                    $success_message = 'Course deleted successfully';
                    break;

                case 'toggle_status':
                    $courseId = (int) $_POST['course_id'];

                    // Get current status
                    $stmt = $db->prepare("SELECT is_active, title FROM courses WHERE id = ?");
                    $stmt->execute([$courseId]);
                    $course = $stmt->fetch(PDO::FETCH_ASSOC);
                    if (!$course) {
                        throw new Exception('Course not found');
                    }

                    $newStatus = $course['is_active'] ? 0 : 1;

                    // Update status
                    $stmt = $db->prepare("UPDATE courses SET is_active = ?, updated_at = NOW() WHERE id = ?");
                    $stmt->execute([$newStatus, $courseId]);

                    // Log the action
                    AuditLog::logCourseAction('course_status_changed', $courseId, $user['id'], [
                        'old_status' => $course['is_active'] ? 'active' : 'inactive',
                        'new_status' => $newStatus ? 'active' : 'inactive'
                    ]);

                    $success_message = 'Course ' . ($newStatus ? 'activated' : 'deactivated') . ' successfully';
                    break;

                case 'update_level':
                    $courseId = (int) $_POST['course_id'];
                    $newLevel = trim($_POST['level'] ?? '');
                    $allowedLevels = function_exists('getAllowedCourseLevels') ? getAllowedCourseLevels() : ['beginner', 'intermediate', 'advanced'];
                    if (!in_array($newLevel, $allowedLevels, true)) {
                        throw new Exception('Invalid course level');
                    }
                    $stmt = $db->prepare("SELECT title, level FROM courses WHERE id = ?");
                    $stmt->execute([$courseId]);
                    $courseData = $stmt->fetch(PDO::FETCH_ASSOC);
                    if (!$courseData) {
                        throw new Exception('Course not found');
                    }
                    $stmt = $db->prepare("UPDATE courses SET level = ?, updated_at = NOW() WHERE id = ?");
                    $stmt->execute([$newLevel, $courseId]);
                    AuditLog::logCourseAction('course_level_changed', $courseId, $user['id'], [
                        'old_level' => $courseData['level'],
                        'new_level' => $newLevel
                    ]);
                    $success_message = 'Course level updated to ' . ucwords($newLevel) . ' successfully';
                    break;

                case 'bulk_activate':
                    $courseIds = array_values(array_filter(array_map('intval', (array) ($_POST['course_ids'] ?? [])), static function ($id) {
                        return $id > 0;
                    }));
                    if (empty($courseIds)) {
                        throw new Exception('No courses selected');
                    }

                    $placeholders = str_repeat('?,', count($courseIds) - 1) . '?';
                    $stmt = $db->prepare("UPDATE courses SET is_active = 1, updated_at = NOW() WHERE id IN ($placeholders)");
                    $stmt->execute($courseIds);

                    // Log bulk action
                    AuditLog::logSystemAction('bulk_course_activation', $user['id'], [
                        'count' => count($courseIds),
                        'course_ids' => $courseIds
                    ]);

                    $success_message = count($courseIds) . ' courses activated successfully';
                    break;

                case 'bulk_deactivate':
                    $courseIds = array_values(array_filter(array_map('intval', (array) ($_POST['course_ids'] ?? [])), static function ($id) {
                        return $id > 0;
                    }));
                    if (empty($courseIds)) {
                        throw new Exception('No courses selected');
                    }

                    $placeholders = str_repeat('?,', count($courseIds) - 1) . '?';
                    $stmt = $db->prepare("UPDATE courses SET is_active = 0, updated_at = NOW() WHERE id IN ($placeholders)");
                    $stmt->execute($courseIds);

                    // Log bulk action
                    AuditLog::logSystemAction('bulk_course_deactivation', $user['id'], [
                        'count' => count($courseIds),
                        'course_ids' => $courseIds
                    ]);

                    $success_message = count($courseIds) . ' courses deactivated successfully';
                    break;

                case 'bulk_delete':
                    $courseIds = array_values(array_filter(array_map('intval', (array) ($_POST['course_ids'] ?? [])), static function ($id) {
                        return $id > 0;
                    }));
                    if (empty($courseIds)) {
                        throw new Exception('No courses selected');
                    }

                    // Get course data before deletion for logging
                    $placeholders = str_repeat('?,', count($courseIds) - 1) . '?';
                    $stmt = $db->prepare("SELECT id, title, directory_name FROM courses WHERE id IN ($placeholders)");
                    $stmt->execute($courseIds);
                    $coursesToDelete = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    // Delete courses
                    $stmt = $db->prepare("DELETE FROM courses WHERE id IN ($placeholders)");
                    $stmt->execute($courseIds);

                    // Log bulk action
                    AuditLog::logSystemAction('bulk_course_deletion', $user['id'], [
                        'count' => count($courseIds),
                        'courses' => $coursesToDelete
                    ]);

                    $success_message = count($courseIds) . ' courses deleted successfully';
                    break;
            }
        } catch (Exception $e) {
            $error_message = ($e instanceof PDOException)
                ? 'Database operation failed. Please try again.'
                : $e->getMessage();
            error_log("Course management error: " . $e->getMessage());
        }
    }
}

// Get filter parameters
$search = $_GET['search'] ?? '';
$instructorFilter = $_GET['instructor'] ?? '';
$statusFilter = $_GET['status'] ?? '';
$sortBy = $_GET['sort_by'] ?? 'created_at';
$sortOrder = $_GET['sort_order'] ?? 'DESC';
$page = (int) ($_GET['page'] ?? 1);
$limit = 50; // Increased from 20 to show more courses per page

// Validate sort parameters
$allowedSortFields = ['id', 'title', 'created_at', 'is_active'];
$allowedSortOrders = ['ASC', 'DESC'];

if (!in_array($sortBy, $allowedSortFields)) {
    $sortBy = 'created_at';
}
if (!in_array(strtoupper($sortOrder), $allowedSortOrders)) {
    $sortOrder = 'DESC';
}
$sortOrder = strtoupper($sortOrder);

// Validate page number (will be adjusted after we know total count)
if ($page < 1) {
    $page = 1;
}
$offset = ($page - 1) * $limit;

// Build query
$query = "
    SELECT SQL_CALC_FOUND_ROWS c.*,
           u.first_name, u.last_name, u.username,
           COUNT(DISTINCT e.id) as enrollment_count,
           COUNT(DISTINCT CASE WHEN e.completion_status = 'completed' THEN e.id END) as completion_count
    FROM courses c
    LEFT JOIN users u ON c.instructor_id = u.id
    LEFT JOIN enrollments e ON c.id = e.course_id
    WHERE 1=1
";
$params = [];

if (!empty($search)) {
    $query .= " AND (c.title LIKE ? OR c.description LIKE ? OR c.directory_name LIKE ?)";
    $searchParam = "%$search%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $params[] = $searchParam;
}

if (!empty($instructorFilter)) {
    $instructorFilter = (int) $instructorFilter; // Validate as integer
    if ($instructorFilter > 0) {
        $query .= " AND c.instructor_id = ?";
        $params[] = $instructorFilter;
    }
}

if ($statusFilter !== '') {
    $query .= " AND c.is_active = ?";
    $params[] = (int) $statusFilter;
}

// Build ORDER BY clause based on sort parameters
$orderByClause = " ORDER BY ";
switch ($sortBy) {
    case 'id':
        $orderByClause .= "c.id";
        break;
    case 'title':
        $orderByClause .= "c.title";
        break;
    case 'created_at':
        $orderByClause .= "c.created_at";
        break;
    case 'is_active':
        $orderByClause .= "c.is_active";
        break;
    default:
        $orderByClause .= "c.created_at";
}
$orderByClause .= " " . $sortOrder;

$query .= " GROUP BY c.id" . $orderByClause . " LIMIT ? OFFSET ?";
$params[] = $limit;
$params[] = $offset;

// Get courses
$stmt = $db->prepare($query);
$stmt->execute($params);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get total count
$stmt = $db->query("SELECT FOUND_ROWS() as total");
$totalCourses = (int) (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['total'] ?? 0);
$totalPages = $totalCourses > 0 ? ceil($totalCourses / $limit) : 1;

// Get instructors for dropdown
$stmt = $db->query("SELECT id, first_name, last_name, username, role FROM users WHERE role IN ('instructor', 'admin') ORDER BY role, first_name, last_name");
$instructors = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get course statistics
$stmt = $db->query("
    SELECT
        COUNT(*) as total,
        SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active,
        AVG(enrollment_count) as avg_enrollments,
        SUM(enrollment_count) as total_enrollments
    FROM (
        SELECT c.id, c.is_active, COUNT(e.id) as enrollment_count
        FROM courses c
        LEFT JOIN enrollments e ON c.id = e.course_id
        GROUP BY c.id
    ) stats
");
$stats = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800"><?php echo $pageTitle; ?></h1>
        <p class="text-gray-600 mt-2">Manage courses, instructors, and content</p>
    </div>

    <?php if ($success_message): ?>
        <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-6 flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            <?php echo htmlspecialchars($success_message); ?>
        </div>
    <?php endif; ?>

    <?php if ($error_message): ?>
        <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-6 flex items-center">
            <i class="fas fa-exclamation-circle mr-2"></i>
            <?php echo htmlspecialchars($error_message); ?>
        </div>
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                    <i class="fas fa-book text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Courses</p>
                    <p class="text-2xl font-bold"><?php echo number_format($stats['total']); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Active Courses</p>
                    <p class="text-2xl font-bold"><?php echo number_format($stats['active']); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                    <i class="fas fa-users text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Enrollments</p>
                    <p class="text-2xl font-bold"><?php echo number_format($stats['total_enrollments'] ?? 0); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-orange-100 text-orange-600 mr-4">
                    <i class="fas fa-chart-line text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Avg Enrollments</p>
                    <p class="text-2xl font-bold"><?php echo number_format($stats['avg_enrollments'] ?? 0, 1); ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Quick Actions</h2>
                <p class="text-gray-600 text-sm mt-1">Create new courses using different methods</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <button id="createCourseBtn"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                    <i class="fas fa-plus-circle mr-2"></i>
                    Create Basic Course
                </button>
                <button
                    onclick="createQuickCourse('BackPainManagement', 'Comprehensive Back Pain Management', 'Complete guide to back pain assessment and treatment in emergency medicine')"
                    class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-orange-600 hover:bg-orange-700 transition duration-200">
                    <i class="fas fa-plus mr-2"></i> Back Pain
                </button>
                <button
                    onclick="createQuickCourse('CardiacResuscitation', 'Cardiac Resuscitation Essentials', '2025 ACLS guidelines for emergency cardiac arrest management')"
                    class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-red-600 hover:bg-red-700 transition duration-200">
                    <i class="fas fa-plus mr-2"></i> Cardiac
                </button>
                <button
                    onclick="createQuickCourse('StrokeManagement', 'Stroke Management Essentials', 'Acute stroke recognition, assessment, and treatment guidelines')"
                    class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-purple-600 hover:bg-purple-700 transition duration-200">
                    <i class="fas fa-plus mr-2"></i> Stroke
                </button>
                <button
                    onclick="createQuickCourse('TraumaAssessment', 'Trauma Assessment Essentials', 'Primary and secondary survey in trauma care')"
                    class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-gray-600 hover:bg-gray-700 transition duration-200">
                    <i class="fas fa-plus mr-2"></i> Trauma
                </button>
                <a href="create_html_course.php"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-200">
                    <i class="fas fa-code mr-2"></i>
                    Create HTML Course
                </a>
                <a href="../instructor/create_course.php"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition duration-200">
                    <i class="fas fa-file-code mr-2"></i>
                    Instructor HTML Course
                </a>
            </div>
        </div>
    </div>

    <!-- Filters and Actions -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <h2 class="text-lg font-medium text-gray-900">Courses</h2>

                <div class="flex items-center gap-4">
                    <!-- Search -->
                    <form method="GET" class="flex items-center">
                        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                            placeholder="Search courses..."
                            class="px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <input type="hidden" name="instructor"
                            value="<?php echo htmlspecialchars($instructorFilter); ?>">
                        <input type="hidden" name="status" value="<?php echo htmlspecialchars($statusFilter); ?>">
                        <input type="hidden" name="sort_by" value="<?php echo htmlspecialchars($sortBy); ?>">
                        <input type="hidden" name="sort_order" value="<?php echo htmlspecialchars($sortOrder); ?>">
                        <button type="submit"
                            class="ml-2 px-4 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700">
                            <i class="fas fa-search mr-1"></i>Search
                        </button>
                    </form>

                    <!-- Bulk Actions -->
                    <div class="flex items-center gap-2">
                        <select id="bulkAction"
                            class="px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Bulk Actions</option>
                            <option value="activate">Activate Selected</option>
                            <option value="deactivate">Deactivate Selected</option>
                            <option value="delete">Delete Selected</option>
                        </select>
                        <button onclick="executeBulkAction()"
                            class="px-4 py-2 bg-orange-600 text-white rounded-md text-sm font-medium hover:bg-orange-700 disabled:opacity-50"
                            id="bulkActionBtn" disabled>
                            <i class="fas fa-cogs mr-1"></i>Apply
                        </button>
                    </div>

                    <!-- Create Course Button -->
                    <button onclick="showCreateCourseModal()"
                        class="px-4 py-2 bg-green-600 text-white rounded-md text-sm font-medium hover:bg-green-700">
                        <i class="fas fa-plus mr-1"></i>Add Course
                    </button>

                    <a href="categories.php"
                        class="px-4 py-2 bg-slate-600 text-white rounded-md text-sm font-medium hover:bg-slate-700">
                        <i class="fas fa-tags mr-1"></i>Manage Categories
                    </a>

                    <!-- Export Button -->
                    <button onclick="exportCourses()"
                        class="px-4 py-2 bg-purple-600 text-white rounded-md text-sm font-medium hover:bg-purple-700">
                        <i class="fas fa-download mr-1"></i>Export
                    </button>

                    <!-- Assign Instructors Button -->
                    <a href="assign_instructors.php"
                        class="px-4 py-2 bg-teal-600 text-white rounded-md text-sm font-medium hover:bg-teal-700"
                        title="Bulk assign instructors to courses">
                        <i class="fas fa-user-edit mr-1"></i>Assign Instructors
                    </a>

                    <!-- Sync Courses Button -->
                    <a href="sync_courses.php"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-700"
                        title="Sync course directories with database">
                        <i class="fas fa-sync mr-1"></i>Sync Courses
                    </a>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <form method="GET" class="flex flex-wrap items-center gap-4">
                <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">

                <div class="flex items-center gap-2">
                    <label class="text-sm font-medium text-gray-700">Instructor:</label>
                    <select name="instructor" onchange="this.form.submit()"
                        class="px-3 py-1 border border-gray-300 rounded-md text-sm">
                        <option value="">All Instructors</option>
                        <?php foreach ($instructors as $instructor): ?>
                            <option value="<?php echo $instructor['id']; ?>" <?php echo $instructorFilter == $instructor['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($instructor['first_name'] . ' ' . $instructor['last_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <label class="text-sm font-medium text-gray-700">Status:</label>
                    <select name="status" onchange="this.form.submit()"
                        class="px-3 py-1 border border-gray-300 rounded-md text-sm">
                        <option value="">All Status</option>
                        <option value="1" <?php echo $statusFilter === '1' ? 'selected' : ''; ?>>Active</option>
                        <option value="0" <?php echo $statusFilter === '0' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <label class="text-sm font-medium text-gray-700">Sort By:</label>
                    <select name="sort_by" onchange="this.form.submit()"
                        class="px-3 py-1 border border-gray-300 rounded-md text-sm">
                        <option value="created_at" <?php echo $sortBy === 'created_at' ? 'selected' : ''; ?>>Creation Date
                        </option>
                        <option value="title" <?php echo $sortBy === 'title' ? 'selected' : ''; ?>>Title (A-Z)</option>
                        <option value="id" <?php echo $sortBy === 'id' ? 'selected' : ''; ?>>Course ID</option>
                        <option value="is_active" <?php echo $sortBy === 'is_active' ? 'selected' : ''; ?>>Status</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <label class="text-sm font-medium text-gray-700">Order:</label>
                    <select name="sort_order" onchange="this.form.submit()"
                        class="px-3 py-1 border border-gray-300 rounded-md text-sm">
                        <option value="DESC" <?php echo $sortOrder === 'DESC' ? 'selected' : ''; ?>>Descending</option>
                        <option value="ASC" <?php echo $sortOrder === 'ASC' ? 'selected' : ''; ?>>Ascending</option>
                    </select>
                </div>

                <?php if ($search || $instructorFilter || $statusFilter || $sortBy !== 'created_at' || $sortOrder !== 'DESC'): ?>
                    <a href="<?php echo basename($_SERVER['PHP_SELF']); ?>"
                        class="px-3 py-1 text-blue-600 hover:text-blue-800 text-sm">
                        <i class="fas fa-times mr-1"></i>Clear Filters
                    </a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Courses Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <span class="text-sm text-gray-700">
                Showing <?php echo ($offset + 1) . '-' . min($offset + $limit, $totalCourses); ?> of
                <?php echo $totalCourses; ?> courses
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <input type="checkbox" id="selectAll"
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['sort_by' => 'title', 'sort_order' => $sortBy === 'title' && $sortOrder === 'ASC' ? 'DESC' : 'ASC', 'page' => 1])); ?>"
                                class="flex items-center hover:text-gray-700">
                                Course
                                <?php if ($sortBy === 'title'): ?>
                                    <i
                                        class="fas fa-sort-<?php echo $sortOrder === 'ASC' ? 'up' : 'down'; ?> ml-1 text-blue-600"></i>
                                <?php else: ?>
                                    <i class="fas fa-sort ml-1 text-gray-400"></i>
                                <?php endif; ?>
                            </a>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Level</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Instructor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Directory</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Enrollments</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['sort_by' => 'is_active', 'sort_order' => $sortBy === 'is_active' && $sortOrder === 'ASC' ? 'DESC' : 'ASC', 'page' => 1])); ?>"
                                class="flex items-center hover:text-gray-700">
                                Status
                                <?php if ($sortBy === 'is_active'): ?>
                                    <i
                                        class="fas fa-sort-<?php echo $sortOrder === 'ASC' ? 'up' : 'down'; ?> ml-1 text-blue-600"></i>
                                <?php else: ?>
                                    <i class="fas fa-sort ml-1 text-gray-400"></i>
                                <?php endif; ?>
                            </a>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['sort_by' => 'created_at', 'sort_order' => $sortBy === 'created_at' && $sortOrder === 'ASC' ? 'DESC' : 'ASC', 'page' => 1])); ?>"
                                class="flex items-center hover:text-gray-700">
                                Created
                                <?php if ($sortBy === 'created_at'): ?>
                                    <i
                                        class="fas fa-sort-<?php echo $sortOrder === 'ASC' ? 'up' : 'down'; ?> ml-1 text-blue-600"></i>
                                <?php else: ?>
                                    <i class="fas fa-sort ml-1 text-gray-400"></i>
                                <?php endif; ?>
                            </a>
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (empty($courses)): ?>
                        <tr>
                            <td colspan="9" class="px-6 py-8 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-inbox text-4xl text-gray-300 mb-2"></i>
                                    <p class="text-lg font-medium">No courses found</p>
                                    <p class="text-sm mt-1">Try adjusting your filters or search criteria</p>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($courses as $course): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <input type="checkbox"
                                        class="course-checkbox h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                        value="<?php echo $course['id']; ?>">
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 w-10 h-10">
                                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                                <i class="fas fa-book text-blue-600"></i>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                <?php echo htmlspecialchars($course['title']); ?>
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                <?php echo htmlspecialchars(substr($course['description'], 0, 50)) . (strlen($course['description']) > 50 ? '...' : ''); ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <select onchange="updateLevel(<?php echo $course['id']; ?>, this.value)"
                                        class="text-xs border border-gray-300 rounded px-2 py-1 focus:ring-blue-500 focus:border-blue-500 bg-white">
                                        <?php
                                        $allowedLevels = function_exists('getAllowedCourseLevels') ? getAllowedCourseLevels() : ['beginner', 'intermediate', 'advanced'];
                                        foreach ($allowedLevels as $lvl): ?>
                                            <option value="<?php echo htmlspecialchars($lvl); ?>" <?php echo ($course['level'] ?? '') === $lvl ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $lvl))); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        <?php if ($course['first_name']): ?>
                                            <?php echo htmlspecialchars($course['first_name'] . ' ' . $course['last_name']); ?>
                                        <?php else: ?>
                                            <span class="text-gray-400">Not assigned</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <code
                                        class="text-sm bg-gray-100 px-2 py-1 rounded"><?php echo htmlspecialchars($course['directory_name']); ?></code>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900"><?php echo number_format($course['enrollment_count']); ?>
                                    </div>
                                    <div class="text-xs text-gray-500"><?php echo number_format($course['completion_count']); ?>
                                        completed</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                <?php echo $course['is_active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                        <i class="fas fa-<?php echo $course['is_active'] ? 'check' : 'times'; ?> mr-1"></i>
                                        <?php echo $course['is_active'] ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo date('M j, Y', strtotime($course['created_at'])); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="preview_course.php?id=<?php echo $course['id']; ?>" target="_blank"
                                            class="text-purple-600 hover:text-purple-900" title="Preview Course">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="edit_html_course.php?id=<?php echo $course['id']; ?>"
                                            class="text-orange-600 hover:text-orange-900" title="Edit HTML Content">
                                            <i class="fas fa-code"></i>
                                        </a>
                                        <a href="../instructor/course_edit.php?id=<?php echo $course['id']; ?>"
                                            class="text-green-600 hover:text-green-900" title="Advanced Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button
                                            onclick="toggleStatus(<?php echo $course['id']; ?>, <?php echo $course['is_active']; ?>)"
                                            class="text-yellow-600 hover:text-yellow-900"
                                            title="<?php echo $course['is_active'] ? 'Deactivate' : 'Activate'; ?>">
                                            <i class="fas fa-<?php echo $course['is_active'] ? 'ban' : 'check'; ?>"></i>
                                        </button>
                                        <a href="../instructor/course_assessments.php?course_id=<?php echo $course['id']; ?>"
                                            class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded text-purple-700 bg-purple-100 hover:bg-purple-200">
                                            <i class="fas fa-tasks mr-1.5"></i>Assessments
                                        </a>
                                        <button onclick="editCourse(<?php echo $course['id']; ?>)"
                                            class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded text-blue-700 bg-blue-100 hover:bg-blue-200">
                                            <i class="fas fa-edit mr-1.5"></i>Edit
                                        </button>
                                        <button
                                            onclick="deleteCourse(<?php echo $course['id']; ?>, '<?php echo htmlspecialchars($course['title']); ?>')"
                                            class="text-red-600 hover:text-red-900">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-700">
                        Page <?php echo $page; ?> of <?php echo $totalPages; ?>
                    </div>
                    <div class="flex items-center gap-2">
                        <?php if ($page > 1): ?>
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>"
                                class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">
                                Previous
                            </a>
                        <?php endif; ?>

                        <?php if ($page < $totalPages): ?>
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>"
                                class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">
                                Next
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Create Course Modal -->
<div id="createCourseModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Create New Course</h3>
            <form method="POST" class="space-y-4">
                <input type="hidden" name="action" value="create_course">
                <input type="hidden" name="csrf_token"
                    value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">

                <div>
                    <label class="block text-sm font-medium text-gray-700">Course Title</label>
                    <input type="text" name="title" required
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" rows="3"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Directory Name</label>
                    <input type="text" name="directory_name" required pattern="[a-zA-Z0-9_-]+"
                        title="Only letters, numbers, hyphens, and underscores allowed"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <p class="text-xs text-gray-500 mt-1">This will be used in the URL (e.g., AbdominalPain)</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Instructor</label>
                    <select name="instructor_id"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Instructor</option>
                        <?php foreach ($instructors as $instructor): ?>
                            <option value="<?php echo $instructor['id']; ?>">
                                <?php echo htmlspecialchars($instructor['first_name'] . ' ' . $instructor['last_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" checked
                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label class="ml-2 block text-sm text-gray-900">
                        Active (visible to students)
                    </label>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <button type="button" onclick="hideCreateCourseModal()"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700">
                        Create Course
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Course Modal -->
<div id="editCourseModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div
        class="relative top-10 mx-auto p-5 border w-full max-w-4xl shadow-lg rounded-md bg-white max-h-[90vh] overflow-y-auto">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Edit Course</h3>
                <div class="flex gap-2">
                    <a href="#" id="htmlEditLink"
                        class="px-3 py-1 text-sm font-medium text-white bg-orange-600 border border-transparent rounded-md hover:bg-orange-700">
                        <i class="fas fa-code mr-1"></i>HTML Editor
                    </a>
                    <a href="#" id="advancedEditLink"
                        class="px-3 py-1 text-sm font-medium text-white bg-green-600 border border-transparent rounded-md hover:bg-green-700">
                        <i class="fas fa-cog mr-1"></i>Advanced
                    </a>
                </div>
            </div>

            <!-- Tab Navigation -->
            <div class="mb-4 border-b border-gray-200">
                <nav class="flex space-x-8">
                    <button type="button" onclick="showTab('basic')" id="basicTab"
                        class="tab-button active border-blue-500 text-blue-600 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                        <i class="fas fa-info-circle mr-2"></i>Basic Info
                    </button>
                    <button type="button" onclick="showTab('html')" id="htmlTab"
                        class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                        <i class="fas fa-code mr-2"></i>HTML Content
                    </button>
                </nav>
            </div>

            <form method="POST" id="editCourseForm" class="space-y-4">
                <input type="hidden" name="action" value="update_course">
                <input type="hidden" name="csrf_token"
                    value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="course_id" id="edit_course_id">

                <!-- Basic Information Tab -->
                <div id="basicTabContent" class="tab-content">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Course Title</label>
                            <input type="text" name="title" id="edit_title" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Directory Name</label>
                            <input type="text" id="edit_directory_name" readonly
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-50 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <p class="text-xs text-gray-500 mt-1">Cannot be changed after creation</p>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea name="description" id="edit_description" rows="3"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Instructor</label>
                            <select name="instructor_id" id="edit_instructor_id"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Select Instructor</option>
                                <?php foreach ($instructors as $instructor): ?>
                                    <option value="<?php echo $instructor['id']; ?>">
                                        <?php echo htmlspecialchars($instructor['first_name'] . ' ' . $instructor['last_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status</label>
                            <div class="mt-2">
                                <label class="inline-flex items-center">
                                    <input type="checkbox" name="is_active" id="edit_is_active" value="1"
                                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                    <span class="ml-2 text-sm text-gray-900">Active (visible to students)</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- HTML Content Tab -->
                <div id="htmlTabContent" class="tab-content hidden">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Course HTML Content</label>
                        <p class="text-sm text-gray-500 mt-1">Edit the HTML content of your course. This will update the
                            course file directly.</p>
                    </div>

                    <div>
                        <textarea name="html_content" id="edit_html_content" rows="20"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-orange-500 focus:border-orange-500 font-mono text-sm"
                            placeholder="Enter your HTML course content here..."></textarea>
                    </div>

                    <div class="mt-4 bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                            </div>
                            <div class="ml-3">
                                <h4 class="text-sm font-medium text-yellow-800">HTML Content Guidelines</h4>
                                <div class="mt-2 text-sm text-yellow-700">
                                    <ul class="list-disc list-inside space-y-1">
                                        <li>Only safe HTML tags are allowed for security</li>
                                        <li>JavaScript, iframes, and other potentially dangerous elements will be
                                            removed</li>
                                        <li>Use responsive design principles for mobile compatibility</li>
                                        <li>Content will be wrapped in the course template structure</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-between gap-3 pt-4 border-t border-gray-200">
                    <button type="button" onclick="hideEditCourseModal()"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200">
                        Cancel
                    </button>

                    <div class="flex gap-2">
                        <button type="button" onclick="showTab('html')"
                            class="px-3 py-2 text-sm font-medium text-orange-600 bg-orange-50 border border-orange-200 rounded-md hover:bg-orange-100">
                            <i class="fas fa-code mr-1"></i>HTML Editor
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700">
                            <i class="fas fa-save mr-2"></i>Save Changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Modal functions
    function showCreateCourseModal() {
        document.getElementById('createCourseModal').classList.remove('hidden');
    }

    function hideCreateCourseModal() {
        document.getElementById('createCourseModal').classList.add('hidden');
    }

    function hideEditCourseModal() {
        document.getElementById('editCourseModal').classList.add('hidden');
    }

    // Initialize event listeners when DOM is loaded
    document.addEventListener('DOMContentLoaded', function () {
        // Create Course Button
        const createCourseBtn = document.getElementById('createCourseBtn');
        if (createCourseBtn) {
            createCourseBtn.addEventListener('click', showCreateCourseModal);
        }

        // Close modals when clicking outside
        document.addEventListener('click', function (event) {
            const createModal = document.getElementById('createCourseModal');
            const editModal = document.getElementById('editCourseModal');

            if (createModal && !createModal.contains(event.target) && !createCourseBtn.contains(event.target)) {
                hideCreateCourseModal();
            }

            if (editModal && !editModal.contains(event.target) && !event.target.closest('.edit-course-btn')) {
                hideEditCourseModal();
            }
        });

        // Initialize tab functionality for edit modal
        const basicTab = document.getElementById('basicTab');
        const htmlTab = document.getElementById('htmlTab');

        if (basicTab) {
            basicTab.addEventListener('click', function () {
                showTab('basic');
            });
        }

        if (htmlTab) {
            htmlTab.addEventListener('click', function () {
                showTab('html');
            });
        }
    });

    // Toggle course status
    function toggleStatus(courseId, currentStatus) {
        const action = currentStatus ? 'deactivate' : 'activate';
        if (confirm(`Are you sure you want to ${action} this course?`)) {
            const form = document.createElement('form');
            form.method = 'POST';

            // Add CSRF token
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = 'csrf_token';
            csrfInput.value = '<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>';
            form.appendChild(csrfInput);

            // Add action
            const actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = 'action';
            actionInput.value = 'toggle_status';
            form.appendChild(actionInput);

            // Add course ID
            const courseIdInput = document.createElement('input');
            courseIdInput.type = 'hidden';
            courseIdInput.name = 'course_id';
            courseIdInput.value = courseId;
            form.appendChild(courseIdInput);

            document.body.appendChild(form);
            form.submit();
        }
    }

    // Update course level inline
    function updateLevel(courseId, newLevel) {
        const form = document.createElement('form');
        form.method = 'POST';

        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = 'csrf_token';
        csrfInput.value = '<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>';
        form.appendChild(csrfInput);

        const actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'action';
        actionInput.value = 'update_level';
        form.appendChild(actionInput);

        const courseIdInput = document.createElement('input');
        courseIdInput.type = 'hidden';
        courseIdInput.name = 'course_id';
        courseIdInput.value = courseId;
        form.appendChild(courseIdInput);

        const levelInput = document.createElement('input');
        levelInput.type = 'hidden';
        levelInput.name = 'level';
        levelInput.value = newLevel;
        form.appendChild(levelInput);

        document.body.appendChild(form);
        form.submit();
    }

    // Tab management functions
    function showTab(tabName) {
        // Hide all tab contents
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.add('hidden');
        });

        // Remove active state from all tab buttons
        document.querySelectorAll('.tab-button').forEach(button => {
            button.classList.remove('border-blue-500', 'text-blue-600');
            button.classList.add('border-transparent', 'text-gray-500', 'hover:text-gray-700', 'hover:border-gray-300');
        });

        // Show selected tab content
        document.getElementById(tabName + 'TabContent').classList.remove('hidden');

        // Set active state for selected tab button
        document.getElementById(tabName + 'Tab').classList.remove('border-transparent', 'text-gray-500', 'hover:text-gray-700', 'hover:border-gray-300');
        document.getElementById(tabName + 'Tab').classList.add('border-blue-500', 'text-blue-600');
    }

    // Edit course
    function editCourse(courseId) {
        // Show loading state
        document.getElementById('editCourseModal').classList.remove('hidden');
        showTab('basic');

        // Fetch course data via AJAX
        fetch(`get_course_details.php?course_id=${courseId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const course = data.course;

                    document.getElementById('edit_course_id').value = course.id;
                    document.getElementById('edit_title').value = course.title;
                    document.getElementById('edit_description').value = course.description;
                    document.getElementById('edit_directory_name').value = course.directory_name;
                    document.getElementById('edit_instructor_id').value = course.instructor_id;
                    document.getElementById('edit_is_active').checked = course.is_active == 1;

                    // Load HTML content for HTML courses
                    if (course.directory_name) {
                        fetch(`get_course_html.php?course_id=${courseId}`)
                            .then(response => response.json())
                            .then(htmlData => {
                                if (htmlData.success) {
                                    document.getElementById('edit_html_content').value = htmlData.html_content;
                                }
                            })
                            .catch(error => {
                                console.log('HTML content not available for this course');
                            });
                    }

                    // Update links
                    document.getElementById('htmlEditLink').href = 'edit_html_course.php?id=' + course.id;
                    document.getElementById('advancedEditLink').href = '../instructor/course_edit.php?id=' + course.id;
                }
            })
            .catch(error => {
                console.error('Error fetching course data:', error);
                alert('Error loading course data. Please try again.');
            });
    }

    // Delete course
    function deleteCourse(courseId, title) {
        if (confirm(`Are you sure you want to delete the course "${title}"? This will also delete all enrollments and progress data. This action cannot be undone.`)) {
            const form = document.createElement('form');
            form.method = 'POST';

            // Add CSRF token
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = 'csrf_token';
            csrfInput.value = '<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>';
            form.appendChild(csrfInput);

            // Add action
            const actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = 'action';
            actionInput.value = 'delete_course';
            form.appendChild(actionInput);

            // Add course ID
            const courseIdInput = document.createElement('input');
            courseIdInput.type = 'hidden';
            courseIdInput.name = 'course_id';
            courseIdInput.value = courseId;
            form.appendChild(courseIdInput);

            document.body.appendChild(form);
            form.submit();
        }
    }

    // Bulk actions functionality
    document.getElementById('selectAll').addEventListener('change', function () {
        const checkboxes = document.querySelectorAll('.course-checkbox');
        checkboxes.forEach(cb => cb.checked = this.checked);
        updateBulkActionButton();
    });

    document.addEventListener('change', function (e) {
        if (e.target.classList.contains('course-checkbox')) {
            updateBulkActionButton();
        }
    });

    function updateBulkActionButton() {
        const checkedBoxes = document.querySelectorAll('.course-checkbox:checked');
        const bulkBtn = document.getElementById('bulkActionBtn');
        bulkBtn.disabled = checkedBoxes.length === 0;
    }

    function executeBulkAction() {
        const action = document.getElementById('bulkAction').value;
        if (!action) {
            alert('Please select a bulk action');
            return;
        }

        const checkedBoxes = document.querySelectorAll('.course-checkbox:checked');
        if (checkedBoxes.length === 0) {
            alert('Please select at least one course');
            return;
        }

        const courseIds = Array.from(checkedBoxes).map(cb => cb.value);

        let confirmMessage = '';
        switch (action) {
            case 'activate':
                confirmMessage = `Activate ${courseIds.length} selected courses?`;
                break;
            case 'deactivate':
                confirmMessage = `Deactivate ${courseIds.length} selected courses?`;
                break;
            case 'delete':
                confirmMessage = `Permanently delete ${courseIds.length} selected courses? This action cannot be undone!`;
                break;
        }

        if (confirm(confirmMessage)) {
            const form = document.createElement('form');
            form.method = 'POST';

            // Add CSRF token
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = 'csrf_token';
            csrfInput.value = '<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>';
            form.appendChild(csrfInput);

            // Add action
            const actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = 'action';
            actionInput.value = 'bulk_' + action;
            form.appendChild(actionInput);

            // Add course IDs
            courseIds.forEach(id => {
                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'course_ids[]';
                idInput.value = id;
                form.appendChild(idInput);
            });

            document.body.appendChild(form);
            form.submit();
        }
    }

    // Quick course creation function
    function createQuickCourse(directoryName, title, description) {
        if (confirm(`Create course "${title}"?`)) {
            const form = document.createElement('form');
            form.method = 'POST';

            // Add CSRF token
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = 'csrf_token';
            csrfInput.value = '<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>';
            form.appendChild(csrfInput);

            // Add action
            const actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = 'action';
            actionInput.value = 'create_course';
            form.appendChild(actionInput);

            // Add course details
            const titleInput = document.createElement('input');
            titleInput.type = 'hidden';
            titleInput.name = 'title';
            titleInput.value = title;
            form.appendChild(titleInput);

            const descInput = document.createElement('input');
            descInput.type = 'hidden';
            descInput.name = 'description';
            descInput.value = description;
            form.appendChild(descInput);

            const dirInput = document.createElement('input');
            dirInput.type = 'hidden';
            dirInput.name = 'directory_name';
            dirInput.value = directoryName;
            form.appendChild(dirInput);

            // Add default instructor (first available)
            const instructorInput = document.createElement('input');
            instructorInput.type = 'hidden';
            instructorInput.name = 'instructor_id';
            instructorInput.value = '1'; // Default instructor
            form.appendChild(instructorInput);

            // Add active status
            const activeInput = document.createElement('input');
            activeInput.type = 'hidden';
            activeInput.name = 'is_active';
            activeInput.value = '1';
            form.appendChild(activeInput);

            document.body.appendChild(form);
            form.submit();
        }
    }

    // Export courses function
    function exportCourses() {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'export_courses.php';
        form.target = '_blank';

        // Add current filters
        const searchInput = document.createElement('input');
        searchInput.type = 'hidden';
        searchInput.name = 'search';
        searchInput.value = '<?php echo htmlspecialchars($search); ?>';
        form.appendChild(searchInput);

        const instructorInput = document.createElement('input');
        instructorInput.type = 'hidden';
        instructorInput.name = 'instructor';
        instructorInput.value = '<?php echo htmlspecialchars($instructorFilter); ?>';
        form.appendChild(instructorInput);

        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'status';
        statusInput.value = '<?php echo htmlspecialchars($statusFilter); ?>';
        form.appendChild(statusInput);

        const sortByInput = document.createElement('input');
        sortByInput.type = 'hidden';
        sortByInput.name = 'sort_by';
        sortByInput.value = '<?php echo htmlspecialchars($sortBy); ?>';
        form.appendChild(sortByInput);

        const sortOrderInput = document.createElement('input');
        sortOrderInput.type = 'hidden';
        sortOrderInput.name = 'sort_order';
        sortOrderInput.value = '<?php echo htmlspecialchars($sortOrder); ?>';
        form.appendChild(sortOrderInput);

        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = 'csrf_token';
        csrfInput.value = '<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>';
        form.appendChild(csrfInput);

        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
    }

    // Close modals when clicking outside
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('fixed')) {
            e.target.classList.add('hidden');
        }
    });
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>