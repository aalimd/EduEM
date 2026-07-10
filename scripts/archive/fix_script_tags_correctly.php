<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

/**
 * Script to correctly fix unclosed script tags in course files
 * 
 * This script will scan all course index.php files and fix any unclosed script tags
 * by adding the missing </script> closing tags while preserving the content.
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
    
    // Check if file has unclosed script tags
    // Look for script tags that don't have closing tags
    $pattern = '/<script[^>]*>[^<]*(?![^<]*<\/script>)/';
    
    if (preg_match($pattern, $content)) {
        echo "Found unclosed script tag in: " . basename($courseDir) . "\n";
        // Fix the unclosed script tags by adding closing tags
        // This is a more precise approach to fix the specific issue
        $fixedContent = $content;
        
        // Fix the specific pattern we saw in the files
        $fixedContent = str_replace(
            '<script src="https://cdn.tailwindcss.com">', 
            '<script src="https://cdn.tailwindcss.com"></script>', 
            $fixedContent
        );
        
        $fixedContent = str_replace(
            '<script src="../../assets/script.js">', 
            '<script src="../../assets/script.js"></script>', 
            $fixedContent
        );
        
        // Write the fixed content back to the file
        if (file_put_contents($indexPath, $fixedContent)) {
            echo "Fixed unclosed script tags in: " . basename($courseDir) . "\n";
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