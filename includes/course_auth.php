<?php
/**
 * Enhanced Course Authentication System
 * Provides secure access control for course content
 * Compatible with Hostinger shared hosting
 */

/**
 * Send authentication error with JSON support for AJAX
 * IMPORTANT: This function must be defined at the top because it's used in error handlers.
 */
if (!function_exists('sendCourseAuthError')) {
    function sendCourseAuthError($message, $code = 500)
    {
        // Check for AJAX
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            http_response_code($code);
            // Strip HTML tags for clean JSON message
            $cleanMessage = strip_tags($message);
            echo json_encode(['success' => false, 'message' => $cleanMessage]);
            exit;
        }

        // Standard HTML error
        http_response_code($code);
        die($message);
    }
}

// Include required dependencies with error handling FIRST
try {
    require_once __DIR__ . '/../bootstrap.php';
    require_once __DIR__ . '/base_path.php';
} catch (Exception $e) {
    error_log("Course auth: Failed to include required files: " . $e->getMessage());
    sendCourseAuthError("Configuration error. Please contact administrator.", 500);
}

// Enhanced error logging - only in development (now that EnvLoader is loaded)
if (EnvLoader::isDebug()) {
    error_log("Course auth started for: " . ($_SERVER['REQUEST_URI'] ?? 'unknown'));
}

// Only include subscription_functions.php if needed and if it doesn't create circular dependency
// Check if the functions we need are already available
if (!function_exists('isSubscriptionSystemEnabled')) {
    $subscriptionFile = __DIR__ . '/subscription_functions.php';
    if (file_exists($subscriptionFile)) {
        include_once $subscriptionFile;
        if (!function_exists('isSubscriptionSystemEnabled') && EnvLoader::isDebug()) {
            error_log("Course auth: subscription_functions.php loaded but isSubscriptionSystemEnabled() is still unavailable");
        }
    }
}

// Initialize session management with improved error handling
try {
    if (!SessionManager::initialize()) {
        if (EnvLoader::isDebug()) {
            error_log("Course auth: Session initialization failed");
        }
        // Continue without session if initialization fails
    } else {
        if (EnvLoader::isDebug()) {
            error_log("Course auth: Session initialized successfully");
        }
    }
} catch (Exception $e) {
    if (EnvLoader::isDebug()) {
        error_log("Course auth session initialization error: " . $e->getMessage());
    }
    // Continue without session if initialization fails
}

// Check maintenance mode (before login check)
if (function_exists('checkMaintenanceMode')) {
    checkMaintenanceMode();
}

// Check if user is logged in
if (!SessionManager::isLoggedIn()) {
    if (EnvLoader::isDebug()) {
        error_log("Course auth: User not logged in, redirecting to login");
    }

    // Prevent redirect loops by checking redirect depth
    if (isset($_GET['redirect_depth']) && (int) $_GET['redirect_depth'] > 3) {
        if (EnvLoader::isDebug()) {
            error_log("Course auth: Too many redirects detected, showing error page");
        }
        $basePath = rtrim(getBasePath(), '/');
        $loginUrl = $basePath . '/auth/login.php';
        sendCourseAuthError("Too many redirects. Please <a href='{$loginUrl}'>login directly</a>.", 500);
    }

    // Use dynamic base path for redirect to work with subdirectories
    $basePath = rtrim(getBasePath(), '/');
    $redirectUrl = $basePath . '/auth/login.php';

    // Prevent redirect loops by checking if we're already redirecting to login
    // and avoid nested redirect parameters
    $currentUri = $_SERVER['REQUEST_URI'] ?? '';
    if (strpos($currentUri, '/auth/login.php') === false) {
        // Add redirect parameter only if we're not already on the login page
        // and track redirect depth to prevent infinite loops
        $redirectDepth = isset($_GET['redirect_depth']) ? (int) $_GET['redirect_depth'] + 1 : 1;
        $redirectUrl .= '?redirect=' . urlencode($currentUri) . '&redirect_depth=' . $redirectDepth;
        // Check for AJAX first
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Session expired. Please login again.', 'redirect' => $redirectUrl]);
            exit;
        }

        // Check if headers have already been sent
        if (!headers_sent()) {
            header('Location: ' . $redirectUrl);
            exit;
        } else {
            if (EnvLoader::isDebug()) {
                error_log("Course auth: Headers already sent, cannot redirect");
            }
            sendCourseAuthError("Authentication error. Please <a href='" . $basePath . "/auth/login.php'>login</a> first.", 500);
        }
    }

}

// Generate CSRF token for forms (only if session is working)
if (SessionManager::isLoggedIn() && !isset($_SESSION['csrf_token'])) {
    if (function_exists('generateCSRFToken')) {
        generateCSRFToken();
    } else {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}

// Fallback function for subscription system check
if (!function_exists('isSubscriptionSystemEnabled')) {
    function isSubscriptionSystemEnabled()
    {
        $envSetting = class_exists('EnvLoader') ? EnvLoader::get('SUBSCRIPTION_SYSTEM_ENABLED', null) : null;
        if ($envSetting === 'true') {
            return true;
        }

        try {
            $db = getDB();
            if ($db) {
                $stmt = $db->prepare("SELECT setting_value FROM system_settings WHERE setting_key = ?");
                $stmt->execute(['subscription_system_enabled']);
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($result && ($result['setting_value'] ?? '') === 'true') {
                    return true;
                }
            }
        } catch (Exception $e) {
            error_log("Error checking subscription system status: " . $e->getMessage());
        }

        return $envSetting === 'true';
    }
}

// Get current course directory with improved error handling
$current_directory = '';
$course_id = null;
$course = null;
$has_access = false;

try {
    // Get current course directory with multiple fallback methods
    if (isset($_SERVER['SCRIPT_FILENAME'])) {
        $current_directory = basename(dirname($_SERVER['SCRIPT_FILENAME']));
    } else if (isset($_SERVER['SCRIPT_NAME'])) {
        $path_parts = explode('/', trim($_SERVER['SCRIPT_NAME'], '/'));
        if (count($path_parts) >= 2) {
            $current_directory = $path_parts[count($path_parts) - 2];
        }
    }

    if (EnvLoader::isDebug()) {
        error_log("Course auth: Current directory detected as: " . $current_directory);
    }

    if (empty($current_directory)) {
        throw new Exception('Could not determine current course directory');
    }

    $db = getDB();
    if (!$db) {
        throw new Exception('Database connection failed');
    }

    $user = SessionManager::getCurrentUser();

    if (!$user) {
        throw new Exception('User session invalid');
    }

    // Find course in database by directory name
    $stmt = $db->prepare("SELECT * FROM courses WHERE directory_name = ? AND is_active = 1 ORDER BY updated_at DESC, id DESC LIMIT 1");
    $stmt->execute([$current_directory]);
    $course = $stmt->fetch();

    if ($course) {
        $course_id = $course['id'];
        if (!defined('CURRENT_COURSE_ID')) {
            define('CURRENT_COURSE_ID', $course_id);
        }

        $userRole = (string) ($user['role'] ?? '');
        $hasSubscriptionAccess = false;
        $hasEnrollment = false;

        // Check access permissions
        if ($userRole === 'admin') {
            // Admins have access to all courses
            $has_access = true;
        } else {
            if ($userRole !== 'student') {
                $has_access = false;
            } else {
                if (function_exists('hasAccessToCourse')) {
                    $hasSubscriptionAccess = hasAccessToCourse($user['id'], $course_id);
                }

                $stmt = $db->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ? LIMIT 1");
                $stmt->execute([$user['id'], $course_id]);
                $hasEnrollment = (bool) $stmt->fetchColumn();

                $has_access = $hasSubscriptionAccess && $hasEnrollment;
            }
        }

        // Deny access if user doesn't have permission
        if (!$has_access) {
            // Log access attempt
            if (EnvLoader::isDebug()) {
                error_log("Unauthorized course access attempt: User {$user['id']} tried to access course {$course_id} ({$current_directory})");
            }

            $basePath = rtrim(getBasePath(), '/');

            if ($userRole !== 'student') {
                $redirectUrl = $basePath . '/student/courses.php?error=access_denied&course_id=' . (int) ($course['id'] ?? 0) . '&course=' . urlencode($course['title']);
            } elseif (!$hasSubscriptionAccess && function_exists('isSubscriptionSystemEnabled') && isSubscriptionSystemEnabled()) {
                // Redirect to subscription page when subscription access is missing.
                if (!empty($currentUri) && function_exists('sanitizeInternalRedirectTarget')) {
                    $sanitizedCurrentUri = sanitizeInternalRedirectTarget($currentUri);
                    if ($sanitizedCurrentUri !== null) {
                        $_SESSION['redirect_after_activation'] = $sanitizedCurrentUri;
                    }
                }
                $redirectUrl = $basePath . '/student/subscription.php?error=subscription_required&course_id=' . (int) ($course['id'] ?? 0) . '&course=' . urlencode($course['title']);
            } elseif (!$hasEnrollment) {
                // Subscription is valid but user must enroll first.
                $redirectUrl = $basePath . '/student/courses.php?error=enrollment_required&course_id=' . (int) ($course['id'] ?? 0) . '&course=' . urlencode($course['title']);
            } else {
                $redirectUrl = $basePath . '/student/courses.php?error=access_denied&course_id=' . (int) ($course['id'] ?? 0) . '&course=' . urlencode($course['title']);
            }

            // Check for AJAX first
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                header('Content-Type: application/json');
                http_response_code(403);
                echo json_encode(['success' => false, 'message' => 'Access denied.', 'redirect' => $redirectUrl]);
                exit;
            }

            // Check if headers have already been sent
            if (!headers_sent()) {
                header('Location: ' . $redirectUrl);
                exit;
            } else {
                if (EnvLoader::isDebug()) {
                    error_log("Course auth: Headers already sent, cannot redirect");
                }
                $basePath = rtrim(getBasePath(), '/');
                if (function_exists('isSubscriptionSystemEnabled') && isSubscriptionSystemEnabled()) {
                    sendCourseAuthError("Access denied to this course. A subscription is required. Please <a href='" . $basePath . "/student/subscription.php'>select a subscription plan</a>.", 403);
                } else {
                    sendCourseAuthError("Access denied to this course. Please <a href='" . $basePath . "/student/courses.php'>return to courses page</a>.", 403);
                }
            }
        }

        // Log successful access
        if (EnvLoader::isDebug()) {
            error_log("Course access granted: User {$user['id']} accessing course {$course_id} ({$current_directory})");
        }

    } else {
        // Course not found in database
        if (EnvLoader::isDebug()) {
            error_log("Course not found in database: {$current_directory}");
        }
        $basePath = rtrim(getBasePath(), '/');
        $redirectUrl = $basePath . '/student/courses.php?error=course_not_found';

        // Check for AJAX first
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Course not found.', 'redirect' => $redirectUrl]);
            exit;
        }

        // Check if headers have already been sent
        if (!headers_sent()) {
            header('Location: ' . $redirectUrl);
            exit;
        } else {
            if (EnvLoader::isDebug()) {
                error_log("Course auth: Headers already sent, cannot redirect to courses page");
            }
            $basePath = rtrim(getBasePath(), '/');
            sendCourseAuthError("Course not found. Please <a href='" . $basePath . "/student/courses.php'>return to courses page</a>.", 404);
        }
    }

} catch (Exception $e) {
    if (EnvLoader::isDebug()) {
        error_log("Course authentication error: " . $e->getMessage());
        error_log("Stack trace: " . $e->getTraceAsString());
    }

    // Check for AJAX first
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        sendCourseAuthError("Course access error: " . $e->getMessage(), 500);
    }

    // Check if headers have already been sent
    if (!headers_sent()) {
        // Instead of redirecting, show a more user-friendly error
        http_response_code(500);
        $basePath = rtrim(getBasePath(), '/');
        echo "<!DOCTYPE html>
        <html>
        <head>
            <title>Course Access Error</title>
            <style>
                body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
                .error { color: #d32f2f; background: #ffebee; padding: 20px; border-radius: 4px; margin: 20px; }
            </style>
        </head>
        <body>
            <h1>Course Access Error</h1>
            <div class='error'>
                <p>There was an error accessing this course. Please try again later.</p>
                <p><a href='" . $basePath . "/student/courses.php'>Return to Courses</a></p>
            </div>
        </body>
        </html>";
        exit;
    } else {
        if (EnvLoader::isDebug()) {
            error_log("Course auth: Headers already sent, cannot send error page");
        }
        die("Course access error. Please try again later.");
    }
}

/**
 * Helper function to check if user is admin
 * Only declare if not already declared in auth.php
 */
if (!function_exists('isUserAdmin')) {
    function isUserAdmin()
    {
        $user = SessionManager::getCurrentUser();
        return $user && $user['role'] === 'admin';
    }
}

/**
 * Helper function to get current course data
 */
function getCurrentCourse()
{
    global $course;
    return $course;
}

/**
 * Update course progress
 */
function updateCourseProgress($userId, $courseId, $progressPercentage = 100)
{
    try {
        $db = getDB();
        $progressPercentage = max(0, min(100, (int) $progressPercentage));

        // Check if enrollment exists
        $stmt = $db->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?");
        $stmt->execute([$userId, $courseId]);
        $enrollment = $stmt->fetch();

        if ($enrollment) {
            // Update enrollment progress
            if ($progressPercentage >= 100) {
                $completionStatus = 'completed';
            } elseif ($progressPercentage > 0) {
                $completionStatus = 'in_progress';
            } else {
                $completionStatus = 'not_started';
            }
            $stmt = $db->prepare("
                UPDATE enrollments
                SET progress_percentage = ?, completion_status = ?, last_accessed = NOW(), updated_at = NOW()
                WHERE student_id = ? AND course_id = ?
            ");
            $stmt->execute([$progressPercentage, $completionStatus, $userId, $courseId]);

            // Update or insert progress record
            // First, try to update existing record
            $stmt = $db->prepare("
                UPDATE progress
                SET status = ?,
                    completed = ?,
                    completion_date = CASE WHEN ? = 1 THEN COALESCE(completion_date, NOW()) ELSE completion_date END,
                    last_accessed = NOW(),
                    updated_at = NOW()
                WHERE enrollment_id = ?
            ");
            $isCompleted = $progressPercentage >= 100 ? 1 : 0;
            $stmt->execute([
                $completionStatus,
                $isCompleted,
                $isCompleted,
                $enrollment['id']
            ]);

            // Check if any rows were affected
            $rowsAffected = $stmt->rowCount();

            // If no rows were affected, insert a new record
            if ($rowsAffected == 0) {
                $stmt = $db->prepare("
                    INSERT INTO progress (
                        enrollment_id, student_id, course_id, status, completed, completion_date, last_accessed, created_at
                    )
                    VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())
                ");
                $stmt->execute([
                    $enrollment['id'],
                    $userId,
                    $courseId,
                    $completionStatus,
                    $isCompleted,
                    $isCompleted ? date('Y-m-d H:i:s') : null
                ]);
            }

            return true;
        }

    } catch (PDOException $e) {
        error_log("Error updating course progress: " . $e->getMessage());
    }

    return false;
}

// Set security headers early, before any potential output
if (!headers_sent()) {
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('X-XSS-Protection: 1; mode=block');
}

// Global variable to store current course ID
global $CURRENT_COURSE_ID;
$CURRENT_COURSE_ID = $course_id;

/**
 * Check if user has access to a course
 */
function checkCourseAccess($courseId, $userId = null)
{
    if (!$userId) {
        $user = SessionManager::getCurrentUser();
        if (!$user)
            return false;
        $userId = $user['id'];
    }

    $courseId = (int) $courseId;
    $userId = (int) $userId;
    if ($courseId <= 0 || $userId <= 0) {
        return false;
    }

    try {
        $db = getDB();

        if (function_exists('hasAccessToCourse') && !hasAccessToCourse($userId, $courseId)) {
            return false;
        }

        // Check if user is enrolled in the course
        $stmt = $db->prepare("
            SELECT e.id, e.completion_status, c.is_active
            FROM enrollments e
            JOIN courses c ON e.course_id = c.id
            WHERE e.student_id = ? AND e.course_id = ?
        ");
        $stmt->execute([$userId, $courseId]);
        $enrollment = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$enrollment) {
            return false; // Not enrolled
        }

        if (!$enrollment['is_active']) {
            return false; // Course not active
        }

        // Store current course ID globally
        global $CURRENT_COURSE_ID;
        $CURRENT_COURSE_ID = $courseId;

        return true;

    } catch (Exception $e) {
        error_log("Course access check failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Get current course ID
 */
function getCurrentCourseId()
{
    global $CURRENT_COURSE_ID;
    return $CURRENT_COURSE_ID;
}

/**
 * Require course access or redirect
 */
function requireCourseAccess($courseId, $userId = null)
{
    if (!checkCourseAccess($courseId, $userId)) {
        // Log unauthorized access attempt
        require_once 'audit_log.php';
        $user = SessionManager::getCurrentUser();
        AuditLog::log('course', 'unauthorized_access_attempt', $user ? $user['id'] : null, 'courses', $courseId, [
            'course_id' => $courseId,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null
        ]);

        // Redirect to courses page with error
        $_SESSION['error_message'] = 'You do not have access to this course. Please enroll first.';
        $basePath = rtrim(getBasePath(), '/');
        header('Location: ' . $basePath . '/student/courses.php');
        exit;
    }
}

/**
 * Check if user can access course content
 */
function canAccessCourseContent($courseId, $contentId = null, $userId = null)
{
    if (!checkCourseAccess($courseId, $userId)) {
        return false;
    }

    if (!$contentId) {
        return true; // Can access course overview
    }

    // Additional content-specific checks can be added here
    // For now, enrolled users can access all content
    return true;
}

/**
 * Get user's enrolled courses
 */
function getUserEnrolledCourses($userId = null, $status = null)
{
    if (!$userId) {
        $user = SessionManager::getCurrentUser();
        if (!$user)
            return [];
        $userId = $user['id'];
    }

    try {
        $db = getDB();

        $query = "
            SELECT c.id, c.title, c.description, c.directory_name, e.enrollment_date, e.completion_status, e.completion_date
            FROM enrollments e
            JOIN courses c ON e.course_id = c.id
            WHERE e.student_id = ? AND c.is_active = 1
        ";

        $params = [$userId];

        if ($status) {
            $query .= " AND e.completion_status = ?";
            $params[] = $status;
        }

        $query .= " ORDER BY e.enrollment_date DESC";

        $stmt = $db->prepare($query);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (Exception $e) {
        error_log("Failed to get enrolled courses: " . $e->getMessage());
        return [];
    }
}

/**
 * Check if user has completed a course
 */
function hasCompletedCourse($courseId, $userId = null)
{
    if (!$userId) {
        $user = SessionManager::getCurrentUser();
        if (!$user)
            return false;
        $userId = $user['id'];
    }

    try {
        $db = getDB();

        $stmt = $db->prepare("
            SELECT 1
            FROM enrollments
            WHERE student_id = ? AND course_id = ? AND completion_status = 'completed'
            LIMIT 1
        ");
        $stmt->execute([$userId, $courseId]);

        return $stmt->fetchColumn() !== false;

    } catch (Exception $e) {
        error_log("Failed to check course completion: " . $e->getMessage());
        return false;
    }
}

/**
 * Get course progress for user
 */
function getCourseProgress($courseId, $userId = null)
{
    if (!$userId) {
        $user = SessionManager::getCurrentUser();
        if (!$user)
            return null;
        $userId = $user['id'];
    }

    try {
        $db = getDB();

        $stmt = $db->prepare("
            SELECT e.*, p.status as progress_status, p.completion_date, p.last_accessed
            FROM enrollments e
            LEFT JOIN progress p ON e.id = p.enrollment_id
            WHERE e.student_id = ? AND e.course_id = ?
            ORDER BY p.last_accessed DESC
            LIMIT 1
        ");
        $stmt->execute([$userId, $courseId]);

        return $stmt->fetch(PDO::FETCH_ASSOC);

    } catch (Exception $e) {
        error_log("Failed to get course progress: " . $e->getMessage());
        return null;
    }
}

/**
 * Verify course ownership (for instructors)
 */
function verifyCourseOwnership($courseId, $userId = null)
{
    if (!$userId) {
        $user = SessionManager::getCurrentUser();
        if (!$user)
            return false;
        $userId = $user['id'];
    }

    try {
        $db = getDB();

        $stmt = $db->prepare("
            SELECT id FROM courses
            WHERE id = ? AND instructor_id = ?
        ");
        $stmt->execute([$courseId, $userId]);

        return $stmt->fetchColumn() !== false;

    } catch (Exception $e) {
        error_log("Failed to verify course ownership: " . $e->getMessage());
        return false;
    }
}

/**
 * Get course enrollment statistics
 */
function getCourseEnrollmentStats($courseId)
{
    try {
        $db = getDB();

        $stmt = $db->prepare("
            SELECT
                COUNT(*) as total_enrollments,
                SUM(CASE WHEN completion_status = 'completed' THEN 1 ELSE 0 END) as completed_count,
                SUM(CASE WHEN completion_status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_count,
                AVG(CASE WHEN completion_date IS NOT NULL THEN DATEDIFF(completion_date, enrollment_date) ELSE NULL END) as avg_completion_days
            FROM enrollments
            WHERE course_id = ?
        ");
        $stmt->execute([$courseId]);

        $stats = $stmt->fetch(PDO::FETCH_ASSOC);

        // Calculate completion rate
        $stats['completion_rate'] = $stats['total_enrollments'] > 0
            ? round(($stats['completed_count'] / $stats['total_enrollments']) * 100, 1)
            : 0;

        return $stats;

    } catch (Exception $e) {
        error_log("Failed to get course enrollment stats: " . $e->getMessage());
        return [
            'total_enrollments' => 0,
            'completed_count' => 0,
            'in_progress_count' => 0,
            'completion_rate' => 0,
            'avg_completion_days' => 0
        ];
    }
}

/**
 * Get the base path for redirects
 */
if (!function_exists('getBasePath')) {
    function getBasePath()
    {
        $scriptPath = function_exists('getNormalizedScriptName')
            ? getNormalizedScriptName()
            : ($_SERVER['SCRIPT_NAME'] ?? '');

        // Handle edge cases
        if (empty($scriptPath) || $scriptPath === '/') {
            return '';
        }

        // Remove the courses directory part and everything after it to get to the root
        // This handles paths like /Edu/courses/AbdominalPain/index.php
        $basePath = preg_replace('#/courses/.*$#', '', $scriptPath);

        // Make sure we don't end with a slash unless it's the root
        if ($basePath !== '') {
            $basePath = rtrim($basePath, '/');
        }

        return $basePath;
    }
}

// User has access
if (!defined('COURSE_ACCESS_GRANTED')) {
    define('COURSE_ACCESS_GRANTED', true);
}
