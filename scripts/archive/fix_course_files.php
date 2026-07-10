<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

/**
 * Script to systematically fix common issues in course files
 * Fixes HTML syntax errors, accessibility issues, security enhancements
 */

// Get all course directories
$coursesDir = __DIR__ . '/../courses';
$courseDirs = array_filter(glob($coursesDir . '/*'), 'is_dir');

$fixedFiles = 0;
$errors = [];

foreach ($courseDirs as $courseDir) {
    $indexPath = $courseDir . '/index.php';
    
    // Check if index.php exists
    if (!file_exists($indexPath)) {
        continue;
    }
    
    echo "Processing: " . basename($courseDir) . "\n";
    
    // Read the file content
    $content = file_get_contents($indexPath);
    
    // Fix 1: HTML syntax errors - incorrect closing tags
    $content = str_replace('</icon-container>', '</div>', $content);
    
    // Fix 2: Add accessibility attributes to icon-card elements
    // This is a bit more complex as we need to be careful not to duplicate attributes
    $content = preg_replace_callback(
        '/<div\s+class="icon-card"[^>]*onclick="([^"]+)"[^>]*>/i',
        function($matches) {
            $original = $matches[0];
            $onclick = $matches[1];
            
            // Extract text content to create aria-label
            // This is a simplified approach - in practice, you might want to parse the HTML properly
            if (strpos($original, 'aria-label=') === false && 
                strpos($original, 'role=') === false && 
                strpos($original, 'tabindex=') === false) {
                
                // Extract text content between tags to create descriptive label
                // This is a heuristic approach
                $label = "View details";
                if (strpos($onclick, 'showDetails') !== false) {
                    $label = "View details";
                } elseif (strpos($onclick, 'showPatho') !== false) {
                    $label = "View pathology details";
                } elseif (strpos($onclick, 'showAssessment') !== false) {
                    $label = "View assessment details";
                } elseif (strpos($onclick, 'showResp') !== false) {
                    $label = "View respiratory details";
                } elseif (strpos($onclick, 'showCardiac') !== false) {
                    $label = "View cardiac details";
                } elseif (strpos($onclick, 'showMgmt') !== false) {
                    $label = "View management details";
                } elseif (strpos($onclick, 'showDrug') !== false) {
                    $label = "View drug details";
                }
                
                // Add accessibility attributes
                $modified = rtrim($original, '>') . ' role="button" tabindex="0" aria-label="' . $label . '">';
                return $modified;
            }
            
            return $original;
        },
        $content
    );
    
    // Fix 3: Improve sanitizeHtmlContent function if it exists
    if (strpos($content, 'function sanitizeHtmlContent') !== false) {
        // Replace with improved version
        $improvedSanitizeFunction = '
        function sanitizeHtmlContent(html) {
            // Check if we\'ve already sanitized this content
            if (contentCache[html]) {
                return contentCache[html];
            }
            
            // Simple HTML sanitization - remove dangerous elements and attributes
            const tempDiv = document.createElement(\'div\');
            tempDiv.innerHTML = html;

            // Remove script tags and event handlers
            const scripts = tempDiv.querySelectorAll(\'script\');
            scripts.forEach(script => script.remove());

            // Remove event handler attributes
            const allElements = tempDiv.querySelectorAll(\'*\');
            allElements.forEach(element => {
                const attributes = element.attributes;
                for (let i = attributes.length - 1; i >= 0; i--) {
                    const attr = attributes[i];
                    if (attr.name.startsWith(\'on\') || 
                        attr.name === \'href\' && attr.value.startsWith(\'javascript:\') ||
                        attr.name === \'src\' && attr.value.startsWith(\'javascript:\')) {
                        element.removeAttribute(attr.name);
                    }
                }
            });

            const sanitized = tempDiv.innerHTML;
            contentCache[html] = sanitized; // Cache the result
            return sanitized;
        }';
        
        $content = preg_replace(
            '/function\s+sanitizeHtmlContent\s*\([^}]+\{[^}]+\}/s',
            ltrim($improvedSanitizeFunction),
            $content
        );
    }
    
    // Fix 4: Add error handling to navigation functions
    if (strpos($content, 'function nextSlide') !== false && strpos($content, 'try {') === false) {
        $content = preg_replace(
            '/function nextSlide\(\)\s*\{[^}]+\}/',
            'function nextSlide() {
            try {
                if (currentSlide < totalSlides) {
                    showSlide(currentSlide + 1);
                }
            } catch (error) {
                console.error(\'Error in nextSlide:\', error);
                alert(\'Navigation error. Please refresh the page.\');
            }
        }',
            $content
        );
    }
    
    if (strpos($content, 'function prevSlide') !== false && strpos($content, 'try {') === false) {
        $content = preg_replace(
            '/function prevSlide\(\)\s*\{[^}]+\}/',
            'function prevSlide() {
            try {
                if (currentSlide > 1) {
                    showSlide(currentSlide - 1);
                }
            } catch (error) {
                console.error(\'Error in prevSlide:\', error);
                alert(\'Navigation error. Please refresh the page.\');
            }
        }',
            $content
        );
    }
    
    // Fix 5: Remove duplicate CURRENT_COURSE_ID declarations
    // Count occurrences of const CURRENT_COURSE_ID
    $count = substr_count($content, 'const CURRENT_COURSE_ID');
    if ($count > 1) {
        // Keep only the first occurrence
        $parts = explode('const CURRENT_COURSE_ID', $content);
        $newContent = $parts[0];
        for ($i = 1; $i < count($parts); $i++) {
            if ($i == 1) {
                // Keep the first one
                $newContent .= 'const CURRENT_COURSE_ID' . $parts[$i];
            } else {
                // Remove subsequent declarations
                // This is a simplified approach - in practice you'd want to be more careful
                $newContent .= $parts[$i];
            }
        }
        $content = $newContent;
    }
    
    // Write the fixed content back to the file
    if (file_put_contents($indexPath, $content) !== false) {
        $fixedFiles++;
        echo "  ✓ Fixed\n";
    } else {
        $errors[] = "Failed to write to $indexPath";
        echo "  ✗ Error\n";
    }
}

echo "\n--- Summary ---\n";
echo "Fixed files: $fixedFiles\n";
if (!empty($errors)) {
    echo "Errors:\n";
    foreach ($errors as $error) {
        echo "  - $error\n";
    }
} else {
    echo "No errors encountered\n";
}

echo "\nFix process completed.\n";
?>