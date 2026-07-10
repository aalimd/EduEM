<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

// Script to check which courses have the copyright button

chdir(dirname(__FILE__) . '/..'); // Change to Edu directory

$coursesDir = './courses';
$coursesWithCopyright = [];
$coursesWithoutCopyright = [];

// Get all course directories
$courses = array_filter(glob($coursesDir . '/*'), 'is_dir');

echo "Found " . count($courses) . " course directories\n";

foreach ($courses as $coursePath) {
    $courseName = basename($coursePath);
    $indexPath = $coursePath . '/index.php';
    
    echo "Checking $courseName... ";
    
    if (file_exists($indexPath)) {
        $content = file_get_contents($indexPath);
        
        // Check if the copyright button exists
        if ((strpos($content, 'https://x.com/I_am_Doctor') !== false && 
            strpos($content, 'copyright-btn') !== false) || 
            strpos($content, 'Made by AAliMD') !== false) {
            $coursesWithCopyright[] = $courseName;
            echo "HAS copyright\n";
        } else {
            $coursesWithoutCopyright[] = $courseName;
            echo "MISSING copyright\n";
        }
    } else {
        $coursesWithoutCopyright[] = $courseName . ' (index.php missing)';
        echo "MISSING index.php\n";
    }
}

// Output results
echo "\nCourses WITH copyright button:\n";
echo "=============================\n";
foreach ($coursesWithCopyright as $course) {
    echo "- " . $course . "\n";
}

echo "\nCourses WITHOUT copyright button:\n";
echo "===============================\n";
foreach ($coursesWithoutCopyright as $course) {
    echo "- " . $course . "\n";
}

echo "\nSummary:\n";
echo "=======\n";
echo "Total courses: " . (count($coursesWithCopyright) + count($coursesWithoutCopyright)) . "\n";
echo "Courses with copyright button: " . count($coursesWithCopyright) . "\n";
echo "Courses without copyright button: " . count($coursesWithoutCopyright) . "\n";
?>