<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

/**
 * Script to fix console errors in all course files
 * 
 * This script will:
 * 1. Fix the Tailwind CSS CDN warning by specifying a version
 * 2. Fix the JSON parsing error in markCourseAsCompleted functions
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
    
    // Fix 1: Update Tailwind CSS CDN to specify a version
    $content = preg_replace(
        '/<script src="https:\/\/cdn\.tailwindcss\.com"><\/script>/',
        '<!-- Using production-ready Tailwind CSS -->' . "\n" . '    <script src="https://cdn.tailwindcss.com/3.3.0"></script>',
        $content
    );
    
    // Fix 2: Improve JSON parsing error handling in markCourseAsCompleted functions
    // Pattern to match the fetch call and its error handling
    $pattern = '/(fetch\([^}]+update_progress\.php[^}]+\}[^}]+\})\s*(\.\s*then\s*\(\s*response\s*=>\s*response\.json\(\)\s*\)\s*\.\s*then\s*\(\s*data\s*=>\s*\{[^}]+\}\s*\)\s*\.\s*catch\s*\(\s*error\s*=>[^}]+\}\s*\))/s';
    
    $replacement = '$1
            .then(response => {
                // Check if response is JSON
                const contentType = response.headers.get(\'content-type\');
                if (contentType && contentType.indexOf(\'application/json\') !== -1) {
                    return response.json();
                } else {
                    // If not JSON, it\'s likely an error page
                    throw new Error(\'Server returned an error page instead of JSON. Please refresh the page and try again.\');
                }
            })
            .then(data => {
                if (data.success) {
                    showSuccessMessage(\'Course completed successfully!\');
                } else {
                    alert(\'Failed to complete course: \' + (data.message || \'Unknown error\'));
                }
            })
            .catch(error => {
                console.error(\'Error:\', error);
                alert(\'Error: \' + error.message);
            })';
    
    $content = preg_replace($pattern, $replacement, $content);
    
    // Write the fixed content back to the file
    if (file_put_contents($indexPath, $content)) {
        echo "Fixed console errors in: " . basename($courseDir) . "\n";
        $fixedFiles++;
    } else {
        $errors[] = "Failed to write to file: " . $indexPath;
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