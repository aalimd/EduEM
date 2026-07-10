<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

/**
 * Script to add keyboard navigation (arrow keys) to all course files
 * Adds arrow key support to existing keydown event listeners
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
    
    // Pattern to match the keydown listener that only handles copy protection
    $pattern = '/document\.addEventListener\(\'keydown\',\s*function\s*\(e\)\s*\{\s*if\s*\(e\.ctrlKey\s*\|\|\s*e\.metaKey\)\s*\{\s*switch\s*\(e\.key\)\s*\{[^}]*case\s*[\'"]c[\'"]:[^}]*case\s*[\'"]C[\'"]:[^}]*case\s*[\'"]s[\'"]:[^}]*case\s*[\'"]S[\'"]:[^}]*case\s*[\'"]u[\'"]:[^}]*case\s*[\'"]U[\'"]:[^}]*e\.preventDefault\(\);[^}]*alert\([^)]+\);[^}]*break;[^}]*\}[^}]*\}[^}]*\}\);/s';
    
    // Replacement with keyboard navigation added
    $replacement = 'document.addEventListener(\'keydown\', function (e) {
            // Don\'t interfere with input fields or textareas
            if (e.target.tagName === \'INPUT\' || e.target.tagName === \'TEXTAREA\' || e.target.isContentEditable) {
                return;
            }

            // Arrow keys for navigation
            if (e.key === \'ArrowRight\' || e.key === \'ArrowDown\') {
                e.preventDefault();
                nextSlide();
                return;
            }
            if (e.key === \'ArrowLeft\' || e.key === \'ArrowUp\') {
                e.preventDefault();
                prevSlide();
                return;
            }
            if (e.key === \'Home\') {
                e.preventDefault();
                showSlide(1);
                return;
            }
            if (e.key === \'End\') {
                e.preventDefault();
                showSlide(totalSlides);
                return;
            }

            // Copy protection
            if (e.ctrlKey || e.metaKey) {
                switch (e.key) {
                    case \'c\':
                    case \'C\':
                    case \'s\':
                    case \'S\':
                    case \'u\':
                    case \'U\':
                        e.preventDefault();
                        alert(\'Copying content is disabled.\');
                        break;
                }
            }
        });';
    
    $newContent = preg_replace($pattern, $replacement, $content);
    
    if ($newContent !== $content) {
        file_put_contents($indexPath, $newContent);
        $fixedFiles++;
        echo "Fixed: " . basename($courseDir) . "\n";
    }
}

echo "\nTotal files fixed: $fixedFiles\n";

