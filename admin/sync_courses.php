<?php
/**
 * Sync Courses from Filesystem to Database
 * This page allows admins to sync course directories with the database
 */

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/course_publication.php';
checkRole('admin');
requireFullActivation();

$pageTitle = 'Sync Courses';
$user = getCurrentUser();

require_once __DIR__ . '/../includes/header.php';

$db = getDB();
$success_messages = [];
$error_messages = [];
$synced_count = 0;
$isValidDirectoryName = static function ($name) {
    return is_string($name) && preg_match('/^[a-zA-Z0-9_-]+$/', $name);
};
$csrfToken = generateCSRFToken();

// Handle sync action
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'sync_courses') {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error_messages[] = 'Security validation failed. Please try again.';
    } else {
        try {
            $defaultCategoryStmt = $db->query("SELECT id, name FROM categories WHERE is_active = 1 ORDER BY display_order ASC, name ASC LIMIT 1");
            $defaultCategory = $defaultCategoryStmt ? $defaultCategoryStmt->fetch(PDO::FETCH_ASSOC) : null;
            if (!$defaultCategory) {
                throw new Exception('No active category found. Please create at least one active category before syncing.');
            }
            $defaultInstructorId = (int) ($user['id'] ?? 0);
            if ($defaultInstructorId <= 0) {
                throw new Exception('Unable to resolve admin user for sync operation.');
            }

            $coursesDir = __DIR__ . '/../courses';
            $dirs = array_filter(glob($coursesDir . '/*'), 'is_dir');
            
            $missingCourses = [];
            foreach ($dirs as $dir) {
                $dirName = basename($dir);
                
                // Skip hidden directories
                if (substr($dirName, 0, 1) === '.') {
                    continue;
                }

                if (!$isValidDirectoryName($dirName)) {
                    $error_messages[] = "Skipped invalid directory name: {$dirName}";
                    continue;
                }

                if (!isCourseDirectoryPublished($dirName)) {
                    $success_messages[] = "Skipped internal/unpublished template: {$dirName}";
                    continue;
                }
                
                // Check if course exists in database
                $stmt = $db->prepare("SELECT id FROM courses WHERE directory_name = ?");
                $stmt->execute([$dirName]);
                $course = $stmt->fetch();
                
                if (!$course) {
                    $missingCourses[] = $dirName;
                }
            }
            
            if (empty($missingCourses)) {
                $success_messages[] = 'All courses are already synced with the database.';
            } else {
                // Sync missing courses
                foreach ($missingCourses as $dirName) {
                    if (!$isValidDirectoryName($dirName)) {
                        $error_messages[] = "Skipped invalid directory name: {$dirName}";
                        continue;
                    }
                    // Check if index.php exists
                    $indexPath = __DIR__ . "/../courses/$dirName/index.php";
                    if (!file_exists($indexPath)) {
                        $error_messages[] = "Skipped $dirName: No index.php found";
                        continue;
                    }
                    
                    // Try to extract title from the file
                    $content = file_get_contents($indexPath);
                    $title = $dirName; // Default to directory name
                    
                    // Try to extract from $courseTitle variable
                    if (preg_match('/\$courseTitle\s*=\s*(["\'])(.*?)\1\s*;/', $content, $matches)) {
                        $title = trim($matches[2]);
                    }
                    // Try to extract title from <title> tag
                    elseif (preg_match('/<title>([^<]+)<\/title>/', $content, $matches)) {
                        $title = trim($matches[1]);
                    }
                    // Try to extract from h1 tag
                    elseif ($title === $dirName && preg_match('/<h1[^>]*>([^<]+)<\/h1>/', $content, $matches)) {
                        $title = trim($matches[1]);
                    }
                    
                    // Insert course into database
                    try {
                        $stmt = $db->prepare("
                            INSERT INTO courses (
                                title, description, instructor_id, category, level,
                                duration_hours, directory_name, subscription_level, category_id, is_active, created_at, updated_at
                            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
                        ");
                        
                        $stmt->execute([
                            $title,
                            "Course content for $title",
                            $defaultInstructorId,
                            $defaultCategory['name'],
                            'intermediate',
                            8, // Default duration
                            $dirName,
                            'all',
                            (int) $defaultCategory['id'],
                            1 // Active by default
                        ]);
                        
                        $courseId = $db->lastInsertId();
                        $synced_count++;
                        $success_messages[] = "Added: $title (ID: $courseId)";
                        
                    } catch (Exception $e) {
                        $error_messages[] = "Failed to add {$dirName}.";
                        error_log("sync_courses add failure for {$dirName}: " . $e->getMessage());
                    }
                }
                
                if ($synced_count > 0) {
                    $success_messages[] = "Successfully synced $synced_count course(s) to the database!";
                }
            }
            
        } catch (Exception $e) {
            $error_messages[] = 'Error during sync operation. Please try again.';
            error_log("Course sync error: " . $e->getMessage());
        }
    }
}

// Get current status
$coursesDir = __DIR__ . '/../courses';
$dirs = array_filter(glob($coursesDir . '/*'), 'is_dir');
$totalDirectories = 0;
$missingCourses = [];

foreach ($dirs as $dir) {
    $dirName = basename($dir);
    if (substr($dirName, 0, 1) !== '.') {
        if (!$isValidDirectoryName($dirName)) {
            continue;
        }
        if (!isCourseDirectoryPublished($dirName)) {
            continue;
        }
        $totalDirectories++;
        
        $stmt = $db->prepare("SELECT id, title FROM courses WHERE directory_name = ?");
        $stmt->execute([$dirName]);
        $course = $stmt->fetch();
        
        if (!$course) {
            $missingCourses[] = [
                'directory' => $dirName,
                'has_index' => file_exists($dir . '/index.php')
            ];
        }
    }
}

// Get total courses in database
$stmt = $db->query("SELECT COUNT(*) as total FROM courses");
$totalInDatabase = (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['total'] ?? null);
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800"><?php echo $pageTitle; ?></h1>
        <p class="text-gray-600 mt-2">Sync course directories from filesystem to database</p>
    </div>

    <?php if (!empty($success_messages)): ?>
    <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-6">
        <?php foreach ($success_messages as $msg): ?>
        <div class="flex items-center mb-2">
            <i class="fas fa-check-circle mr-2"></i>
            <?php echo htmlspecialchars($msg); ?>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if (!empty($error_messages)): ?>
    <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-6">
        <?php foreach ($error_messages as $msg): ?>
        <div class="flex items-center mb-2">
            <i class="fas fa-exclamation-circle mr-2"></i>
            <?php echo htmlspecialchars($msg); ?>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Status Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                    <i class="fas fa-folder text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Course Directories</p>
                    <p class="text-2xl font-bold"><?php echo $totalDirectories; ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                    <i class="fas fa-database text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">In Database</p>
                    <p class="text-2xl font-bold"><?php echo $totalInDatabase; ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-orange-100 text-orange-600 mr-4">
                    <i class="fas fa-exclamation-triangle text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Missing from DB</p>
                    <p class="text-2xl font-bold"><?php echo count($missingCourses); ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Missing Courses List -->
    <?php if (!empty($missingCourses)): ?>
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Missing Courses (<?php echo count($missingCourses); ?>)</h2>
            <p class="text-sm text-gray-500 mt-1">These course directories exist but are not in the database</p>
        </div>
        <div class="px-6 py-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($missingCourses as $missing): ?>
                <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                    <i class="fas fa-folder-open text-gray-400 mr-3"></i>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($missing['directory']); ?></p>
                        <p class="text-xs text-gray-500">
                            <?php echo $missing['has_index'] ? '<i class="fas fa-check text-green-500"></i> Has index.php' : '<i class="fas fa-times text-red-500"></i> No index.php'; ?>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Sync Form -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-medium text-gray-900 mb-4">Sync Courses</h2>
        <p class="text-gray-600 mb-6">
            This will scan the courses directory and add any missing courses to the database.
            Courses will be created with default settings (Active, first active category, Intermediate level).
        </p>
        
        <form method="POST" onsubmit="return confirm('Are you sure you want to sync courses? This will add all missing courses to the database.');">
            <input type="hidden" name="action" value="sync_courses">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
            
            <div class="flex items-center gap-4">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700">
                    <i class="fas fa-sync mr-2"></i>Sync Now
                </button>
                <a href="courses.php" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-md text-sm font-medium hover:bg-gray-300">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Courses
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
