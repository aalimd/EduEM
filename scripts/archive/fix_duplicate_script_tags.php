<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

/**
 * Script to fix duplicate script tags in course files
 * 
 * This script will scan all course index.php files and fix any duplicate closing script tags.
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
    
    // Check if file has duplicate script tags
    if (substr_count($content, '</script>') > substr_count($content, '<script')) {
        echo "Found duplicate script tags in: " . basename($courseDir) . "\n";
        
        // Fix the duplicate script tags by removing extra closing tags
        // This is a simple approach - we'll remove the last </script> tag if there are more closing than opening tags
        $pattern = '/\s*<\/script>\s*<\/script>\s*<\/body>/';
        if (preg_match($pattern, $content)) {
            $content = preg_replace($pattern, "\n</script>\n</body>", $content);
            
            // Write the fixed content back to the file
            if (file_put_contents($indexPath, $content)) {
                echo "Fixed duplicate script tags in: " . basename($courseDir) . "\n";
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