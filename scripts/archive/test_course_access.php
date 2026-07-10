<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

/**
 * Test Course Access Script
 * This script tests access to all courses to identify any issues
 */

require_once __DIR__ . '/../../bootstrap.php';

// Only allow CLI or admin access
$user = getCurrentUser();
if (php_sapi_name() !== 'cli' && (!$user || $user['role'] !== 'admin')) {
    header('HTTP/1.1 403 Forbidden');
    die('Access denied. Admin only.');
}

echo "=== Course Access Test ===\n\n";

try {
    $db = getDB();
    
    // Get all courses
    $stmt = $db->prepare("SELECT id, title, directory_name, is_active FROM courses ORDER BY id");
    $stmt->execute();
    $courses = $stmt->fetchAll();
    
    echo "Testing access for " . count($courses) . " courses...\n\n";
    
    $workingCount = 0;
    $brokenCount = 0;
    $inactiveCount = 0;
    
    foreach ($courses as $course) {
        echo "Testing: {$course['title']} ({$course['directory_name']})... ";
        
        // Skip inactive courses
        if (!$course['is_active']) {
            echo "INACTIVE\n";
            $inactiveCount++;
            continue;
        }
        
        // Check if directory exists
        $courseDir = __DIR__ . "/../courses/{$course['directory_name']}";
        if (!is_dir($courseDir)) {
            echo "BROKEN (missing directory)\n";
            $brokenCount++;
            continue;
        }
        
        // Check if index.php exists
        $indexPath = $courseDir . "/index.php";
        if (!file_exists($indexPath)) {
            echo "BROKEN (missing index.php)\n";
            $brokenCount++;
            continue;
        }
        
        // Check if file is readable
        if (!is_readable($indexPath)) {
            echo "BROKEN (unreadable index.php)\n";
            $brokenCount++;
            continue;
        }
        
        // Check file size
        $fileSize = filesize($indexPath);
        if ($fileSize < 100) { // Less than 100 bytes is likely empty
            echo "BROKEN (file too small: {$fileSize} bytes)\n";
            $brokenCount++;
            continue;
        }
        
        // Check if file contains required elements
        $content = file_get_contents($indexPath);
        
        $requiredElements = [
            'course_auth.php',
            '<!DOCTYPE html>',
            '</body>',
            '</html>'
        ];
        
        $missingElements = [];
        foreach ($requiredElements as $element) {
            if (strpos($content, $element) === false) {
                $missingElements[] = $element;
            }
        }
        
        if (!empty($missingElements)) {
            echo "BROKEN (missing: " . implode(', ', $missingElements) . ")\n";
            $brokenCount++;
            continue;
        }
        
        echo "WORKING\n";
        $workingCount++;
    }
    
    echo "\n=== Test Results ===\n";
    echo "Working: $workingCount courses\n";
    echo "Broken: $brokenCount courses\n";
    echo "Inactive: $inactiveCount courses\n";
    echo "Total: " . ($workingCount + $brokenCount + $inactiveCount) . " courses\n";
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>