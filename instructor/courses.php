<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Instructor Courses Management
 * Clean, secure interface for instructors to view and manage their courses
 * Follows standard application protocol     
 */

// ==========================================
// APPLICATION BOOTSTRAP (Standard Protocol)
// ==========================================

require_once __DIR__ . '/../bootstrap.php';

// Page configuration
$pageTitle = 'My Courses';

// ==========================================
// AUTHENTICATION & AUTHORIZATION (Standard Protocol)
// ==========================================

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
requireFullActivation();

// Get authenticated user (standard protocol)
$user = getCurrentUser();
if (!$user) {
    header('Location: ../auth/login.php');
    exit;
}

// ==========================================
// DATA ACCESS LAYER (Standard Protocol)     
// ==========================================

// Initialize variables with default values (standard protocol)
$courses = [];
$courseStats = [
    'total_courses' => 0,
    'active_courses' => 0,
    'total_enrollments' => 0,
    'completed_enrollments' => 0
];
$error = '';
$success = '';

// Get courses using InstructorCourseManager (standard protocol)
try {
    require_once __DIR__ . '/../includes/instructor_course_manager.php';
    $courses = InstructorCourseManager::getInstructorCourses($user['id']);

    // Calculate statistics
    $courseStats = [
        'total_courses' => count($courses),
        'active_courses' => count(array_filter($courses, function ($course) {
            return isset($course['is_active']) && $course['is_active'];
        })),
        'total_enrollments' => 0,
        'completed_enrollments' => 0
    ];

    // Get enrollment statistics
    $db = getDB();
    if ($db) {
        $stmt = $db->prepare("
            SELECT
                COUNT(DISTINCT e.id) as total_enrollments,
                COUNT(DISTINCT CASE WHEN e.completion_status = 'completed' THEN e.id END) as completed_enrollments
            FROM enrollments e
            JOIN courses c ON e.course_id = c.id 
            WHERE c.instructor_id = ?
        ");
        $stmt->execute([$user['id']]);
        $enrollmentStats = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($enrollmentStats) {
            $courseStats['total_enrollments'] = (int) ($enrollmentStats['total_enrollments'] ?? 0);
            $courseStats['completed_enrollments'] = (int) ($enrollmentStats['completed_enrollments'] ?? 0);
        }
    }

} catch (Exception $e) {
    error_log("Error loading instructor courses: " . $e->getMessage());
    $error = "Error loading courses. Please try again later.";
    $courses = [];
}

// ==========================================
// BUSINESS LOGIC (Standard Protocol)        
// ==========================================

// Handle GET parameters for filtering (standard protocol)
$search = trim($_GET['search'] ?? '');
$statusFilter = $_GET['status'] ?? '';
$page = (int) ($_GET['page'] ?? 1);
$limit = 10; // Reasonable limit for instructor view
$offset = ($page - 1) * $limit;

// Filter courses based on search and status 
$filteredCourses = [];
if (!empty($search) || $statusFilter !== '') {
    foreach ($courses as $course) {
        $matches = true;

        // Apply search filter
        if (!empty($search)) {
            $searchTerm = strtolower($search);
            $titleMatch = stripos(strtolower($course['title'] ?? ''), $searchTerm) !== false;
            $descriptionMatch = stripos(strtolower($course['description'] ?? ''), $searchTerm) !== false;
            $directoryMatch = stripos(strtolower($course['directory_name'] ?? ''), $searchTerm) !== false;

            if (!$titleMatch && !$descriptionMatch && !$directoryMatch) {
                $matches = false;
            }
        }

        // Apply status filter
        if ($statusFilter !== '') {
            $isActive = isset($course['is_active']) && $course['is_active'];
            $statusMatches = ($statusFilter === '1' && $isActive) || ($statusFilter === '0' && !$isActive);
            if (!$statusMatches) {
                $matches = false;
            }
        }

        if ($matches) {
            $filteredCourses[] = $course;
        }
    }
} else {
    $filteredCourses = $courses;
}

// Pagination
$totalCourses = count($filteredCourses);
$totalPages = ceil($totalCourses / $limit);
$startIndex = $offset;
$endIndex = min($offset + $limit, $totalCourses);
$displayCourses = array_slice($filteredCourses, $startIndex, $limit);

// ==========================================
// PRESENTATION LAYER (Standard Protocol)    
// ==========================================

require_once __DIR__ . '/../includes/header.php';

// Display error message if any
if (!empty($error)) {
    echo '<div class="bg-red-50 text-red-700 p-4 rounded-lg mb-6 flex items-center">';
    echo '<i class="fas fa-exclamation-circle mr-2"></i>';
    echo htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    echo '</div>';
}

// Display success message if any
if (!empty($success)) {
    echo '<div class="bg-green-50 text-green-700 p-4 rounded-lg mb-6 flex items-center">';
    echo '<i class="fas fa-check-circle mr-2"></i>';
    echo htmlspecialchars($success, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    echo '</div>';
}
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800"><?php echo htmlspecialchars($pageTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h1>
        <p class="text-gray-600 mt-2">Manage your courses, view enrollments, and track student progress</p>
    </div>

    <!-- Statistics Cards (Standard Protocol) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                    <i class="fas fa-book text-xl" aria-hidden="true"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Courses</p>
                    <p class="text-2xl font-bold"><?php echo number_format($courseStats['total_courses']); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                    <i class="fas fa-check-circle text-xl" aria-hidden="true"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Active Courses</p>
                    <p class="text-2xl font-bold"><?php echo number_format($courseStats['active_courses']); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                    <i class="fas fa-users text-xl" aria-hidden="true"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Enrollments</p>
                    <p class="text-2xl font-bold"><?php echo number_format($courseStats['total_enrollments']); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-orange-100 text-orange-600 mr-4">
                    <i class="fas fa-graduation-cap text-xl" aria-hidden="true"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Completions</p>
                    <p class="text-2xl font-bold"><?php echo number_format($courseStats['completed_enrollments']); ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions (Standard Protocol) -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Quick Actions</h2>
                <p class="text-gray-600 text-sm mt-1">Create new courses and manage your content</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="create_course.php"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                    <i class="fas fa-plus-circle mr-2"></i>
                    Create Course
                </a>
            </div>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <form method="GET" class="flex flex-wrap items-center gap-4">
                <div class="flex-1 min-w-[200px]">
                    <label for="search" class="sr-only">Search courses</label>
                    <div class="relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" name="search" id="search"
                            class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 py-2 sm:text-sm border-gray-300 rounded-md"
                            placeholder="Search courses..." value="<?php echo htmlspecialchars($search, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <label class="text-sm font-medium text-gray-700">Status:</label>
                    <select name="status" onchange="this.form.submit()"
                        class="px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Status</option>
                        <option value="1" <?php echo $statusFilter === '1' ? 'selected' : ''; ?>>Active</option>
                        <option value="0" <?php echo $statusFilter === '0' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>

                <button type="submit"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>

                <?php if (!empty($search) || $statusFilter !== ''): ?>
                    <a href="courses.php"
                        class="inline-flex items-center px-3 py-2 text-blue-600 hover:text-blue-800 text-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 rounded">
                        <i class="fas fa-times mr-1" aria-hidden="true"></i>Clear Filters
                    </a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Courses List (Standard Protocol) -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-700">
                    Showing <?php echo number_format($startIndex + 1); ?>-<?php echo number_format($endIndex); ?> of
                    <?php echo number_format($totalCourses); ?> courses
                </span>
            </div>
        </div>

        <div class="divide-y divide-gray-200">
            <?php if (empty($displayCourses)): ?>
                <div class="px-6 py-12 text-center">
                    <div class="flex flex-col items-center">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-book-open text-3xl text-gray-400" aria-hidden="true"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">
                            <?php if (!empty($search) || $statusFilter !== ''): ?>
                                No courses match your filters
                            <?php else: ?>
                                No courses yet
                            <?php endif; ?>
                        </h3>
                        <p class="text-gray-600 mb-6 max-w-sm">
                            <?php if (!empty($search) || $statusFilter !== ''): ?>
                                Try adjusting your search or filters to find what you're looking for.
                            <?php else: ?>
                                Create your first course to start sharing knowledge with students.
                            <?php endif; ?>
                        </p>
                        <a href="create_course.php"
                            class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 font-medium transition duration-200">
                            <i class="fas fa-plus mr-2" aria-hidden="true"></i>Create Your First Course
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($displayCourses as $course): ?>
                    <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 transition-colors">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                <i class="fas fa-book text-blue-600" aria-hidden="true"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-sm font-medium text-gray-900">
                                    <a href="create_course.php?edit=<?php echo (int) $course['id']; ?>"
                                        class="hover:text-blue-600 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 rounded">
                                        <?php echo htmlspecialchars($course['title'] ?? 'Untitled Course', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                    </a>
                                </h3>
                                <p class="text-xs text-gray-500">
                                    <?php echo htmlspecialchars(substr($course['description'] ?? '', 0, 80)); ?>
                                    <?php if (strlen($course['description'] ?? '') > 80): ?>
                                        ...
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo isset($course['is_active']) && $course['is_active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                <i class="fas fa-<?php echo isset($course['is_active']) && $course['is_active'] ? 'check' : 'times'; ?> mr-1"
                                    aria-hidden="true"></i>
                                <?php echo isset($course['is_active']) && $course['is_active'] ? 'Active' : 'Inactive'; ?>
                            </span>
                            <a href="create_course.php?edit=<?php echo (int) $course['id']; ?>"
                                class="ml-4 inline-flex items-center px-3 py-1 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                                <i class="fas fa-edit mr-1" aria-hidden="true"></i>
                                Edit
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Pagination (Standard Protocol) -->
        <?php if ($totalPages > 1): ?>
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-700">
                        Page <?php echo number_format($page); ?> of <?php echo number_format($totalPages); ?>
                    </div>
                    <div class="flex items-center gap-2">
                        <?php if ($page > 1): ?>
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>"
                                class="inline-flex items-center px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                                <i class="fas fa-chevron-left mr-1" aria-hidden="true"></i>
                                Previous
                            </a>
                        <?php endif; ?>

                        <?php if ($page < $totalPages): ?>
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>"
                                class="inline-flex items-center px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                                Next
                                <i class="fas fa-chevron-right ml-1" aria-hidden="true"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>