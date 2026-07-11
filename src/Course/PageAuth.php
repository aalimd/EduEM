<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Course;

/**
 * Include-time course page gate (login + resolve course by directory + access).
 * Behavioral parity with includes/course_auth.php bootstrap block.
 */
final class PageAuth
{
    public static function isAjaxRequest(): bool
    {
        $hdr = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';
        return is_string($hdr) && strtolower($hdr) === 'xmlhttprequest';
    }

    public static function basePath(): string
    {
        if (function_exists('getBasePath')) {
            return rtrim((string) getBasePath(), '/');
        }
        return '';
    }

    /**
     * Resolve course directory name from SCRIPT_FILENAME / SCRIPT_NAME.
     * When both args are null, falls back to $_SERVER. Explicit empty strings return ''.
     */
    public static function resolveDirectory(
        ?string $scriptFilename = null,
        ?string $scriptName = null
    ): string {
        $useServerFallback = $scriptFilename === null && $scriptName === null;

        if ($scriptFilename !== null && $scriptFilename !== '') {
            return basename(dirname($scriptFilename));
        }

        if ($scriptName !== null && $scriptName !== '') {
            $pathParts = explode('/', trim($scriptName, '/'));
            if (count($pathParts) >= 2) {
                return (string) $pathParts[count($pathParts) - 2];
            }
            return '';
        }

        if (!$useServerFallback) {
            return '';
        }

        // Runtime fallback
        $fromFile = (string) ($_SERVER['SCRIPT_FILENAME'] ?? '');
        if ($fromFile !== '') {
            return basename(dirname($fromFile));
        }

        $fromName = (string) ($_SERVER['SCRIPT_NAME'] ?? '');
        if ($fromName !== '') {
            $pathParts = explode('/', trim($fromName, '/'));
            if (count($pathParts) >= 2) {
                return (string) $pathParts[count($pathParts) - 2];
            }
        }

        return '';
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function loadActiveCourseByDirectory(\PDO $db, string $directory): ?array
    {
        $directory = trim($directory);
        if ($directory === '') {
            return null;
        }
        $stmt = $db->prepare(
            'SELECT * FROM courses WHERE directory_name = ? AND is_active = 1 ORDER BY updated_at DESC, id DESC LIMIT 1'
        );
        $stmt->execute([$directory]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return is_array($row) ? $row : null;
    }

    /**
     * Evaluate subscription + enrollment access for a course page.
     *
     * @param array<string, mixed> $user
     * @return array{
     *   has_access: bool,
     *   has_subscription_access: bool,
     *   has_enrollment: bool,
     *   role: string
     * }
     */
    public static function evaluateAccess(\PDO $db, array $user, int $courseId): array
    {
        $role = strtolower((string) ($user['role'] ?? ''));
        $userId = (int) ($user['id'] ?? 0);

        if ($role === 'admin') {
            return [
                'has_access' => true,
                'has_subscription_access' => true,
                'has_enrollment' => true,
                'role' => $role,
            ];
        }

        if ($role !== 'student' || $userId <= 0 || $courseId <= 0) {
            return [
                'has_access' => false,
                'has_subscription_access' => false,
                'has_enrollment' => false,
                'role' => $role,
            ];
        }

        $hasSubscriptionAccess = class_exists(Access::class)
            ? Access::hasAccess($userId, $courseId)
            : (function_exists('hasAccessToCourse') && hasAccessToCourse($userId, $courseId));

        $stmt = $db->prepare('SELECT id FROM enrollments WHERE student_id = ? AND course_id = ? LIMIT 1');
        $stmt->execute([$userId, $courseId]);
        $hasEnrollment = (bool) $stmt->fetchColumn();

        return [
            'has_access' => $hasSubscriptionAccess && $hasEnrollment,
            'has_subscription_access' => $hasSubscriptionAccess,
            'has_enrollment' => $hasEnrollment,
            'role' => $role,
        ];
    }

    /**
     * @param array<string, mixed> $course
     * @param array{
     *   has_access: bool,
     *   has_subscription_access: bool,
     *   has_enrollment: bool,
     *   role: string
     * } $access
     */
    public static function denyRedirectUrl(array $course, array $access, string $basePath = ''): string
    {
        $basePath = rtrim($basePath, '/');
        $courseId = (int) ($course['id'] ?? 0);
        $title = (string) ($course['title'] ?? '');
        $q = 'course_id=' . $courseId . '&course=' . urlencode($title);

        if (($access['role'] ?? '') !== 'student') {
            return $basePath . '/student/courses.php?error=access_denied&' . $q;
        }

        $subEnabled = class_exists(\EduBasic\Subscription\System::class)
            ? \EduBasic\Subscription\System::isEnabled()
            : (function_exists('isSubscriptionSystemEnabled') && isSubscriptionSystemEnabled());

        if (empty($access['has_subscription_access']) && $subEnabled) {
            return $basePath . '/student/subscription.php?error=subscription_required&' . $q;
        }

        if (empty($access['has_enrollment'])) {
            return $basePath . '/student/courses.php?error=enrollment_required&' . $q;
        }

        return $basePath . '/student/courses.php?error=access_denied&' . $q;
    }

    /**
     * Build login redirect URL with redirect_depth guard (legacy parity).
     */
    public static function loginRedirectUrl(string $currentUri = '', string $basePath = ''): string
    {
        $basePath = rtrim($basePath !== '' ? $basePath : self::basePath(), '/');
        $redirectUrl = $basePath . '/auth/login.php';
        if ($currentUri === '') {
            $currentUri = (string) ($_SERVER['REQUEST_URI'] ?? '');
        }
        if (str_contains($currentUri, '/auth/login.php')) {
            return $redirectUrl;
        }
        $redirectDepth = isset($_GET['redirect_depth']) ? (int) $_GET['redirect_depth'] + 1 : 1;
        return $redirectUrl . '?redirect=' . urlencode($currentUri) . '&redirect_depth=' . $redirectDepth;
    }

    /**
     * Full include-time gate. Sets globals $current_directory, $course_id, $course, $has_access.
     * May exit via redirect/error. Returns context when access granted.
     *
     * @return array{
     *   directory: string,
     *   course_id: int,
     *   course: array<string, mixed>,
     *   has_access: bool,
     *   user: array<string, mixed>
     * }
     */
    public static function bootstrapPage(): array
    {
        self::debugLog('Course auth started for: ' . ($_SERVER['REQUEST_URI'] ?? 'unknown'));

        // Subscription helpers (if not already loaded)
        if (!function_exists('isSubscriptionSystemEnabled') && !class_exists(\EduBasic\Subscription\System::class)) {
            $subscriptionFile = dirname(__DIR__, 2) . '/includes/subscription_functions.php';
            if (is_file($subscriptionFile)) {
                include_once $subscriptionFile;
            }
        }

        try {
            if (class_exists('SessionManager') && !\SessionManager::initialize()) {
                self::debugLog('Course auth: Session initialization failed');
            } else {
                self::debugLog('Course auth: Session initialized successfully');
            }
        } catch (\Throwable $e) {
            self::debugLog('Course auth session initialization error: ' . $e->getMessage());
        }

        if (class_exists(\EduBasic\Foundation\Maintenance::class)) {
            \EduBasic\Foundation\Maintenance::enforce();
        } elseif (function_exists('checkMaintenanceMode')) {
            checkMaintenanceMode();
        }

        if (!class_exists('SessionManager') || !\SessionManager::isLoggedIn()) {
            self::redirectToLogin();
        }

        if (class_exists('SessionManager') && \SessionManager::isLoggedIn() && !isset($_SESSION['csrf_token'])) {
            if (function_exists('generateCSRFToken')) {
                generateCSRFToken();
            } else {
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            }
        }

        $currentDirectory = self::resolveDirectory();
        self::debugLog('Course auth: Current directory detected as: ' . $currentDirectory);
        if ($currentDirectory === '') {
            throw new \RuntimeException('Could not determine current course directory');
        }

        $db = self::pdo();
        if ($db === null) {
            throw new \RuntimeException('Database connection failed');
        }

        $user = class_exists('SessionManager') ? \SessionManager::getCurrentUser() : null;
        if (!is_array($user) || (int) ($user['id'] ?? 0) <= 0) {
            throw new \RuntimeException('User session invalid');
        }

        $course = self::loadActiveCourseByDirectory($db, $currentDirectory);
        if ($course === null) {
            self::redirectCourseNotFound();
        }

        $courseId = (int) ($course['id'] ?? 0);
        if (!defined('CURRENT_COURSE_ID')) {
            define('CURRENT_COURSE_ID', $courseId);
        }

        $access = self::evaluateAccess($db, $user, $courseId);
        if (!$access['has_access']) {
            self::redirectAccessDenied($course, $access);
        }

        self::debugLog(
            "Course access granted: User {$user['id']} accessing course {$courseId} ({$currentDirectory})"
        );

        // Publish legacy globals expected by course pages / helpers
        $GLOBALS['current_directory'] = $currentDirectory;
        $GLOBALS['course_id'] = $courseId;
        $GLOBALS['course'] = $course;
        $GLOBALS['has_access'] = true;
        Enrollment::setCurrentCourseId($courseId);

        return [
            'directory' => $currentDirectory,
            'course_id' => $courseId,
            'course' => $course,
            'has_access' => true,
            'user' => $user,
        ];
    }

    /**
     * @return never
     */
    private static function redirectToLogin(): void
    {
        self::debugLog('Course auth: User not logged in, redirecting to login');

        if (isset($_GET['redirect_depth']) && (int) $_GET['redirect_depth'] > 3) {
            self::debugLog('Course auth: Too many redirects detected, showing error page');
            $loginUrl = self::basePath() . '/auth/login.php';
            Enrollment::sendError("Too many redirects. Please <a href='{$loginUrl}'>login directly</a>.", 500);
        }

        $basePath = self::basePath();
        $redirectUrl = self::loginRedirectUrl((string) ($_SERVER['REQUEST_URI'] ?? ''), $basePath);

        if (self::isAjaxRequest()) {
            if (!headers_sent()) {
                header('Content-Type: application/json; charset=utf-8');
                http_response_code(401);
            }
            echo json_encode([
                'success' => false,
                'message' => 'Session expired. Please login again.',
                'redirect' => $redirectUrl,
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            exit;
        }

        if (!headers_sent()) {
            header('Location: ' . $redirectUrl);
            exit;
        }

        self::debugLog('Course auth: Headers already sent, cannot redirect');
        Enrollment::sendError(
            "Authentication error. Please <a href='" . $basePath . "/auth/login.php'>login</a> first.",
            500
        );
    }

    /**
     * @param array<string, mixed> $course
     * @param array{has_access: bool, has_subscription_access: bool, has_enrollment: bool, role: string} $access
     * @return never
     */
    private static function redirectAccessDenied(array $course, array $access): void
    {
        $userId = (int) (($_SESSION['user_id'] ?? 0));
        $courseId = (int) ($course['id'] ?? 0);
        $dir = (string) ($course['directory_name'] ?? '');
        self::debugLog("Unauthorized course access attempt: User {$userId} tried to access course {$courseId} ({$dir})");

        $basePath = self::basePath();
        $redirectUrl = self::denyRedirectUrl($course, $access, $basePath);

        // Remember activation redirect for subscription-required path
        if (
            empty($access['has_subscription_access'])
            && ($access['role'] ?? '') === 'student'
            && !empty($_SERVER['REQUEST_URI'])
            && function_exists('sanitizeInternalRedirectTarget')
        ) {
            $sanitized = sanitizeInternalRedirectTarget((string) $_SERVER['REQUEST_URI']);
            if ($sanitized !== null) {
                $_SESSION['redirect_after_activation'] = $sanitized;
            }
        }

        if (self::isAjaxRequest()) {
            if (!headers_sent()) {
                header('Content-Type: application/json; charset=utf-8');
                http_response_code(403);
            }
            echo json_encode([
                'success' => false,
                'message' => 'Access denied.',
                'redirect' => $redirectUrl,
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            exit;
        }

        if (!headers_sent()) {
            header('Location: ' . $redirectUrl);
            exit;
        }

        self::debugLog('Course auth: Headers already sent, cannot redirect');
        $subEnabled = class_exists(\EduBasic\Subscription\System::class)
            ? \EduBasic\Subscription\System::isEnabled()
            : (function_exists('isSubscriptionSystemEnabled') && isSubscriptionSystemEnabled());
        if ($subEnabled) {
            Enrollment::sendError(
                "Access denied to this course. A subscription is required. Please <a href='" . $basePath . "/student/subscription.php'>select a subscription plan</a>.",
                403
            );
        }
        Enrollment::sendError(
            "Access denied to this course. Please <a href='" . $basePath . "/student/courses.php'>return to courses page</a>.",
            403
        );
    }

    /**
     * @return never
     */
    private static function redirectCourseNotFound(): void
    {
        $dir = self::resolveDirectory();
        self::debugLog("Course not found in database: {$dir}");
        $basePath = self::basePath();
        $redirectUrl = $basePath . '/student/courses.php?error=course_not_found';

        if (self::isAjaxRequest()) {
            if (!headers_sent()) {
                header('Content-Type: application/json; charset=utf-8');
                http_response_code(404);
            }
            echo json_encode([
                'success' => false,
                'message' => 'Course not found.',
                'redirect' => $redirectUrl,
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            exit;
        }

        if (!headers_sent()) {
            header('Location: ' . $redirectUrl);
            exit;
        }

        Enrollment::sendError(
            "Course not found. Please <a href='" . $basePath . "/student/courses.php'>return to courses page</a>.",
            404
        );
    }

    /**
     * HTML error page for unexpected bootstrap failures (legacy parity).
     *
     * @return never
     */
    public static function renderBootstrapError(\Throwable $e): void
    {
        self::debugLog('Course authentication error: ' . $e->getMessage());
        self::debugLog('Stack trace: ' . $e->getTraceAsString());

        if (self::isAjaxRequest()) {
            Enrollment::sendError('Course access error: ' . $e->getMessage(), 500);
        }

        $basePath = self::basePath();
        if (!headers_sent()) {
            http_response_code(500);
            echo '<!DOCTYPE html>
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
            <div class=\'error\'>
                <p>There was an error accessing this course. Please try again later.</p>
                <p><a href=\'' . htmlspecialchars($basePath, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '/student/courses.php\'>Return to Courses</a></p>
            </div>
        </body>
        </html>';
            exit;
        }

        die('Course access error. Please try again later.');
    }

    private static function pdo(): ?\PDO
    {
        if (!function_exists('getDB')) {
            $path = dirname(__DIR__, 2) . '/config/db.php';
            if (is_file($path)) {
                require_once $path;
            }
        }
        if (!function_exists('getDB')) {
            return null;
        }
        $db = getDB();
        return $db instanceof \PDO ? $db : null;
    }

    private static function debugLog(string $message): void
    {
        if (class_exists('EnvLoader') && \EnvLoader::isDebug()) {
            error_log($message);
        }
    }
}
