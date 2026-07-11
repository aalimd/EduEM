<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Instructor Course Management
 * Secure course creation and management for instructors
 */

require_once __DIR__ . '/validation.php';
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/subscription_functions.php';
require_once __DIR__ . '/html_sanitizer.php';

class InstructorCourseManager {
    private static $db = null;

    /**
     * Initialize database connection
     */
    private static function initDB() {
        if (self::$db === null) {
            self::$db = getDB();
        }
    }

    private static function getCategoryById($categoryId) {
        self::initDB();
        $stmt = self::$db->prepare("SELECT id, name FROM categories WHERE id = ? AND is_active = 1");
        $stmt->execute([$categoryId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    private static function getAllowedLevels() {
        return function_exists('getAllowedCourseLevels') ? getAllowedCourseLevels() : ['beginner', 'intermediate', 'advanced'];
    }

    /**
     * Generate safe directory name from title
     */
    public static function generateDirectoryName($title) {
        // Standardize directory name: allow letters, numbers, hyphens, and underscores
        // Remove special characters, replace spaces with hyphens, convert to valid format
        $directory = trim($title);
        // Replace spaces with hyphens
        $directory = preg_replace('/\s+/', '-', $directory);
        // Remove any characters that aren't alphanumeric, hyphens, or underscores
        $directory = preg_replace('/[^a-zA-Z0-9_-]/', '', $directory);
        // Remove multiple consecutive hyphens/underscores
        $directory = preg_replace('/[-_]{2,}/', '-', $directory);
        // Remove leading/trailing hyphens and underscores
        $directory = trim($directory, '-_');
        // Convert to PascalCase-like format (capitalize first letter of each word)
        $parts = explode('-', $directory);
        $directory = '';
        foreach ($parts as $part) {
            if (!empty($part)) {
                $directory .= ucfirst(strtolower($part));
            }
        }

        // Ensure it's not empty and add uniqueness
        if (empty($directory)) {
            $directory = 'Course_' . time();
        }

        // Check if directory already exists in database and filesystem, make unique
        self::initDB();
        $original = $directory;
        $counter = 1;
        while (true) {
            // Check both database and filesystem
            $stmt = self::$db->prepare("SELECT id FROM courses WHERE directory_name = ?");
            $stmt->execute([$directory]);
            $existsInDb = $stmt->fetchColumn() !== false;
            $existsInFs = file_exists(__DIR__ . '/../courses/' . $directory);

            // If doesn't exist in either, we're good
            if (!$existsInDb && !$existsInFs) {
                break;
            }

            // Otherwise, try next variation
            $directory = $original . '_' . $counter;
            $counter++;

            // Safety limit to prevent infinite loop
            if ($counter > 1000) {
                $directory = $original . '_' . time();
                break;
            }
        }

        return $directory;
    }

    /**
     * Create basic course
     */
    public static function createBasicCourse($instructorId, $title, $description, $categoryId, $level, $duration) {
        self::initDB();

        // Validate inputs
        if (empty(trim($title))) {
            throw new Exception('Course title is required');
        }

        if (!in_array($level, self::getAllowedLevels(), true)) {
            throw new Exception('Invalid course level');
        }

        $categoryRow = self::getCategoryById((int) $categoryId);
        if (!$categoryRow) {
            throw new Exception('Invalid category');
        }

        if ($duration < 1 || $duration > 100) {
            throw new Exception('Invalid duration (1-100 hours)');
        }

        $directoryName = self::generateDirectoryName($title);

        try {
            // Start transaction to ensure atomicity
            self::$db->beginTransaction();

            // Unique slug without requiring a filesystem folder.
            $baseDirectoryName = $directoryName;
            $suffix = 0;
            while (true) {
                $check = self::$db->prepare("SELECT id FROM courses WHERE directory_name = ? LIMIT 1");
                $check->execute([$directoryName]);
                if (!$check->fetch()) {
                    break;
                }
                $suffix++;
                $directoryName = $baseDirectoryName . $suffix;
            }

            $defaultContent = '<div class="course-content"><h2>Welcome to '
                . htmlspecialchars((string) $title, ENT_QUOTES, 'UTF-8')
                . '</h2><p>'
                . htmlspecialchars((string) $description, ENT_QUOTES, 'UTF-8')
                . '</p><p>Course content will be added here.</p></div>';
            $defaultContent = self::sanitizeCourseContent($defaultContent);

            // DB-first model (same as createHtmlCourse / admin HTML courses).
            $stmt = self::$db->prepare("
                INSERT INTO courses (
                    title, description, instructor_id, category, category_id, level,
                    duration_hours, directory_name, html_content, subscription_level, is_active, created_at, updated_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'all', 1, NOW(), NOW())
            ");

            $stmt->execute([
                sanitizeString($title),
                sanitizeString($description),
                $instructorId,
                sanitizeString($categoryRow['name']),
                (int) $categoryRow['id'],
                $level,
                $duration,
                $directoryName,
                $defaultContent
            ]);

            $courseId = self::$db->lastInsertId();

            // Commit transaction only if everything succeeded
            self::$db->commit();

            return [
                'course_id' => $courseId,
                'directory_name' => $directoryName
            ];

        } catch (PDOException $e) {
            if (self::$db->inTransaction()) {
                self::$db->rollBack();
            }
            error_log("Error creating basic course: " . $e->getMessage());
            throw new Exception('Failed to create course. Please try again.');
        } catch (Exception $e) {
            if (self::$db->inTransaction()) {
                self::$db->rollBack();
            }
            error_log("Error creating basic course: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Create HTML-based course
     */
    public static function createHtmlCourse($instructorId, $title, $description, $categoryId, $level, $htmlContent) {
        self::initDB();

        // Validate inputs
        if (empty(trim($title))) {
            throw new Exception('Course title is required');
        }

        if (empty(trim($htmlContent))) {
            throw new Exception('Course content is required');
        }

        if (!in_array($level, self::getAllowedLevels(), true)) {
            throw new Exception('Invalid course level');
        }

        $categoryRow = self::getCategoryById((int) $categoryId);
        if (!$categoryRow) {
            throw new Exception('Invalid category');
        }

        // Sanitize and validate HTML content
        $sanitizedHtml = self::sanitizeCourseContent($htmlContent);

        if (empty($sanitizedHtml)) {
            throw new Exception('Course content appears to be empty after sanitization');
        }

        $directoryName = self::generateDirectoryName($title);

        try {
            // Start transaction to ensure atomicity
            self::$db->beginTransaction();

            // Ensure unique directory_name (slug) without requiring a filesystem folder.
            $baseDirectoryName = $directoryName;
            $suffix = 0;
            while (true) {
                $check = self::$db->prepare("SELECT id FROM courses WHERE directory_name = ? LIMIT 1");
                $check->execute([$directoryName]);
                if (!$check->fetch()) {
                    break;
                }
                $suffix++;
                $directoryName = $baseDirectoryName . $suffix;
            }

            // DB-first model (matches admin/create_html_course.php):
            // store sanitized HTML in courses.html_content and serve via student/view_course.php.
            // Do not generate executable PHP under courses/ for CMS-created content.
            $stmt = self::$db->prepare("
                INSERT INTO courses (
                    title, description, instructor_id, category, category_id, level,
                    duration_hours, directory_name, html_content, subscription_level, is_active, created_at, updated_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'all', 1, NOW(), NOW())
            ");

            $stmt->execute([
                sanitizeString($title),
                sanitizeString($description),
                $instructorId,
                sanitizeString($categoryRow['name']),
                (int) $categoryRow['id'],
                $level,
                1, // Default 1 hour for HTML courses
                $directoryName,
                $sanitizedHtml
            ]);

            $courseId = self::$db->lastInsertId();

            // Commit transaction only if everything succeeded
            self::$db->commit();

            return [
                'course_id' => $courseId,
                'directory_name' => $directoryName
            ];

        } catch (PDOException $e) {
            if (self::$db->inTransaction()) {
                self::$db->rollBack();
            }
            error_log("Error creating HTML course: " . $e->getMessage());
            throw new Exception('Failed to create course. Please try again.');
        } catch (Exception $e) {
            if (self::$db->inTransaction()) {
                self::$db->rollBack();
            }
            error_log("Error creating HTML course: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Sanitize HTML course content
     * Uses a whitelist approach for security
     */
    private static function sanitizeCourseContent($html) {
        return sanitizeCourseHtmlContent($html);
    }

    /**
     * Create course directory with proper permissions
     */
    private static function createCourseDirectory($path) {
        if (file_exists($path)) {
            return false; // Directory already exists
        }

        try {
            if (!mkdir($path, 0755, true)) {
                error_log("Failed to create directory: $path");
                return false;
            }
            return true;
        } catch (Exception $e) {
            error_log("Error creating directory $path: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Create course PHP file with proper authentication wrapper
     */
    private static function createCourseFile($coursePath, $content, $title, $courseId) {
        $coursesRoot = realpath(__DIR__ . '/../courses');
        $coursePathReal = realpath($coursePath);
        if ($coursesRoot === false || $coursePathReal === false) {
            error_log('createCourseFile: invalid courses root or course path');
            return false;
        }
        $coursesRootNorm = rtrim(str_replace('\\', '/', $coursesRoot), '/');
        $coursePathNorm = str_replace('\\', '/', $coursePathReal);
        if ($coursePathNorm !== $coursesRootNorm && strpos($coursePathNorm, $coursesRootNorm . '/') !== 0) {
            error_log('createCourseFile: path escape blocked for ' . $coursePath);
            return false;
        }

        $filePath = $coursePathReal . DIRECTORY_SEPARATOR . 'index.php';

        // Generate secure course template
        $courseTemplate = self::generateCourseTemplate($content, $title, $courseId);

        try {
            if (file_put_contents($filePath, $courseTemplate, LOCK_EX) === false) {
                error_log("Failed to write course file: $filePath");
                return false;
            }
            @chmod($filePath, 0644);
            return true;
        } catch (Exception $e) {
            error_log("Error writing course file $filePath: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Generate secure course template.
     * CRITICAL: never interpolate user strings into PHP source with quotes —
     * use var_export so titles/content cannot break out into executable PHP.
     */
    private static function generateCourseTemplate($content, $title, $courseId) {
        $titleExport = var_export((string) $title, true);
        $contentExport = var_export((string) $content, true);
        $courseIdInt = (int) $courseId;

        return <<<PHP
<?php
// Secure course content with authentication (auto-generated; do not edit by hand)
require_once __DIR__ . '/../../includes/course_auth.php';

header('Content-Type: text/html; charset=utf-8');

\$_courseTitle = {$titleExport};
\$_courseHtml = {$contentExport};
\$_courseId = {$courseIdInt};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo isset(\$_SESSION['csrf_token']) ? htmlspecialchars((string) \$_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') : ''; ?>">
    <meta name="course-id" content="<?php echo (int) \$_courseId; ?>">
    <title><?php echo htmlspecialchars((string) \$_courseTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="stylesheet" href="../../assets/course_template.css">
    <script src="../../assets/course_template.js"></script>
</head>
<body>
    <div class="course-header">
        <h1><?php echo htmlspecialchars((string) \$_courseTitle, ENT_QUOTES, 'UTF-8'); ?></h1>
        <div class="course-actions">
            <a href="../../student/courses.php" class="btn btn-secondary">← Back to Courses</a>
            <button class="btn btn-primary" type="button" onclick="handleCourseCompletion()">Mark as Complete</button>
        </div>
    </div>

    <div class="course-content">
        <?php echo \$_courseHtml; // pre-sanitized HTML from sanitizeCourseHtmlContent() ?>
    </div>

    <script>
        window.COURSE_ID = <?php echo (int) \$_courseId; ?>;
        var CURRENT_COURSE_ID = <?php echo (int) \$_courseId; ?>;
        if (typeof handleCourseCompletion === 'undefined') {
            window.handleCourseCompletion = function () {
                if (typeof markCourseComplete === 'function') {
                    markCourseComplete(<?php echo (int) \$_courseId; ?>);
                } else {
                    alert('Course completion function not available. Please refresh the page.');
                }
            };
        }
    </script>
</body>
</html>
PHP;
    }

    /**
     * Get instructor's courses
     */
    public static function getInstructorCourses($instructorId) {
        self::initDB();

        try {
            $stmt = self::$db->prepare("
                SELECT id, title, description, category, category_id, level, duration_hours,
                       directory_name, is_active, created_at, updated_at
                FROM courses
                WHERE instructor_id = ?
                ORDER BY created_at DESC
            ");

            $stmt->execute([$instructorId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error fetching instructor courses: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Update basic course
     */
    public static function updateBasicCourse($courseId, $title, $description, $categoryId, $level, $duration, $isActive) {
        self::initDB();

        // Validate inputs
        if (empty(trim($title))) {
            throw new Exception('Course title is required');
        }

        if (!in_array($level, self::getAllowedLevels(), true)) {
            throw new Exception('Invalid course level');
        }

        $categoryRow = self::getCategoryById((int) $categoryId);
        if (!$categoryRow) {
            throw new Exception('Invalid category');
        }

        if ($duration < 1 || $duration > 100) {
            throw new Exception('Invalid duration (1-100 hours)');
        }

        // Note: Course ownership should be validated in the calling code

        try {
            $stmt = self::$db->prepare("
                UPDATE courses
                SET title = ?, description = ?, category = ?, category_id = ?, level = ?,
                    duration_hours = ?, is_active = ?, updated_at = NOW()
                WHERE id = ?
            ");

            $result = $stmt->execute([
                sanitizeString($title),
                sanitizeString($description),
                sanitizeString($categoryRow['name']),
                (int) $categoryRow['id'],
                $level,
                $duration,
                $isActive,
                $courseId
            ]);

            if (!$result) {
                throw new Exception('Failed to update course');
            }

            return ['course_id' => $courseId];

        } catch (PDOException $e) {
            error_log("Error updating basic course: " . $e->getMessage());
            throw new Exception('Failed to update course. Please try again.');
        }
    }

    /**
     * Update HTML-based course
     */
    public static function updateHtmlCourse($courseId, $title, $description, $categoryId, $level, $htmlContent, $isActive) {
        self::initDB();

        // Validate inputs
        if (empty(trim($title))) {
            throw new Exception('Course title is required');
        }

        if (empty(trim($htmlContent))) {
            throw new Exception('Course content is required');
        }

        if (!in_array($level, self::getAllowedLevels(), true)) {
            throw new Exception('Invalid course level');
        }

        $categoryRow = self::getCategoryById((int) $categoryId);
        if (!$categoryRow) {
            throw new Exception('Invalid category');
        }

        // Note: Course ownership should be validated in the calling code

        // Sanitize and validate HTML content
        $sanitizedHtml = self::sanitizeCourseContent($htmlContent);

        if (empty($sanitizedHtml)) {
            throw new Exception('Course content appears to be empty after sanitization');
        }

        try {
            // Update course record including html_content (source of truth for CMS courses)
            $stmt = self::$db->prepare("
                UPDATE courses
                SET title = ?, description = ?, category = ?, category_id = ?, level = ?,
                    duration_hours = ?, is_active = ?, html_content = ?, updated_at = NOW()
                WHERE id = ?
            ");

            $result = $stmt->execute([
                sanitizeString($title),
                sanitizeString($description),
                sanitizeString($categoryRow['name']),
                (int) $categoryRow['id'],
                $level,
                1, // Default 1 hour for HTML courses
                $isActive,
                $sanitizedHtml,
                $courseId
            ]);

            if (!$result) {
                throw new Exception('Failed to update course record');
            }

            // Get course directory name
            $stmt = self::$db->prepare("SELECT directory_name FROM courses WHERE id = ?");
            $stmt->execute([$courseId]);
            $course = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$course) {
                throw new Exception('Course not found after update');
            }

            // Optional legacy sync: if an old static course file exists, keep it aligned.
            $coursePath = __DIR__ . '/../courses/' . $course['directory_name'];
            if (is_dir($coursePath) && is_file($coursePath . '/index.php')) {
                self::createCourseFile($coursePath, $sanitizedHtml, $title, $courseId);
            }

            return ['course_id' => $courseId];

        } catch (PDOException $e) {
            error_log("Error updating HTML course: " . $e->getMessage());
            throw new Exception('Failed to update course. Please try again.');
        }
    }

    /**
     * Validate course ownership
     */
    public static function validateCourseOwnership($courseId, $instructorId) {
        self::initDB();

        try {
            $stmt = self::$db->prepare("
                SELECT id FROM courses
                WHERE id = ? AND instructor_id = ?
            ");

            $stmt->execute([$courseId, $instructorId]);
            return $stmt->fetchColumn() !== false;

        } catch (PDOException $e) {
            error_log("Error validating course ownership: " . $e->getMessage());
            return false;
        }
    }
}
