<?php
/**
 * Get Course HTML Content API
 * Returns HTML content for a specific course for editing
 */

require_once '../includes/auth.php';
checkRole('admin');

// Get course ID from POST or GET
$courseId = $_POST['course_id'] ?? $_GET['course_id'] ?? null;

if (!$courseId) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Course ID required']);
    exit;
}

try {
    $db = getDB();

    // Get course details with directory name
    $stmt = $db->prepare("SELECT directory_name, title FROM courses WHERE id = ?");
    $stmt->execute([$courseId]);
    $course = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$course) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Course not found']);
        exit;
    }

    // Get HTML content from course file
    $htmlContent = '';
    if ($course['directory_name']) {
        $courseFilePath = __DIR__ . '/../courses/' . $course['directory_name'] . '/index.php';
        if (file_exists($courseFilePath)) {
            $fileContent = file_get_contents($courseFilePath);

            // Extract HTML content from the course template
            if (preg_match('/<div class="course-content">\s*(.*?)\s*<\/div>/s', $fileContent, $matches)) {
                $htmlContent = $matches[1];
            } else if (preg_match('/<div style="max-width: 1200px[^>]*>(.*?)<\/div>\s*<button class="complete-btn"/s', $fileContent, $matches)) {
                $htmlContent = $matches[1];
            } else {
                // Fallback: try to get content between body tags
                if (preg_match('/<body[^>]*>(.*?)<\/body>/s', $fileContent, $matches)) {
                    $bodyContent = $matches[1];
                    // Remove script tags and other non-content elements
                    $bodyContent = preg_replace('/<script[^>]*>.*?<\/script>/s', '', $bodyContent);
                    $bodyContent = preg_replace('/<div class="course-header">.*?<\/div>/s', '', $bodyContent);
                    $htmlContent = trim($bodyContent);
                }
            }
        }
    }

    $response = [
        'success' => true,
        'html_content' => $htmlContent,
        'course_title' => $course['title']
    ];

    echo json_encode($response);

} catch (Exception $e) {
    error_log("Error getting course HTML: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>
