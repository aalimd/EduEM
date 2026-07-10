<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

/**
 * Script to fix all courses missing CURRENT_COURSE_ID JavaScript setup
 *
 * This script will scan all course index.php files and add the missing
 * JavaScript setup (CURRENT_COURSE_ID and keyboard handlers) to courses that don't have it.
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

    // Check if file already has CURRENT_COURSE_ID
    if (strpos($content, 'CURRENT_COURSE_ID') !== false) {
        continue; // Already has the setup
    }

    // Find the body tag and add the JavaScript setup after it
    $bodyPattern = '/(<body[^>]*>)/';
    if (preg_match($bodyPattern, $content, $matches)) {
        $bodyTag = $matches[1];

        // Create the JavaScript setup to add
        $jsSetup = "\n    <script>\n        const CURRENT_COURSE_ID = Number(getComputedStyle(document.documentElement).getPropertyValue('--course-id')) || <?php echo (int)(\$course_id ?? 0); ?>;\n\n        document.addEventListener('keydown', function (e) {\n            if (e.ctrlKey || e.metaKey) {\n                switch (e.key) {\n                    case 'c':\n                    case 'C':\n                    case 's':\n                    case 'S':\n                    case 'u':\n                    case 'U':\n                        e.preventDefault();\n                        alert('Copying content is disabled.');\n                        break;\n                }\n            }\n        });\n    </script>";

        // Replace the body tag with body tag + JS setup
        $replacement = $bodyTag . $jsSetup;
        $newContent = preg_replace($bodyPattern, $replacement, $content, 1);

        // Check if there's a duplicate keyboard handler at the end that needs to be removed
        if (strpos($newContent, 'document.addEventListener(\'keydown\', function (e) {') !== false &&
            substr_count($newContent, 'document.addEventListener(\'keydown\', function (e) {') > 1) {

            // Find and remove the duplicate keyboard handler at the end
            $pattern = '/(\s+document\.addEventListener\(\'keydown\', function \(e\) \{\s+if \(e\.ctrlKey \|\| e\.metaKey\) \{\s+switch \(e\.key\) \{\s+case \'c\':\s+case \'C\':\s+case \'s\':\s+case \'S\':\s+case \'u\':\s+case \'U\':\s+e\.preventDefault\(\);\s+alert\(\'Copying content is disabled\.\'\);\s+break;\s+\}\s+\}\s+\}\);\s+)<\/script>\s+<\/script>/s';

            if (preg_match($pattern, $newContent)) {
                $newContent = preg_replace($pattern, "\n    </script>", $newContent);
            }
        }

        // Write the fixed content back to the file
        if (file_put_contents($indexPath, $newContent)) {
            echo "Fixed JavaScript setup in: " . basename($courseDir) . "\n";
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
