<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once __DIR__ . '/../bootstrap.php';
requireFullActivation(); // This includes all activation checks

$user = getCurrentUser();
if (!$user || ($user['role'] ?? '') !== 'student') {
    $redirects = [
        'admin' => '../admin/dashboard.php',
        'instructor' => '../instructor/dashboard.php',
        'supervisor' => '../supervisor/dashboard.php',
        'mentor' => '../mentor/dashboard.php',
    ];
    $target = $redirects[$user['role'] ?? ''] ?? '../auth/login.php';
    header('Location: ' . $target);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['course_id'])) {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $_SESSION['error_message'] = 'Security validation failed. Please try again.';
        header('Location: courses.php');
        exit;
    }

    $course_id = (int) $_POST['course_id'];

    try {
        $db = getDB();

        // Check if course exists and is active
        $stmt = $db->prepare("SELECT id, directory_name FROM courses WHERE id = ? AND is_active = 1");
        $stmt->execute([$course_id]);
        $course = $stmt->fetch();

        if ($course) {
            $result = enrollUser($user['id'], $course_id);

            if ($result['success']) {
                $_SESSION['success_message'] = $result['message'];
            } else {
                // If it failed because already enrolled, show specific message
                $_SESSION['error_message'] = $result['message'];
            }
        } else {
            $_SESSION['error_message'] = 'Course not found or is not active.';
        }
    } catch (PDOException $e) {
        error_log("Enrollment error: " . $e->getMessage());
        $_SESSION['error_message'] = 'Error enrolling in course. Please try again.';
    }
}

// Redirect back to courses page
header('Location: courses.php');
exit;
?>
