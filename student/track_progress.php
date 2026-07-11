<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Track Progress - AJAX Endpoint
 * Automatically tracks student progress as they view slides in courses
 * 
 * This endpoint receives slide view events and calculates progress percentage
 */

// Start output buffering to catch any unwanted output
ob_start();

// Prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");
header("Content-Type: application/json; charset=utf-8");

// Check if this is an AJAX request
$isAjaxRequest = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/subscription_functions.php';

// Clear any output that might have been generated
ob_clean();

// Get user
$user = getCurrentUser();

// Must be logged in as student.
if (!$user || ($user['role'] ?? '') !== 'student') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Student login required before progress can be tracked.']);
    exit;
}

if (!SessionManager::isFullyActivated((int) $user['id'])) {
    http_response_code(403);
    echo json_encode([
        'success' => false,
        'message' => 'Account activation is still required. Please verify your email or complete activation before continuing.',
        'redirect' => '../auth/verify_email.php'
    ]);
    exit;
}

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get JSON input or form data
$input = [];
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';

if (str_contains($contentType, 'application/json')) {
    $rawInput = file_get_contents('php://input');
    $input = json_decode($rawInput, true) ?? [];
} else {
    $input = $_POST;
}

// Validate CSRF token
$csrfToken = $input['csrf_token'] ?? '';
if (!validateCSRFToken($csrfToken)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Invalid security token']);
    exit;
}

// Validate required fields
$courseId = isset($input['course_id']) ? (int) $input['course_id'] : 0;
$slideId = isset($input['slide_id']) ? (int) $input['slide_id'] : 0;
$totalSlides = isset($input['total_slides']) ? (int) $input['total_slides'] : 0;

if ($courseId <= 0 || $slideId <= 0 || $totalSlides <= 0) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Progress tracking request is missing required course or slide details.',
        'debug' => [
            'course_id' => $courseId,
            'slide_id' => $slideId,
            'total_slides' => $totalSlides
        ]
    ]);
    exit;
}

try {
    $db = getDB();

    $hasSubscriptionAccess = function_exists('hasAccessToCourse')
        ? hasAccessToCourse((int) $user['id'], (int) $courseId)
        : false;
    if (!$hasSubscriptionAccess) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Active subscription required to access this course.',
            'redirect' => '../student/subscription.php?error=subscription_required'
        ]);
        exit;
    }

    // Check if user is enrolled in this course
    $stmt = $db->prepare("
        SELECT id, progress_percentage, completion_status 
        FROM enrollments 
        WHERE student_id = ? AND course_id = ?
    ");
    $stmt->execute([$user['id'], $courseId]);
    $enrollment = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$enrollment) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'You need to enroll in this course before progress can be recorded.']);
        exit;
    }

    // If already completed, don't update (preserve 100%)
    if ($enrollment['completion_status'] === 'completed') {
        echo json_encode([
            'success' => true,
            'message' => 'Course already completed',
            'progress' => 100,
            'already_completed' => true
        ]);
        exit;
    }

    $enrollmentId = $enrollment['id'];
    $slideKey = "slide_" . $slideId;

    // Check if this slide was already tracked
    $stmt = $db->prepare("
        SELECT id FROM progress 
        WHERE enrollment_id = ? AND lesson_id = ?
    ");
    $stmt->execute([$enrollmentId, $slideKey]);
    $existingProgress = $stmt->fetch();

    if (!$existingProgress) {
        // Insert new slide progress
        $stmt = $db->prepare("
            INSERT INTO progress (
                enrollment_id, student_id, course_id, lesson_id, 
                lesson_title, status, completed, last_accessed, created_at
            ) VALUES (?, ?, ?, ?, ?, 'completed', 1, NOW(), NOW())
        ");
        $stmt->execute([
            $enrollmentId,
            $user['id'],
            $courseId,
            $slideKey,
            "Slide " . $slideId
        ]);
    } else {
        // Update last accessed
        $stmt = $db->prepare("UPDATE progress SET last_accessed = NOW() WHERE id = ?");
        $stmt->execute([$existingProgress['id']]);
    }

    // Count unique slides viewed
    $stmt = $db->prepare("
        SELECT COUNT(DISTINCT lesson_id) as viewed_count 
        FROM progress 
        WHERE enrollment_id = ? AND completed = 1
    ");
    $stmt->execute([$enrollmentId]);
    $viewedCount = (int) $stmt->fetchColumn();

    // Calculate progress percentage
    $progressPercentage = min(99, round(($viewedCount / $totalSlides) * 100));

    // Cap at 99% - only "Mark Complete" button can set 100%
    // This ensures deliberate completion action

    // Update enrollment progress
    $stmt = $db->prepare("
        UPDATE enrollments 
        SET progress_percentage = ?,
            completion_status = CASE
                WHEN ? > 0 THEN 'in_progress'
                ELSE completion_status
            END,
            last_accessed = NOW(),
            updated_at = NOW()
        WHERE id = ?
    ");
    $stmt->execute([$progressPercentage, $progressPercentage, $enrollmentId]);

    echo json_encode([
        'success' => true,
        'message' => 'Progress saved successfully.',
        'progress' => $progressPercentage,
        'viewed_slides' => $viewedCount,
        'total_slides' => $totalSlides
    ]);

} catch (PDOException $e) {
    error_log("track_progress.php error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'We could not save progress right now. Please try again in a moment.']);
}

ob_end_flush();
?>
