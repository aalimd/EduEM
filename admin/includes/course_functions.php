<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Course Management Helper Functions
 * Created for EM Edu Platform - Professional course creation and management
 */

// Prevent direct access
if (!defined('IN_EDU_PLATFORM')) {
    die('Direct access not allowed');
}
require_once __DIR__ . '/../../includes/subscription_functions.php';
require_once __DIR__ . '/../../includes/html_sanitizer.php';

/**
 * Get all course categories
 */
function getCourseCategories()
{
    try {
        $db = getDB();
        $stmt = $db->prepare("SELECT id, name FROM categories WHERE is_active = 1 ORDER BY display_order ASC, name ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error getting course categories: " . $e->getMessage());
        return [];
    }
}

function getCourseCategoryById($categoryId)
{
    try {
        $db = getDB();
        $stmt = $db->prepare("SELECT id, name FROM categories WHERE id = ? AND is_active = 1");
        $stmt->execute([$categoryId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    } catch (PDOException $e) {
        error_log("Error getting course category: " . $e->getMessage());
        return null;
    }
}

/**
 * Validate course directory name
 */
if (!function_exists('validateDirectoryName')) {
    /**
     * Validate course directory name
     */
    function validateDirectoryName($directory_name)
    {
        if (empty($directory_name)) {
            return false;
        }
        // Only allow letters, numbers, hyphens, and underscores
        return preg_match('/^[a-zA-Z0-9_-]+$/', $directory_name);
    }
}

/**
 * Check if course exists
 */
function courseExists($title, $directory_name)
{
    try {
        $db = getDB();
        $stmt = $db->prepare("SELECT id FROM courses WHERE title = ? OR directory_name = ?");
        $stmt->execute([$title, $directory_name]);
        return $stmt->fetch() !== false;
    } catch (PDOException $e) {
        error_log("Error checking course existence: " . $e->getMessage());
        return false;
    }
}

/**
 * Create course directory and basic files using standardized template
 */
function createCourseDirectory($directory_name, $course_title, $course_description, $course_id)
{
    if (!validateDirectoryName($directory_name)) {
        error_log('createCourseDirectory blocked unsafe directory name');
        return false;
    }

    $coursesRoot = realpath(__DIR__ . '/../../courses');
    if ($coursesRoot === false) {
        error_log('createCourseDirectory: courses root missing');
        return false;
    }

    $course_dir = $coursesRoot . DIRECTORY_SEPARATOR . $directory_name;

    if (!is_dir($course_dir)) {
        // Create directory with proper permissions
        if (!mkdir($course_dir, 0755, true)) {
            error_log("Failed to create course directory: {$course_dir}");
            return false;
        }

        // Prefer generated secure index over copying admin template file.
        $template_content = createCourseIndexFile($course_title, $course_description, $course_id, $directory_name);
        if ($template_content === '' || $template_content === false) {
            error_log("Failed to build course template content");
            return false;
        }

        $courseDirReal = realpath($course_dir);
        if ($courseDirReal === false) {
            return false;
        }
        $indexPath = $courseDirReal . DIRECTORY_SEPARATOR . 'index.php';
        if (file_put_contents($indexPath, $template_content, LOCK_EX) === false) {
            error_log("Failed to create course index.php file");
            return false;
        }

        error_log("Course directory created successfully using standardized template: {$course_dir}");
        return true;
    }

    error_log("Course directory already exists: {$course_dir}");
    return false;
}

/**
 * Create the course index.php file content
 * CRITICAL: use var_export for all dynamic values — never quote-interpolate user input into PHP.
 */
function createCourseIndexFile($course_title, $course_description, $course_id, $directory_name)
{
    $titleExport = var_export((string) $course_title, true);
    $dirExport = var_export((string) $directory_name, true);
    $courseIdInt = (int) $course_id;

    return <<<PHP
<?php
require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

\$user = getCurrentUser();
\$course_id = {$courseIdInt};
\$directory_name = {$dirExport};
\$pageTitle = {$titleExport};

// Access check MUST run before header.php (which sends HTML output).
try {
    \$db = getDB();
    \$stmt = \$db->prepare("
        SELECT c.* FROM courses c
        LEFT JOIN enrollments e ON c.id = e.course_id AND e.student_id = ?
        WHERE c.directory_name = ? AND c.is_active = 1
    ");
    \$stmt->execute([\$user['id'], \$directory_name]);
    \$course = \$stmt->fetch();

    if (!\$course) {
        header('Location: ../../student/courses.php?error=access_denied');
        exit;
    }
} catch (PDOException \$e) {
    error_log('Course access error: ' . \$e->getMessage());
    header('Location: ../../student/courses.php?error=system_error');
    exit;
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class='course-container'>
    <div class='max-w-4xl mx-auto px-4 py-8'>
        <div class='bg-white rounded-lg shadow-md p-6'>
            <h1 class='text-3xl font-bold text-gray-900 mb-4'><?php echo htmlspecialchars((string) (\$course['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></h1>
            <p class='text-gray-600 mb-6'><?php echo htmlspecialchars((string) (\$course['description'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>

            <div class='course-content border-t pt-6'>
                <div class='prose max-w-none'>
                    <p class='text-lg text-gray-700 mb-4'>Welcome to the course!</p>
                    <p class='text-gray-600 mb-4'>Course content will be added soon...</p>

                    <div class='bg-blue-50 border-l-4 border-blue-400 p-4 mb-6'>
                        <div class='flex'>
                            <div class='flex-shrink-0'>
                                <i class='fas fa-info-circle text-blue-400'></i>
                            </div>
                            <div class='ml-3'>
                                <p class='text-sm text-blue-700'>
                                    You can edit this course content from the admin panel.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class='mt-8 border-t pt-6'>
                <div class='flex items-center justify-between'>
                    <a href='../../student/courses.php' class='inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50'>
                        <i class='fas fa-arrow-left mr-2'></i>
                        Back to courses
                    </a>

                    <?php if (isUserAdmin()): ?>
                    <a href='../../admin/edit_html_course.php?id=<?php echo (int) \$course_id; ?>' class='inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700'>
                        <i class='fas fa-edit mr-2'></i>
                        Edit content
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
PHP;
}

/**
 * Get course statistics
 */
function getCourseStats($course_id)
{
    try {
        $db = getDB();

        // Get enrollment count
        $stmt = $db->prepare("SELECT COUNT(*) as enrollments FROM enrollments WHERE course_id = ?");
        $stmt->execute([$course_id]);
        $enrollments = $stmt->fetchColumn();

        // Get completion count
        $stmt = $db->prepare("SELECT COUNT(*) as completed FROM progress WHERE course_id = ? AND status = 'completed'");
        $stmt->execute([$course_id]);
        $completed = $stmt->fetchColumn();

        return [
            'enrollments' => $enrollments,
            'completed' => $completed,
            'completion_rate' => $enrollments > 0 ? round(($completed / $enrollments) * 100, 1) : 0
        ];
    } catch (PDOException $e) {
        error_log("Error getting course stats: " . $e->getMessage());
        return ['enrollments' => 0, 'completed' => 0, 'completion_rate' => 0];
    }
}

/**
 * Validate course data with enhanced security checks from old app
 */
function validateCourseData($data)
{
    $errors = [];

    // Title validation
    if (empty(trim($data['title'] ?? ''))) {
        $errors[] = "Course title is required";
    } elseif (strlen(trim($data['title'])) < 3) {
        $errors[] = "Course title must be at least 3 characters";
    }

    // Directory name validation
    if (empty(trim($data['directory_name'] ?? ''))) {
        $errors[] = "Directory name is required";
    } elseif (!validateDirectoryName($data['directory_name'])) {
        $errors[] = "Directory name can only contain letters, numbers, hyphens, and underscores";
    }

    $categoryId = (int) ($data['category_id'] ?? 0);
    if ($categoryId <= 0) {
        $errors[] = "Category is required";
    } else {
        $categoryRow = getCourseCategoryById($categoryId);
        if (!$categoryRow) {
            $errors[] = "Invalid category selected";
        }
    }

    // Description validation (optional but recommended)
    if (empty(trim($data['description'] ?? ''))) {
        $errors[] = "Course description is recommended for better user experience";
    }

    $allowedLevels = function_exists('getAllowedCourseLevels') ? getAllowedCourseLevels() : ['beginner', 'intermediate', 'advanced'];
    if (!in_array(($data['level'] ?? 'beginner'), $allowedLevels, true)) {
        $errors[] = "Invalid course level";
    }

    // SUBSCRIPTION SYSTEM DISABLED - Skip subscription level validation

    // Price validation if paid course
    if (isset($data['is_free']) && $data['is_free'] == 0) {
        $price = $data['price'] ?? 0;
        if (!is_numeric($price) || $price < 0) {
            $errors[] = "Valid price is required for paid courses";
        }
    }

    // Duration validation
    if (isset($data['duration_hours']) && $data['duration_hours'] > 0) {
        if (!is_numeric($data['duration_hours']) || $data['duration_hours'] < 0) {
            $errors[] = "Duration must be a positive number";
        }
    }

    // Enhanced HTML content validation from old app
    if (isset($data['html_content']) && !empty($data['html_content'])) {
        // Basic HTML validation - check for common HTML tags
        $html_content = $data['html_content'];
        if (strlen($html_content) > 500000) { // 500KB limit
            $errors[] = "HTML content is too large (max 500KB)";
        }

        // Enhanced security checks from old app
        $critical_dangerous_patterns = [
            '/vbscript:/i',  // VBScript is extremely dangerous
            '/data:text\/html/i',  // Data URLs can be dangerous
            '/<iframe[^>]*src\s*=\s*["\'][^"\']*javascript:/i',  // JavaScript in iframes
            '/<meta[^>]*http-equiv\s*=\s*["\']refresh/i',  // Meta refresh can be abused
            '/<object[^>]*>/i',  // Object/embed tags can be dangerous
            '/<embed[^>]*>/i',   // Embed tags can be dangerous
        ];

        // Allow basic JavaScript for educational interactions
        $warnings_only_patterns = [
            '/<script[^>]*>/i',  // Script tags (allowed for trusted admins)
            '/javascript:/i',    // JavaScript URLs (allowed for trusted admins)
            '/on\w+\s*=\s*["\']/i',  // Event handlers (allowed for trusted admins)
        ];

        // Check critical dangerous patterns (will cause error)
        foreach ($critical_dangerous_patterns as $pattern) {
            if (preg_match($pattern, $html_content)) {
                $errors[] = "HTML content contains extremely dangerous code that is not allowed. Please remove: " . substr($pattern, 1, -2);
                break;
            }
        }

        // Check for potentially risky patterns (warnings only for educational platform)
        $risky_found = false;
        foreach ($warnings_only_patterns as $pattern) {
            if (preg_match($pattern, $html_content)) {
                $risky_found = true;
                break;
            }
        }

        // Only show warning if no critical errors found
        if ($risky_found && empty($errors)) {
            // For educational platform, allow JavaScript but log it
            error_log("HTML content contains JavaScript/event handlers - allowed for educational content by admin: " . ($data['title'] ?? 'Unknown course'));
        }
    }

    return $errors;
}

/**
 * Sanitize course data
 */
function sanitizeCourseData($data)
{
    return [
        'title' => trim($data['title'] ?? ''),
        'description' => trim($data['description'] ?? ''),
        'directory_name' => trim($data['directory_name'] ?? ''),
        'category_id' => (int) ($data['category_id'] ?? 0),
        'category' => trim($data['category'] ?? ''),
        'subscription_level' => 'all', // SUBSCRIPTION SYSTEM DISABLED
        'is_free' => ((int) ($data['is_free'] ?? 1)) === 1 ? 1 : 0,
        'level' => $data['level'] ?? 'beginner',
        'duration_hours' => (int) ($data['duration_hours'] ?? 0),
        'price' => (float) ($data['price'] ?? 0.00),
        'html_content' => trim($data['html_content'] ?? '')
    ];
}

/**
 * Create course index file with HTML content
 */
function createCourseIndexFileWithContent($course_title, $course_description, $course_id, $directory_name, $html_content = '')
{
    if (!function_exists('validateDirectoryName') || !validateDirectoryName($directory_name)) {
        error_log('createCourseIndexFileWithContent blocked unsafe directory name');
        return false;
    }

    $coursesRoot = realpath(__DIR__ . '/../../courses');
    if ($coursesRoot === false || !is_dir($coursesRoot)) {
        error_log('createCourseIndexFileWithContent: courses root missing');
        return false;
    }

    $course_dir = $coursesRoot . DIRECTORY_SEPARATOR . $directory_name;

    // Create directory if it doesn't exist
    if (!is_dir($course_dir)) {
        if (!@mkdir($course_dir, 0755, true) && !is_dir($course_dir)) {
            error_log('createCourseIndexFileWithContent: failed to create dir ' . $course_dir);
            return false;
        }
    }

    $courseDirReal = realpath($course_dir);
    $rootNorm = rtrim(str_replace('\\', '/', $coursesRoot), '/');
    $dirNorm = $courseDirReal ? str_replace('\\', '/', $courseDirReal) : '';
    if ($courseDirReal === false || ($dirNorm !== $rootNorm && strpos($dirNorm, $rootNorm . '/') !== 0)) {
        error_log('createCourseIndexFileWithContent: path escape blocked');
        return false;
    }

    // Sanitize user HTML before embedding into the course file.
    $sanitizedHtmlContent = sanitizeCourseHtmlContent($html_content);

    // Generate course HTML
    $courseHtml = generateCourseHtml($course_title, $course_description, $course_id, $directory_name, $sanitizedHtmlContent);

    // Write to index.php
    $filePath = $courseDirReal . DIRECTORY_SEPARATOR . 'index.php';
    if (file_put_contents($filePath, $courseHtml, LOCK_EX) !== false) {
        @chmod($filePath, 0644);
        error_log("Course file created successfully: {$filePath}");
        return true;
    }

    error_log("Failed to create course file: {$filePath}");
    return false;
}

/**
 * Generate course HTML content with enhanced security and functionality
 */
function generateCourseHtml($title, $description, $course_id, $directory_name, $html_content = '')
{
    // If no custom HTML provided, use default template
    if (empty($html_content)) {
        $html_content = '
        <div class="prose max-w-none">
            <h2>Welcome to the Course!</h2>
            <p class="text-lg text-gray-700 mb-4">This course is ready for content. You can edit this content from the admin panel.</p>

            <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-info-circle text-blue-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-blue-700">
                            Course content can be customized by editing the HTML from the admin dashboard.
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                <div class="bg-white p-6 rounded-lg shadow-sm border">
                    <h3 class="text-lg font-semibold mb-3">Course Objectives</h3>
                    <ul class="space-y-2 text-gray-600">
                        <li>• Learn fundamental concepts</li>
                        <li>• Practice with real examples</li>
                        <li>• Apply knowledge in projects</li>
                    </ul>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm border">
                    <h3 class="text-lg font-semibold mb-3">Prerequisites</h3>
                    <ul class="space-y-2 text-gray-600">
                        <li>• Basic understanding required</li>
                        <li>• Access to computer/internet</li>
                        <li>• Willingness to learn</li>
                    </ul>
                </div>
            </div>
        </div>';
    }

    // Export dynamics safely into PHP source (prevents quote/escape breakout).
    $titleExport = var_export((string) $title, true);
    $descExport = var_export((string) $description, true);
    $htmlExport = var_export((string) $html_content, true);
    $courseIdInt = (int) $course_id;

    return "<?php
require_once __DIR__ . '/../../includes/course_auth.php';
\$_courseTitle = {$titleExport};
\$_courseDescription = {$descExport};
\$_courseHtml = {$htmlExport};
\$_courseId = {$courseIdInt};
?>
<!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <meta name=\"csrf-token\" content=\"<?php echo isset(\$_SESSION['csrf_token']) ? htmlspecialchars((string) \$_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') : ''; ?>\">
    <meta name=\"course-id\" content=\"<?php echo (int) \$_courseId; ?>\">
    <title><?php echo htmlspecialchars((string) \$_courseTitle, ENT_QUOTES, 'UTF-8'); ?> - <?php echo htmlspecialchars(function_exists('getAppBrandName') ? getAppBrandName() : 'EM Edu Platform', ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel=\"stylesheet\" href=\"../../assets/vendor/fontawesome/css/all.min.css\">
    <link rel=\"stylesheet\" href=\"../../assets/css/site-fonts.css\">
    <link rel=\"stylesheet\" href=\"../../assets/css/dark-mode.css\" data-edu-dark-mode=\"1\">
    <script>
    (function () {
        const safeGet = (key) => {
            try {
                return localStorage.getItem(key);
            } catch (e) {
                return null;
            }
        };

        const safeSet = (key, value) => {
            try {
                localStorage.setItem(key, value);
            } catch (e) {
            }
        };

        const html = document.documentElement;

        const existing = safeGet('theme');
        if (!existing) {
            const legacy = safeGet('edu-platform-theme');
            if (legacy === 'dark' || legacy === 'light') {
                safeSet('theme', legacy);
            }
        }

        const resolveTheme = () => {
            const t = safeGet('theme');
            if (t === 'dark' || t === 'light') {
                return t;
            }
            return (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
        };

        window.__eduApplyTheme = function (theme, persist = true) {
            const next = (theme === 'dark' || theme === 'light') ? theme : resolveTheme();
            html.setAttribute('data-theme', next);
            if (next === 'dark') {
                html.classList.add('dark');
            } else {
                html.classList.remove('dark');
            }
            if (persist) {
                safeSet('theme', next);
            }
            try {
                window.dispatchEvent(new CustomEvent('themechange', { detail: { theme: next } }));
            } catch (e) {
            }
        };

        window.__eduApplyTheme(resolveTheme(), false);
    })();
    </script>
    <script src=\"../../assets/vendor/tailwind/tailwind-browser-3.4.17.min.js\"></script>
    <style>
        body { font-family: Inter, sans-serif; margin: 0; padding: 0; background: var(--bg-primary); color: var(--text-primary); }
        .course-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .course-content { max-width: 1200px; margin: 0 auto; padding: 2rem; }
        .progress-bar { width: 100%; height: 4px; background: var(--bg-tertiary); border-radius: 2px; overflow: hidden; margin-bottom: 1rem; }
        .progress-fill { height: 100%; background: linear-gradient(90deg, #3b82f6 0%, #1d4ed8 100%); transition: width 0.3s ease; }
        .complete-btn { background: #10b981; transition: all 0.3s ease; }
        .complete-btn:hover { background: #059669; transform: translateY(-1px); }
        .complete-btn:disabled { background: #6b7280; transform: none; cursor: not-allowed; }
        .prose img { max-width: 100%; height: auto; border-radius: 8px; }
        .prose h1, .prose h2, .prose h3 { color: var(--text-primary); margin-top: 2rem; margin-bottom: 1rem; }
        .prose p { line-height: 1.7; color: var(--text-secondary); margin-bottom: 1rem; }
        .prose ul, .prose ol { margin-bottom: 1rem; padding-right: 2rem; }
        .prose li { margin-bottom: 0.5rem; }
        .prose code { background: var(--bg-tertiary); padding: 0.25rem 0.5rem; border-radius: 4px; font-family: 'Courier New', monospace; }
        .prose pre { background: #0f172a; color: #e2e8f0; padding: 1rem; border-radius: 8px; overflow-x: auto; margin: 1rem 0; }
        .home-btn { position: fixed; bottom: 20px; right: 20px; background-color: #1d4ed8; color: white; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.25); transition: all 0.3s ease; text-decoration: none; z-index: 2000; }
        .home-btn:hover { transform: scale(1.08); box-shadow: 0 6px 18px rgba(15, 23, 42, 0.35); }
        .author-box { position: fixed; bottom: 20px; left: 20px; background: rgba(255, 255, 255, 0.9); color: #1f2937; padding: 0.65rem 1rem; border-radius: 10px; box-shadow: 0 4px 14px rgba(15, 23, 42, 0.2); display: flex; align-items: center; gap: 0.75rem; font-size: 0.9rem; z-index: 2000; transition: all 0.3s ease; }
        .author-box:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(15, 23, 42, 0.25); }
        .author-box span { font-weight: 600; }
        .author-close-btn { background: none; border: none; font-size: 1.2rem; color: #475569; cursor: pointer; padding: 0; line-height: 1; }
        .theme-btn { position: fixed; bottom: 90px; right: 20px; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.25); transition: all 0.3s ease; text-decoration: none; z-index: 2000; border: 1px solid var(--border-color); background: var(--bg-secondary); color: var(--text-primary); cursor: pointer; }
        .theme-btn:hover { transform: scale(1.08); box-shadow: 0 6px 18px rgba(15, 23, 42, 0.35); }
        [data-theme=\"dark\"] .author-box { background: rgba(17, 24, 39, 0.92); color: var(--text-primary); }
        [data-theme=\"dark\"] .author-close-btn { color: var(--text-secondary); }
        [data-theme=\"dark\"] #courseCompletionModal .modal-content { background: var(--bg-secondary); }
        [data-theme=\"dark\"] #courseCompletionModal .modal-content h2 { color: var(--text-primary); }
        [data-theme=\"dark\"] #courseCompletionModal .modal-content p { color: var(--text-secondary); }
        [data-theme=\"dark\"] #courseCompletionModal .modal-actions button { background: var(--bg-tertiary); color: var(--text-primary); }
        #courseCompletionModal { position: fixed; inset: 0; background: rgba(15, 23, 42, 0.7); display: flex; align-items: center; justify-content: center; z-index: 3000; }
        #courseCompletionModal .modal-content { background: white; max-width: 480px; width: 90%; padding: 2.5rem; border-radius: 16px; text-align: center; box-shadow: 0 25px 50px -12px rgba(30, 64, 175, 0.35); animation: fadeIn 0.35s ease; }
        #courseCompletionModal .modal-content h2 { font-size: 1.75rem; color: #1e293b; margin-bottom: 0.75rem; }
        #courseCompletionModal .modal-content p { color: #475569; margin-bottom: 1.5rem; }
        #courseCompletionModal .modal-actions { display: flex; gap: 0.75rem; justify-content: center; flex-wrap: wrap; }
        #courseCompletionModal .modal-actions a, #courseCompletionModal .modal-actions button { padding: 0.75rem 1.5rem; border-radius: 999px; border: none; cursor: pointer; font-weight: 600; }
        #courseCompletionModal .modal-actions a { background: #2563eb; color: white; text-decoration: none; }
        #courseCompletionModal .modal-actions button { background: #e2e8f0; color: #1f2937; }
    </style>
</head>
<body>
    <!-- Course Header -->
    <div class=\"course-header\">
        <div class=\"max-w-6xl mx-auto px-4 py-8\">
            <div class=\"flex items-center justify-between\">
                <div class=\"flex-1\">
                    <h1 class=\"text-3xl md:text-4xl font-bold mb-2\"><?php echo htmlspecialchars((string) \$_courseTitle, ENT_QUOTES, 'UTF-8'); ?></h1>
                    <p class=\"text-lg opacity-90\"><?php echo htmlspecialchars((string) \$_courseDescription, ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
                <div class=\"hidden md:block\">
                    <i class=\"fas fa-graduation-cap text-6xl opacity-20\"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Bar -->
    <div class=\"max-w-6xl mx-auto px-4 mt-4\">
        <div class=\"progress-bar\">
            <div class=\"progress-fill\" id=\"progressFill\" style=\"width: 0%\"></div>
        </div>
    </div>

    <!-- Course Content -->
    <div class=\"course-content\">
        <?php echo \$_courseHtml; // pre-sanitized HTML ?>
    </div>

    <!-- Course Actions -->
    <div class=\"max-w-6xl mx-auto px-4 py-8 border-t\">
        <div class=\"flex flex-col sm:flex-row justify-between items-center gap-4\">
            <a href=\"../../student/courses.php\" class=\"inline-flex items-center px-6 py-3 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 transition duration-200\">
                <i class=\"fas fa-arrow-left mr-2\"></i> Back to Courses
            </a>

            <div class=\"flex gap-3\">
                <a href=\"../../forums/course_forum.php?course_id=<?php echo (int) \$_courseId; ?>\" class=\"inline-flex items-center px-6 py-3 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 transition duration-200\">
                    <i class=\"fas fa-comments mr-2\"></i> Discussion Forum
                </a>

                <?php if (isUserAdmin()): ?>
                <a href=\"../../admin/edit_html_course.php?id=<?php echo (int) \$_courseId; ?>\" class=\"inline-flex items-center px-6 py-3 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 transition duration-200\">
                    <i class=\"fas fa-edit mr-2\"></i> Edit Content
                </a>
                <?php endif; ?>

                <button id=\"completeBtn\" class=\"complete-btn text-white px-6 py-3 rounded-md font-medium shadow-sm\">
                    <i class=\"fas fa-check mr-2\"></i> Mark as Completed
                </button>
            </div>
        </div>
    </div>

    <div id=\"author-box\" class=\"author-box\">
        <span>Made by AAliMD 🇸🇦 – <?php echo htmlspecialchars(function_exists('getAppBrandName') ? getAppBrandName() : 'EM Edu Platform', ENT_QUOTES, 'UTF-8'); ?></span>
        <button type=\"button\" class=\"author-close-btn\" onclick=\"closeAuthorBox()\" aria-label=\"Hide credits\">&times;</button>
    </div>

    <button id=\"course-theme-toggle\" type=\"button\" class=\"theme-btn\" aria-label=\"Toggle theme\">
        <i class=\"fas fa-moon\"></i>
    </button>

    <a href=\"../../index.html\" class=\"home-btn\" title=\"Back to Home\">
        <i class=\"fas fa-home\"></i>
    </a>

    <script>
    (function () {
        const btn = document.getElementById('course-theme-toggle');
        if (!btn) return;

        const renderIcon = () => {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            btn.innerHTML = '<i class=\"fas fa-' + (isDark ? 'sun' : 'moon') + '\"></i>';
        };

        renderIcon();

        btn.addEventListener('click', function () {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            const next = isDark ? 'light' : 'dark';
            if (typeof window.__eduApplyTheme === 'function') {
                window.__eduApplyTheme(next, true);
            } else {
                document.documentElement.setAttribute('data-theme', next);
                if (next === 'dark')
                    document.documentElement.classList.add('dark');
                else
                    document.documentElement.classList.remove('dark');
                try {
                    localStorage.setItem('theme', next);
                } catch (e) {
                }
            }
            renderIcon();
        });

        window.addEventListener('themechange', renderIcon);
    })();

    // Set global course ID for JavaScript access
    window.COURSE_ID = <?php echo (int) \$_courseId; ?>;
    const CURRENT_COURSE_ID = <?php echo (int) \$_courseId; ?>;
    
    // Enhanced progress tracking
    let progress = 0;
    const progressFill = document.getElementById('progressFill');
    const courseId = <?php echo (int) \$_courseId; ?>;

    function updateProgress() {
        const scrollTop = window.pageYOffset;
        const docHeight = document.body.scrollHeight - window.innerHeight;
        const scrollPercent = Math.max(0, Math.min(100, (docHeight > 0 ? (scrollTop / docHeight) * 100 : 100)));

        progress = scrollPercent;
        progressFill.style.width = progress + '%';

        // Store progress in localStorage
        localStorage.setItem('course_progress_' + courseId, progress);
    }

    // Load saved progress
    const savedProgress = localStorage.getItem('course_progress_' + courseId);
    if (savedProgress) {
        progress = parseFloat(savedProgress);
        progressFill.style.width = progress + '%';
    }

    function showCompletionMessage() {
        if (document.getElementById('courseCompletionModal')) {
            return;
        }

        const modal = document.createElement('div');
        modal.id = 'courseCompletionModal';
        modal.innerHTML = '<div class=\"modal-content\">' +
            '<div class=\"text-green-500 text-5xl mb-4\">✓</div>' +
            '<h2>Course Completed!</h2>' +
            '<p>Your progress has been saved successfully.</p>' +
            '<div class=\"modal-actions\">' +
                '<a href=\"../../student/courses.php\"><i class=\"fas fa-book-open mr-2\"></i>My Courses</a>' +
                '<button type=\"button\" onclick=\"closeCompletionModal()\">Close</button>' +
            '</div>' +
        '</div>';
        document.body.appendChild(modal);
    }

    function closeCompletionModal() {
        const modal = document.getElementById('courseCompletionModal');
        if (modal) {
            modal.remove();
        }
    }

    function closeAuthorBox() {
        const box = document.getElementById('author-box');
        if (box) {
            box.style.display = 'none';
        }
    }

    // Standard course completion function (same as manually created courses)
    function handleCourseCompletion() {
        // Get course ID from a data attribute or meta tag
        let courseId = parseInt(document.querySelector('meta[name=\"course-id\"]')?.getAttribute('content') || '0');
        // Get CSRF token from meta tag
        const csrfToken = document.querySelector('meta[name=\"csrf-token\"]')?.getAttribute('content') || '';

        // Validate course ID
        if (!courseId) {
            alert('Course ID not found. Please refresh the page and try again.');
            return;
        }

        // Validate CSRF token
        if (!csrfToken) {
            alert('Security token not found. Please refresh the page and try again.');
            return;
        }

        // Create FormData object to send the completion data
        const formData = new FormData();
        formData.append('course_id', courseId);
        formData.append('csrf_token', csrfToken);

        // Show loading state
        const completionButtons = document.querySelectorAll('.complete-btn');
        completionButtons.forEach(button => {
            button.disabled = true;
            button.innerHTML = \'<i class=\"fas fa-spinner fa-spin\"></i> Completing...\';
        });

        // Send the data using fetch API
        fetch('../../student/mark_complete.php', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => {
            if (response.ok) {
                return response.json();
            }
            throw new Error('Network response was not ok.');
        })
        .then(data => {
            if (data.success) {
                // Show success message
                showSuccessMessage('Course completed successfully!');
                // Hide the completion button
                completionButtons.forEach(button => button.style.display = 'none');
            } else {
                throw new Error(data.message || 'Failed to complete course');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error: ' + error.message);
            // Re-enable buttons
            completionButtons.forEach(button => {
                button.disabled = false;
                button.innerHTML = \'<i class=\"fas fa-check\"></i> Mark as Complete\';
            });
        });
    }

    // Function to show success message
    function showSuccessMessage(message) {
        // Create success message element
        const successDiv = document.createElement('div');
        successDiv.className = 'success-message';
        successDiv.innerHTML = '<div style=\"position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: linear-gradient(135deg, #10b981, #059669); color: white; padding: 2rem 3rem; border-radius: 16px; box-shadow: 0 20px 40px rgba(0,0,0,0.3); z-index: 1003; text-align: center; max-width: 400px; width: 90%;\">' +
            '<div style=\"font-size: 4rem; margin-bottom: 1rem;\">✓</div>' +
            '<h2 style=\"margin-bottom: 1rem; font-size: 1.5rem;\">Course Completed!</h2>' +
            '<p style=\"margin-bottom: 1.5rem;\">' + message + '</p>' +
            '<a href=\"../../student/courses.php\" style=\"display: inline-block; background: linear-gradient(135deg, #ffffff, #f8fafc); color: #059669; padding: 0.875rem 2.5rem; border-radius: 12px; text-decoration: none; font-weight: 700; font-size: 0.95rem; border: 2px solid #10b981; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 4px 15px rgba(16, 185, 129, 0.2); text-transform: uppercase; letter-spacing: 0.5px;\">Back to Courses</a>' +
            '</div>' +
            '<div style=\"position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1002;\" onclick=\"this.parentNode.remove()\"></div>';
        document.body.appendChild(successDiv);
    }

    // Enhanced completion handling with better error handling
    document.getElementById('completeBtn').addEventListener('click', function() {
        if (this.disabled) return;

        if (confirm('Are you sure you want to mark this course as completed?')) {
            const btn = this;
            const originalText = btn.innerHTML;

            // Show loading state
            btn.innerHTML = '<i class=\"fas fa-spinner fa-spin mr-2\"></i> Processing...';
            btn.disabled = true;

            const formData = new FormData();
            formData.append('course_id', courseId);
            formData.append('action', 'complete');

            // Get CSRF token
            const csrfToken = document.querySelector('meta[name=\"csrf-token\"]')?.getAttribute('content') || '';
            formData.append('csrf_token', csrfToken);

            fetch('../../student/mark_complete.php', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    btn.innerHTML = '<i class=\"fas fa-check mr-2\"></i> Completed';
                    btn.style.backgroundColor = '#6b7280';
                    btn.disabled = true;
                    progress = 100;
                    progressFill.style.width = '100%';
                    localStorage.setItem('course_progress_' + courseId, '100');
                    showCompletionMessage();
                } else {
                    throw new Error(data.message || 'Unknown error occurred');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                btn.innerHTML = originalText;
                btn.disabled = false;

                const errorMsg = document.createElement('div');
                errorMsg.className = 'fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50';
                errorMsg.innerHTML = '<i class=\"fas fa-exclamation-triangle mr-2\"></i> Failed to mark course as completed. Please try again.';
                document.body.appendChild(errorMsg);

                setTimeout(() => {
                    errorMsg.remove();
                }, 5000);
            });
        }
    });

    // Initialize progress tracking
    setTimeout(updateProgress, 100);
    window.addEventListener('scroll', updateProgress);
    window.addEventListener('resize', updateProgress);

    // Enhanced copy protection with better handling
    const contentProtection = <?php echo json_encode(EnvLoader::get('CONTENT_PROTECTION', 'false') === 'true'); ?>;
    if (contentProtection) {
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey || e.metaKey) {
                switch(e.key) {
                    case 'c': case 'C': case 's': case 'S': case 'u': case 'U':
                    case 'a': case 'A': case 'p': case 'P': case 'x': case 'X':
                        e.preventDefault();
                        showCopyWarning();
                        break;
                }
            }
        });

        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
            showCopyWarning();
            return false;
        });

        function showCopyWarning() {
            const warning = document.createElement('div');
            warning.className = 'fixed top-4 right-4 bg-yellow-500 text-black px-6 py-3 rounded-lg shadow-lg z-50 max-w-sm';
            warning.innerHTML = '<i class=\"fas fa-exclamation-triangle mr-2\"></i> Copying content is disabled for educational integrity.';
            document.body.appendChild(warning);
            setTimeout(() => warning.remove(), 3000);
        }
    }
    </script>
</body>
</html>";
}

/**
 * Create course with all validations and error handling
 */
function createCourse($course_data)
{
    try {
        $db = getDB();

        // Validate data
        $errors = validateCourseData($course_data);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        // Start transaction
        $db->beginTransaction();

        // Sanitize data
        $data = sanitizeCourseData($course_data);
        $categoryRow = getCourseCategoryById($data['category_id']);
        if (!$categoryRow) {
            $db->rollBack();
            return ['success' => false, 'errors' => ['Invalid category selected']];
        }
        $data['category'] = $categoryRow['name'];

        // Check if course already exists (inside transaction to prevent race conditions)
        $stmt = $db->prepare("SELECT id FROM courses WHERE title = ? OR directory_name = ? FOR UPDATE");
        $stmt->execute([$data['title'], $data['directory_name']]);
        if ($stmt->fetchColumn() !== false) {
            $db->rollBack();
            return ['success' => false, 'errors' => ['A course with this title or directory name already exists']];
        }

        // Check if directory already exists on filesystem
        $courseDir = __DIR__ . '/../../courses/' . $data['directory_name'];
        if (file_exists($courseDir)) {
            $db->rollBack();
            return ['success' => false, 'errors' => ['Course directory already exists on filesystem']];
        }

        // Insert course
        $stmt = $db->prepare("
            INSERT INTO courses (
                title, description, instructor_id, category, category_id, level,
                duration_hours, price, currency, directory_name,
                subscription_level, is_free, is_active, created_at, updated_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'USD', ?, ?, ?, 1, NOW(), NOW())
        ");

        $result = $stmt->execute([
            $data['title'],
            $data['description'],
            $_SESSION['user_id'] ?? 1, // Default to admin user
            $data['category'],
            $data['category_id'],
            $data['level'],
            $data['duration_hours'],
            $data['price'],
            $data['directory_name'],
            $data['subscription_level'],
            $data['is_free']
        ]);

        if (!$result) {
            $db->rollBack();
            return ['success' => false, 'errors' => ['Failed to create course record']];
        }

        $course_id = $db->lastInsertId();

        // Create course directory and files with HTML content
        $html_content = $course_data['html_content'] ?? '';
        $directory_created = createCourseIndexFileWithContent(
            $data['title'],
            $data['description'],
            $course_id,
            $data['directory_name'],
            $html_content
        );

        if (!$directory_created) {
            // Rollback transaction if directory creation fails
            $db->rollBack();
            error_log("Error: Failed to create course directory for course ID: {$course_id}");
            return ['success' => false, 'errors' => ['Failed to create course directory and files. Please check permissions and try again.']];
        }

        // Commit transaction only if everything succeeded
        $db->commit();

        error_log("Course created successfully: {$data['title']} (ID: {$course_id})");

        return [
            'success' => true,
            'course_id' => $course_id,
            'message' => 'Course created successfully',
            'directory_created' => $directory_created
        ];

    } catch (Exception $e) {
        if (isset($db) && $db->inTransaction()) {
            $db->rollBack();
        }

        error_log("Error creating course: " . $e->getMessage());
        return ['success' => false, 'errors' => ['Database error occurred. Please try again.']];
    }
}

/**
 * Update course permissions based on subscription level
 * SUBSCRIPTION SYSTEM DISABLED - No permissions needed
 */
function updateCoursePermissions($course_id, $subscription_level)
{
    // SUBSCRIPTION SYSTEM DISABLED - No action needed
    return true;
}
?>
