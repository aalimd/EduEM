<?php
// Check if this is an AJAX request FIRST - before any includes that might redirect
$isAjaxRequest = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

// Prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");
header("Cache-Control: post-check=0, pre-check=0", false);

// Start output buffering to catch any unwanted output
ob_start();

// Suppress any warnings/notices that might be output
error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE & ~E_DEPRECATED);
// Error reporting handled by error_handler.php

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/api_response.php';

// Clear any output that might have been generated
ob_clean();

// Get user after includes (auth.php doesn't set $user automatically)
$user = getCurrentUser();

// Admin can access all student functions
if (!$user || ($user['role'] !== 'student' && $user['role'] !== 'admin')) {
    $redirects = [
        'admin' => '../admin/dashboard.php',
        'instructor' => '../instructor/dashboard.php',
        'supervisor' => '../supervisor/dashboard.php',
        'mentor' => '../mentor/dashboard.php'
    ];
    $target = $redirects[$user['role'] ?? 'mentor'] ?? '../mentor/dashboard.php';

    // For AJAX requests, return JSON error instead of redirecting
    if ($isAjaxRequest) {
        ob_clean();
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => false,
            'message' => 'Access denied. You do not have permission to access this resource.',
            'redirect' => $target
        ]);
        ob_end_flush();
        exit;
    }

    header('Location: ' . $target);
    exit;
}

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
                        ApiResponse::sendSuccess($result['message'], [
                            'certificate_generated' => $result['certificate_generated'] ?? false,
                            'enrollment_id' => $result['enrollment_id'] ?? null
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
