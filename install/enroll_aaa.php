<?php
// Enroll Existing User 'aaa' in Allergy Course
require_once __DIR__ . '/install_access.php';
requireCliForInstallScript();

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../config/db.php';

try {
    $db = getDB();
    $username = 'aaa';
    $courseTitle = "Allergy and Anaphylaxis";

    // Get User
    $stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user) {
        die("User {$username} not found.\n");
    }

    // Get Course
    $stmt = $db->prepare("SELECT id FROM courses WHERE title = ?");
    $stmt->execute([$courseTitle]);
    $course = $stmt->fetch();

    if (!$course) {
        die("Course {$courseTitle} not found.\n");
    }

    // Check Enrollment
    $stmt = $db->prepare("SELECT * FROM enrollments WHERE student_id = ? AND course_id = ?");
    $stmt->execute([$user['id'], $course['id']]);

    if (!$stmt->fetch()) {
        $stmt = $db->prepare("INSERT INTO enrollments (student_id, course_id, completion_status, enrollment_date) VALUES (?, ?, 'not_started', NOW())");
        $stmt->execute([$user['id'], $course['id']]);
        echo "Enrolled {$username} in {$courseTitle}\n";
    } else {
        echo "User {$username} already enrolled in {$courseTitle}\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
