<?php
/**
 * Instructor Course Management
 * Secure course creation and management for instructors
 */

require_once __DIR__ . '/validation.php';
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/subscription_functions.php';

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

            $stmt = self::$db->prepare("
                INSERT INTO courses (
                    title, description, instructor_id, category, category_id, level,
                    duration_hours, directory_name, subscription_level, is_active, created_at, updated_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'all', 1, NOW(), NOW())
            ");

            $stmt->execute([
                sanitizeString($title),
                sanitizeString($description),
                $instructorId,
                sanitizeString($categoryRow['name']),
                (int) $categoryRow['id'],
                $level,
                $duration,
                $directoryName
            ]);

            $courseId = self::$db->lastInsertId();

            // Check if directory already exists on filesystem (inside transaction)
            $coursePath = __DIR__ . '/../courses/' . $directoryName;
            if (file_exists($coursePath)) {
                self::$db->rollBack();
                throw new Exception('Course directory already exists on filesystem. Please try again.');
            }

            // Create course directory and basic file
            $directoryCreated = self::createCourseDirectory($coursePath);
            
            if (!$directoryCreated) {
                self::$db->rollBack();
                throw new Exception('Failed to create course directory. Please try again.');
            }
            
            // Create basic course file with default content
            $defaultContent = '<div class="course-content"><h2>Welcome to ' . htmlspecialchars($title) . '</h2><p>' . htmlspecialchars($description) . '</p><p>Course content will be added here.</p></div>';
            if (!self::createCourseFile($coursePath, $defaultContent, $title, $courseId)) {
                self::$db->rollBack();
                throw new Exception('Failed to create course file. Please try again.');
            }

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

            // Insert course record
            $stmt = self::$db->prepare("
                INSERT INTO courses (
                    title, description, instructor_id, category, category_id, level,
                    duration_hours, directory_name, subscription_level, is_active, created_at, updated_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'all', 1, NOW(), NOW())
            ");

            $stmt->execute([
                sanitizeString($title),
                sanitizeString($description),
                $instructorId,
                sanitizeString($categoryRow['name']),
                (int) $categoryRow['id'],
                $level,
                1, // Default 1 hour for HTML courses
                $directoryName
            ]);

            $courseId = self::$db->lastInsertId();

            // Check if directory already exists on filesystem (inside transaction)
            $coursePath = __DIR__ . '/../courses/' . $directoryName;
            if (file_exists($coursePath)) {
                self::$db->rollBack();
                throw new Exception('Course directory already exists on filesystem. Please try again.');
            }

            // Create course directory and file
            if (!self::createCourseDirectory($coursePath)) {
                self::$db->rollBack();
                throw new Exception('Failed to create course directory');
            }

            if (!self::createCourseFile($coursePath, $sanitizedHtml, $title, $courseId)) {
                self::$db->rollBack();
                throw new Exception('Failed to create course file');
            }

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
        // Use proper HTML sanitization library approach
        // For now, implement basic but secure sanitization

        // Remove PHP code blocks completely
        $html = preg_replace('/<\?.*?\?>/s', '', $html);

        // Remove script tags and their contents
        $html = preg_replace('/<script[^>]*>.*?<\/script>/is', '', $html);

        // Remove javascript: protocols
        $html = preg_replace('/javascript:[^"\'>\s]*/i', '#', $html);

        // Remove event handlers
        $html = preg_replace('/\s+on\w+="[^"]*"/i', '', $html);
        $html = preg_replace('/\s+on\w+=\'[^\'\']*\'/i', '', $html);

        // Remove iframes, objects, embeds
        $html = preg_replace('/<iframe[^>]*>.*?<\/iframe>/is', '', $html);
        $html = preg_replace('/<object[^>]*>.*?<\/object>/is', '', $html);
        $html = preg_replace('/<embed[^>]*>.*?<\/embed>/is', '', $html);

        // Allow only safe HTML tags
        $allowedTags = '<p><br><strong><b><em><i><u><h1><h2><h3><h4><h5><h6><ul><ol><li><blockquote><code><pre><table><thead><tbody><tr><th><td><a><img><div><span><hr>';

        return strip_tags($html, $allowedTags);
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
        $filePath = $coursePath . '/index.php';

        // Generate secure course template
        $courseTemplate = self::generateCourseTemplate($content, $title, $courseId);

        try {
            if (file_put_contents($filePath, $courseTemplate) === false) {
                error_log("Failed to write course file: $filePath");
                return false;
            }
            return true;
        } catch (Exception $e) {
            error_log("Error writing course file $filePath: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Generate secure course template
     */
    private static function generateCourseTemplate($content, $title, $courseId) {
        return "<?php
// Secure course content with authentication
require_once '../../includes/course_auth.php';

// Set content type
header('Content-Type: text/html; charset=utf-8');
?><!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <meta name=\"csrf-token\" content=\"<?php echo isset(\$_SESSION['csrf_token']) ? htmlspecialchars(\$_SESSION['csrf_token']) : ''; ?>\">
    <meta name=\"course-id\" content=\"{$courseId}\">
    <title><?php echo htmlspecialchars('{$title}', ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel=\"stylesheet\" href=\"../../assets/course_template.css\">
    <script src=\"../../assets/course_template.js\"></script>
</head>
<body>
    <div class=\"course-header\">
        <h1><?php echo htmlspecialchars('{$title}', ENT_QUOTES, 'UTF-8'); ?></h1>
        <div class=\"course-actions\">
            <a href=\"../../student/courses.php\" class=\"btn btn-secondary\">← Back to Courses</a>
            <button class=\"btn btn-primary\" onclick=\"handleCourseCompletion()\">Mark as Complete</button>
        </div>
    </div>

    <div class=\"course-content\">
        {$content}
    </div>

    <script>
        // Set global course ID for JavaScript access
        window.COURSE_ID = {$courseId};
        const CURRENT_COURSE_ID = {$courseId};
        
        // Use standardized completion function if available
        if (typeof handleCourseCompletion === 'undefined') {
            window.handleCourseCompletion = function() {
                if (typeof markCourseComplete === 'function') {
                    markCourseComplete({$courseId});
                } else {
                    alert('Course completion function not available. Please refresh the page.');
                }
            };
        }
    </script>
</body>
</html>";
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
            // Update course record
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
                1, // Default 1 hour for HTML courses
                $isActive,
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

            // Update course file
            $coursePath = __DIR__ . '/../courses/' . $course['directory_name'];
            if (file_exists($coursePath)) {
                if (!self::createCourseFile($coursePath, $sanitizedHtml, $title, $courseId)) {
                    throw new Exception('Failed to update course file');
                }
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
