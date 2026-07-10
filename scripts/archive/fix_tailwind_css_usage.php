<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

/**
 * Script to fix Tailwind CSS usage in all course files
 * 
 * This script will replace CDN Tailwind CSS references with local file references
 * to eliminate production warnings.
 */

// Get all course directories
$coursesDir = '../courses';
$courseDirs = array_filter(glob($coursesDir . '/*'), 'is_dir');

$fixedFiles = 0;
$errors = [];

foreach ($courseDirs as $courseDir) {
    $indexPath = $courseDir . '/index.php';
    
    // Check if index.php exists
    if (!file_exists($indexPath)) {
        continue;
    }
    
    // Read the file content
    $content = file_get_contents($indexPath);
    
    // Check if the file contains Tailwind CSS CDN reference
    if (strpos($content, 'cdn.tailwindcss.com') !== false) {
        // Replace CDN reference with local file reference
        $content = preg_replace(
            '/\s*<!-- Using production-ready Tailwind CSS -->\s*\n\s*<script src="https:\/\/cdn\.tailwindcss\.com\/3\.3\.0"><\/script>/',
            '    <!-- Using local production-ready Tailwind CSS -->' . "\n" . '    <link rel="stylesheet" href="../../css/tailwind.min.css">',
            $content
        );
        
        // Also handle cases without the comment
        $content = preg_replace(
            '/\s*<script src="https:\/\/cdn\.tailwindcss\.com\/3\.3\.0"><\/script>/',
            '    <!-- Using local production-ready Tailwind CSS -->' . "\n" . '    <link rel="stylesheet" href="../../css/tailwind.min.css">',
            $content
        );
        
        // Write the fixed content back to the file
        if (file_put_contents($indexPath, $content)) {
            echo "Fixed Tailwind CSS usage in: " . basename($courseDir) . "\n";
            $fixedFiles++;
        } else {
            $errors[] = "Failed to write to file: " . $indexPath;
        }
    }
}

echo "\nScript execution completed.\n";
echo "Fixed files: " . $fixedFiles . "\n";

if (!empty($errors)) {
    echo "Errors encountered:\n";
    foreach ($errors as $error) {
        echo "- " . $error . "\n";
    }
}
?>