<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// Check if this is an AJAX request FIRST - before any includes that might redirect
$isAjaxRequest = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

// Prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");
header("Cache-Control: post-check=0, pre-check=0", false);

// Start output buffering to catch any unwanted output
ob_start();

// Keep runtime error visibility consistent with global error handler configuration
error_reporting(E_ALL);

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/api_response.php';
require_once __DIR__ . '/../includes/certificate_functions.php';

// Clear any output that might have been generated
ob_clean();

if (!function_exists('sendUpdateProgressAccessResponse')) {
    function sendUpdateProgressAccessResponse($isAjaxRequest, $message, $redirect, $statusCode = 403)
    {
        if ($isAjaxRequest) {
            ob_clean();
            header('Content-Type: application/json; charset=utf-8');
            http_response_code($statusCode);
            echo json_encode([
                'success' => false,
                'message' => $message,
                'redirect' => $redirect,
            ]);
            ob_end_flush();
            exit;
        }

        if ($message !== '') {
            if (str_contains($redirect, 'login.php')) {
                $_SESSION['login_message'] = $message;
                $_SESSION['login_message_type'] = 'warning';
            } elseif (str_contains($redirect, 'verify_email.php')) {
                $_SESSION['verification_flash'] = $message;
                $_SESSION['verification_flash_type'] = 'info';
            } elseif (str_contains($redirect, 'student/') || str_contains($redirect, 'courses.php') || str_contains($redirect, 'subscription.php')) {
                $_SESSION['error_message'] = $message;
            }
        }

        header('Location: ' . $redirect);
        exit;
    }
}

if (!function_exists('getUpdateProgressActivationMessage')) {
    function getUpdateProgressActivationMessage($redirectTarget)
    {
        $redirectTarget = (string) $redirectTarget;

        if (str_contains($redirectTarget, 'verify_email.php')) {
            return 'Please verify your email before course completion can be recorded.';
        }

        if (str_contains($redirectTarget, 'pending_approval.php')) {
            return 'Your account is awaiting approval before course completion can be recorded.';
        }

        if (str_contains($redirectTarget, 'account_deactivated.php')) {
            return 'Your account is currently deactivated. Please contact support before completing courses.';
        }

        if (str_contains($redirectTarget, 'subscription.php')) {
            return 'An active subscription is required before course completion can be recorded.';
        }

        return 'Your account must be fully activated before course completion can be recorded.';
    }
}

// Get user after includes (auth.php doesn't set $user automatically)
$user = getCurrentUser();

if (!$user) {
    sendUpdateProgressAccessResponse(
        $isAjaxRequest,
        'Student login required before course completion can be recorded.',
        '../auth/login.php',
        401
    );
}

// Student-only endpoint
if (!$user || ($user['role'] ?? '') !== 'student') {
    $redirects = [
        'instructor' => '../instructor/dashboard.php',
        'supervisor' => '../supervisor/dashboard.php',
        'mentor' => '../mentor/dashboard.php',
        'admin' => '../admin/dashboard.php'
    ];
    $target = $redirects[$user['role'] ?? ''] ?? '../auth/login.php';
    sendUpdateProgressAccessResponse(
        $isAjaxRequest,
        'Only student accounts can mark a course as completed.',
        $target,
        403
    );
}

$activationRedirect = resolveActivationRedirectTarget((int) ($user['id'] ?? 0), true);
if ($activationRedirect !== null) {
    sendUpdateProgressAccessResponse(
        $isAjaxRequest,
        getUpdateProgressActivationMessage($activationRedirect),
        $activationRedirect,
        403
    );
}

enforceBetaAcknowledgementGate((int) ($user['id'] ?? 0), $isAjaxRequest, $_SERVER['REQUEST_URI'] ?? null);

// Validate CSRF token for POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if CSRF token is present and valid
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        error_log("CSRF token validation failed for user ID: " . ($user['id'] ?? 'unknown'));
        // Always return JSON for AJAX requests
        if ($isAjaxRequest) {
            ob_clean();
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(403); // Forbidden
            echo json_encode(['success' => false, 'message' => 'Invalid security token. Please refresh the page and try again.']);
            ob_end_flush();
            exit;
        } else {
            // For regular form submissions, redirect with error
            header('Location: courses.php?error=invalid_request');
            exit;
        }
    }

    // Validate and sanitize course_id
    if (isset($_POST['course_id']) && is_numeric($_POST['course_id'])) {
        $course_id = (int) $_POST['course_id'];

        // Additional validation: Check if course_id is positive
        if ($course_id > 0) {
            // Load required service
            require_once __DIR__ . '/../includes/progress_service.php';

            try {
                $db = getDB();

                // Use ProgressService to handle the update
                $progressService = new ProgressService($db);
                $result = $progressService->markComplete($user['id'], $course_id);

                // Return appropriate response
                if ($isAjaxRequest) {
                    ob_clean();
                    if ($result['success']) {
                        $courseTitle = null;
                        $certificateAvailable = (bool) ($result['certificate_generated'] ?? false);
                        try {
                            $courseStmt = $db->prepare("SELECT title FROM courses WHERE id = ?");
                            $courseStmt->execute([$course_id]);
                            $courseTitle = $courseStmt->fetchColumn() ?: null;
                        } catch (Exception $courseLookupError) {
                            error_log("update_progress.php course lookup failed: " . $courseLookupError->getMessage());
                        }

                        if (!$certificateAvailable && function_exists('getCertificateForUserCourse')) {
                            $certificateAvailable = (bool) getCertificateForUserCourse((int) $user['id'], $course_id);
                        }

                        ApiResponse::sendSuccess($result['message'], [
                            'certificate_generated' => $result['certificate_generated'] ?? false,
                            'certificate_available' => $certificateAvailable,
                            'enrollment_id' => $result['enrollment_id'] ?? null,
                            'already_completed' => (bool) ($result['already_completed'] ?? false),
                            'course_title' => $courseTitle,
                        ]);
                    } else {
                        ApiResponse::sendError($result['message'], 'PROGRESS_UPDATE_FAILED');
                    }
                } else {
                    // For regular form submissions
                    if ($result['success']) {
                        $_SESSION['success_message'] = $result['message'];
                    } else {
                        $_SESSION['error_message'] = $result['message'];
                    }
                    header('Location: courses.php');
                    exit;
                }

            } catch (Exception $e) {
                error_log("Error in update_progress.php: " . $e->getMessage());
                if ($isAjaxRequest) {
                    ob_clean();
                    ApiResponse::sendError('An unexpected error occurred. Please try again.', 'SERVER_ERROR', [], 500);
                } else {
                    $_SESSION['error_message'] = 'An unexpected error occurred. Please try again.';
                    header('Location: courses.php');
                    exit;
                }
            }
        } else {
            error_log("Invalid course_id (not positive): " . $course_id);
            if ($isAjaxRequest) {
                ob_clean();
                ApiResponse::sendError('Invalid course ID provided.', 'INVALID_COURSE_ID');
            } else {
                header('Location: courses.php?error=invalid_course');
                exit;
            }
        }
    } else {
        error_log("Missing or invalid course_id in POST data");
        if ($isAjaxRequest) {
            ob_clean();
            ApiResponse::sendError('Course ID is required.', 'MISSING_COURSE_ID');
        } else {
            header('Location: courses.php?error=missing_course');
            exit;
        }
    }
} else {
    // Not a POST request
    if ($isAjaxRequest) {
        ob_clean();
        ApiResponse::sendError('Invalid request method.', 'INVALID_METHOD', [], 405);
    } else {
        header('Location: courses.php');
        exit;
    }
}
?>
