<?php
/**
 * API: Save Current Slide Position
 * Enables resume-from-last-position feature for course lessons
 *
 * POST /api/save_slide_position.php
 * Body (JSON or form): course_id, slide_number, csrf_token
 */

require_once dirname(__DIR__) . '/bootstrap.php';
require_once dirname(__DIR__) . '/includes/progress_service.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Parse body once so JSON CSRF can be accepted before the global POST CSRF gate.
$rawBody = file_get_contents('php://input');
$input = [];
if (is_string($rawBody) && $rawBody !== '') {
    $decoded = json_decode($rawBody, true);
    if (is_array($decoded)) {
        $input = $decoded;
    }
}
if ($input === []) {
    $input = $_POST;
}

// Promote JSON csrf_token into POST / header path for requireCSRFToken().
if (empty($_POST['csrf_token']) && !empty($input['csrf_token'])) {
    $_POST['csrf_token'] = (string) $input['csrf_token'];
}
if (empty($_SERVER['HTTP_X_CSRF_TOKEN']) && !empty($input['csrf_token'])) {
    $_SERVER['HTTP_X_CSRF_TOKEN'] = (string) $input['csrf_token'];
}

try {
    // Auth + activation + global POST CSRF (form field, header, or JSON body above).
    requireFullActivation();

    $user = getCurrentUser();
    $userId = (int) ($user['id'] ?? 0);
    if ($userId <= 0) {
        throw new Exception('Not authenticated');
    }

    if (strtolower((string) ($user['role'] ?? '')) !== 'student') {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Student access required']);
        exit;
    }

    $courseId = (int) ($input['course_id'] ?? 0);
    $slideNumber = (int) ($input['slide_number'] ?? 1);

    if ($courseId <= 0 || $slideNumber < 1 || $slideNumber > 10000) {
        throw new Exception('Invalid parameters');
    }

    if (function_exists('checkRateLimit')) {
        require_once dirname(__DIR__) . '/includes/security.php';
        if (!checkRateLimit('save_slide_' . $userId, 120, 60)) {
            http_response_code(429);
            echo json_encode(['success' => false, 'message' => 'Too many requests. Please slow down.']);
            exit;
        }
    }

    $db = getDB();
    $progress = new ProgressService($db);
    $progress->saveCurrentSlide($userId, $courseId, $slideNumber);

    echo json_encode(['success' => true]);
} catch (Exception $e) {
    $code = 400;
    $raw = $e->getMessage();
    $safeMessages = [
        'Invalid parameters',
        'Student access required',
        'Authentication required',
        'Not authenticated',
        'Invalid request body',
    ];
    if (in_array($raw, $safeMessages, true)) {
        $message = $raw === 'Not authenticated' ? 'Authentication required' : $raw;
        if ($raw === 'Not authenticated' || $raw === 'Authentication required') {
            $code = 401;
        }
    } else {
        $message = function_exists('publicErrorMessage')
            ? publicErrorMessage($e, 'Unable to save slide position.')
            : 'Unable to save slide position.';
    }
    http_response_code($code);
    echo json_encode(['success' => false, 'message' => $message]);
}
