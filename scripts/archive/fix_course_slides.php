<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

/**
 * Script to fix course slide navigation issues
 * 
 * This script will scan all course index.php files and fix any JavaScript code
 * that is outside of script tags.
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
    
    // Check if file has JavaScript code outside of script tags
    if (strpos($content, '<script></script>') !== false && strpos($content, 'let currentSlide = 1;') !== false) {
        echo "Found misplaced JavaScript in: " . basename($courseDir) . "\n";
        
        // Extract the JavaScript code that's outside the script tags
        $pattern = '/<script><\/script>\s*(let currentSlide = 1;[\s\S]*?)\s*<\/body>/';
        if (preg_match($pattern, $content, $matches)) {
            $jsCode = $matches[1];
            
            // Remove the misplaced JavaScript code
            $content = preg_replace($pattern, '<script>' . $jsCode . "\n    " . '</script>' . "\n</body>", $content);
            
            // Write the fixed content back to the file
            if (file_put_contents($indexPath, $content)) {
                echo "Fixed JavaScript placement in: " . basename($courseDir) . "\n";
                $fixedFiles++;
            } else {
                $errors[] = "Failed to write to file: " . $indexPath;
            }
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