<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

/**
 * Script to remove duplicate keydown event listeners from course files
 * Removes the duplicate listener at the beginning, keeps the one at the end
 */

$coursesDir = __DIR__ . '/../courses';
$courseDirs = array_filter(glob($coursesDir . '/*'), 'is_dir');

$fixedFiles = 0;
$errors = [];

foreach ($courseDirs as $courseDir) {
    $indexPath = $courseDir . '/index.php';
    
    if (!file_exists($indexPath)) {
        continue;
    }
    
    $content = file_get_contents($indexPath);
    $originalContent = $content;
    
    // Pattern to match the duplicate listener at the beginning (in <head> or early <body>)
    // This pattern matches the script block with keydown listener that appears early
    $pattern = '/<script>\s*const CURRENT_COURSE_ID[^<]*?document\.addEventListener\(\'keydown\'[^<]*?<\/script>/s';
    
    // Replace with just the COURSE_ID declaration (remove the duplicate listener)
    $replacement = '<script>
        const CURRENT_COURSE_ID = Number(getComputedStyle(document.documentElement).getPropertyValue(\'--course-id\')) || <?php echo (int)($course_id ?? 0); ?>;
    </script>';
    
    $newContent = preg_replace($pattern, $replacement, $content);
    
    if ($newContent !== $content) {
        file_put_contents($indexPath, $newContent);
        $fixedFiles++;
        echo "Fixed: " . basename($courseDir) . "\n";
    }
}

echo "\nTotal files fixed: $fixedFiles\n";

