<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

/**
 * Script to properly fix course slide navigation issues
 * 
 * This script will scan all course index.php files and fix any JavaScript code
 * that is outside of script tags or has duplicate closing tags.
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
    
    // Check if file has the specific issue with duplicate script tags
    if (strpos($content, '</script>
    </script>') !== false) {
        echo "Found duplicate script tags in: " . basename($courseDir) . "\n";
        
        // Fix the duplicate script tags
        $content = str_replace('</script>
    </script>', '</script>', $content);
        
        // Write the fixed content back to the file
        if (file_put_contents($indexPath, $content)) {
            echo "Fixed duplicate script tags in: " . basename($courseDir) . "\n";
            $fixedFiles++;
        } else {
            $errors[] = "Failed to write to file: " . $indexPath;
        }
    }
    
    // Also check for empty script tags followed by JavaScript code
    if (strpos($content, '<script></script>') !== false && strpos($content, 'let currentSlide = 1;') !== false) {
        echo "Found misplaced JavaScript in: " . basename($courseDir) . "\n";
        
        // Fix the misplaced JavaScript
        $content = preg_replace(
            '/<script><\/script>\s*(let currentSlide = 1;[\s\S]*?)\s*<\/script>\s*<\/body>/',
            '<script>$1</script>' . "\n</body>",
            $content
        );
        
        // Write the fixed content back to the file
        if (file_put_contents($indexPath, $content)) {
            echo "Fixed JavaScript placement in: " . basename($courseDir) . "\n";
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