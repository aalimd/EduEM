<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

// Script to verify copyright button standardization

chdir(dirname(__FILE__) . '/..'); // Change to Edu directory

// Get all course directories
$courses = array_filter(glob('./courses/*'), 'is_dir');

echo "Verifying copyright button standardization in " . count($courses) . " courses...\n";

$standardizedCount = 0;
$nonStandardizedCount = 0;

foreach ($courses as $coursePath) {
    $courseName = basename($coursePath);
    $indexPath = "$coursePath/index.php";
    
    echo "Checking $courseName... ";
    
    if (file_exists($indexPath)) {
        $content = file_get_contents($indexPath);
        
        // Check if it has the standardized author-box with "Made by AAliMD"
        if (strpos($content, 'author-box') !== false && strpos($content, 'Made by AAliMD') !== false) {
            echo "STANDARDIZED\n";
            $standardizedCount++;
        } else {
            echo "NOT STANDARDIZED\n";
            $nonStandardizedCount++;
        }
    } else {
        echo "MISSING index.php\n";
        $nonStandardizedCount++;
    }
}

echo "\nSummary:\n";
echo "========\n";
echo "Total courses: " . count($courses) . "\n";
echo "Standardized courses: $standardizedCount\n";
echo "Non-standardized courses: $nonStandardizedCount\n";

if ($nonStandardizedCount == 0) {
    echo "\n✅ All courses have been successfully standardized!\n";
} else {
    echo "\n⚠️  Some courses still need standardization.\n";
}
?>