<?php
/**
 * Issue Certificates for Completed Courses
 * One-time script to issue certificates for all existing completed courses
 */

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/includes/certificate_functions.php';

// Only allow admins to run this
$user = getCurrentUser();
if (!$user || $user['role'] !== 'admin') {
    die('Access denied. Admin only.');
}

echo "<h1>Auto-Issue Certificates for Completed Courses</h1>";
echo "<p>This script will issue certificates for all completed courses that don't have certificates yet.</p>";

try {
    $db = getDB();

    // Get all completed enrollments without certificates
    $stmt = $db->query("
        SELECT 
            e.id as enrollment_id,
            e.student_id,
            e.course_id,
            u.first_name,
            u.last_name,
            c.title as course_title
        FROM enrollments e
        JOIN users u ON e.student_id = u.id
        JOIN courses c ON e.course_id = c.id
        LEFT JOIN certificates_issued ci ON ci.user_id = e.student_id AND ci.course_id = e.course_id
        WHERE e.completion_status = 'completed'
        AND ci.id IS NULL
        ORDER BY e.student_id, e.course_id
    ");

    $enrollments = $stmt->fetchAll();

    echo "<h2>Found " . count($enrollments) . " completed courses without certificates</h2>";

    if (empty($enrollments)) {
        echo "<p>✅ All completed courses already have certificates!</p>";
    } else {
        echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
        echo "<tr><th>Student</th><th>Course</th><th>Status</th></tr>";

        $issued = 0;
        $errors = 0;

        foreach ($enrollments as $enrollment) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($enrollment['first_name'] . ' ' . $enrollment['last_name']) . "</td>";
            echo "<td>" . htmlspecialchars($enrollment['course_title']) . "</td>";

            try {
                $certId = issueCertificate(
                    $enrollment['student_id'],
                    $enrollment['course_id'],
                    $enrollment['enrollment_id']
                );

                if ($certId) {
                    echo "<td style='color: green;'>✅ Certificate issued (ID: $certId)</td>";
                    $issued++;
                } else {
                    echo "<td style='color: orange;'>⚠️ Already exists</td>";
                }
            } catch (Exception $e) {
                echo "<td style='color: red;'>❌ Error: " . htmlspecialchars($e->getMessage()) . "</td>";
                $errors++;
            }

            echo "</tr>";
        }

        echo "</table>";

        echo "<h2>Summary</h2>";
        echo "<ul>";
        echo "<li>✅ Certificates issued: <strong>$issued</strong></li>";
        echo "<li>❌ Errors: <strong>$errors</strong></li>";
        echo "</ul>";
    }

    // Show total certificates now
    $stmt = $db->query("SELECT COUNT(*) as total FROM certificates_issued");
    $total = $stmt->fetch();
    echo "<p><strong>Total certificates in system: " . $total['total'] . "</strong></p>";

} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Fatal Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<hr>";
echo "<p><a href='test_certificates.php'>← Back to Test Page</a> | <a href='student/dashboard.php'>Go to Dashboard</a></p>";
?>