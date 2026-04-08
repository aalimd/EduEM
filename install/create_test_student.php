<?php
// Create Test Student
if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit("This script can only be run from the command line.\n");
}

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../config/db.php';

try {
    $db = getDB();

    $username = 'verify_student';
    $password = bin2hex(random_bytes(8));
    $email = 'verify@example.com';
    $hash = password_hash($password, PASSWORD_DEFAULT);

    // Check if exists
    $stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        echo "User {$username} already exists. Resetting password...\n";
        $stmt = $db->prepare("UPDATE users SET password = ? WHERE username = ?");
        $stmt->execute([$hash, $username]);
        echo "Password reset to: {$password}\n";
    } else {
        echo "Creating user {$username}...\n";
        $stmt = $db->prepare("
            INSERT INTO users (username, email, password, first_name, last_name, role, is_active, email_verified, created_at)
            VALUES (?, ?, ?, 'Verify', 'Student', 'student', 1, 1, NOW())
        ");
        $stmt->execute([$username, $email, $hash]);
        echo "User created. Login: {$username} / {$password}\n";
    }

    // Enroll in the course
    $courseTitle = "Allergy and Anaphylaxis";
    $stmt = $db->prepare("SELECT id FROM courses WHERE title = ?");
    $stmt->execute([$courseTitle]);
    $course = $stmt->fetch();

    if ($course) {
        $stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // Check enrollment
        $stmt = $db->prepare("SELECT * FROM enrollments WHERE student_id = ? AND course_id = ?");
        $stmt->execute([$user['id'], $course['id']]);
        if (!$stmt->fetch()) {
            $stmt = $db->prepare("INSERT INTO enrollments (student_id, course_id, completion_status, enrollment_date) VALUES (?, ?, 'not_started', NOW())");
            $stmt->execute([$user['id'], $course['id']]);
            echo "Enrolled in '{$courseTitle}'\n";
        } else {
            echo "Already enrolled in '{$courseTitle}'\n";
        }
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
