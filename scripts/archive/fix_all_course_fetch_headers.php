<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

/**
 * Script to add X-Requested-With header to all fetch calls in course files
 * This ensures all AJAX requests are properly identified by the server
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
    
    // Pattern 1: fetch('../../student/update_progress.php', { method: 'POST', body: formData })
    $pattern1 = "/fetch\s*\(\s*['\"]\.\.\/\.\.\/student\/update_progress\.php['\"],\s*\{\s*method:\s*['\"]POST['\"],\s*body:\s*formData\s*\}\)/s";
    $replacement1 = "fetch('../../student/update_progress.php', {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })";
    
    $content = preg_replace($pattern1, $replacement1, $content);
    
    // Pattern 2: fetch('../../student/update_progress.php', { method: 'POST', body: formData }) with newline
    $pattern2 = "/fetch\s*\(\s*['\"]\.\.\/\.\.\/student\/update_progress\.php['\"],\s*\{\s*method:\s*['\"]POST['\"],\s*body:\s*formData\s*\n\s*\}\)/s";
    $replacement2 = "fetch('../../student/update_progress.php', {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })";
    
    $content = preg_replace($pattern2, $replacement2, $content);
    
    // Pattern 3: fetch with method on separate line
    $pattern3 = "/fetch\s*\(\s*['\"]\.\.\/\.\.\/student\/update_progress\.php['\"],\s*\{\s*method:\s*['\"]POST['\"],\s*body:\s*formData\s*\}\s*\)/s";
    $replacement3 = "fetch('../../student/update_progress.php', {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })";
    
    $content = preg_replace($pattern3, $replacement3, $content);
    
    if ($content !== $originalContent) {
        file_put_contents($indexPath, $content);
        $fixedFiles++;
        echo "Fixed: " . basename($courseDir) . "\n";
    }
}

echo "\nTotal files fixed: $fixedFiles\n";

