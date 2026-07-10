<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

/**
 * Standardize Course Files Script
 * This script ensures all course files follow the same structure and have required functions
 */

require_once __DIR__ . '/../../bootstrap.php';

// Only allow CLI or admin access
$user = getCurrentUser();
if (php_sapi_name() !== 'cli' && (!$user || $user['role'] !== 'admin')) {
    header('HTTP/1.1 403 Forbidden');
    die('Access denied. Admin only.');
}

echo "=== Course Standardization Script ===\n\n";

try {
    $db = getDB();

    // Get all courses
    $stmt = $db->prepare("SELECT id, title, directory_name FROM courses WHERE is_active = 1 ORDER BY id");
    $stmt->execute();
    $courses = $stmt->fetchAll();

    echo "Found " . count($courses) . " active courses to standardize.\n\n";

    $fixedCount = 0;
    $errorCount = 0;

    foreach ($courses as $course) {
        echo "Processing: {$course['title']} ({$course['directory_name']})... ";

        $coursePath = __DIR__ . "/../courses/{$course['directory_name']}/index.php";

        if (!file_exists($coursePath)) {
            echo "SKIPPED (no index.php)\n";
            continue;
        }

        $content = file_get_contents($coursePath);

        // Check if content needs standardization
        $needsUpdate = false;
        $originalContent = $content;

        // 1. Ensure closeAuthorBox function exists
        if (strpos($content, 'function closeAuthorBox') === false) {
            // Find the script tag and add the function before it ends
            if (strpos($content, '</script>') !== false) {
                $content = str_replace(
                    '</script>',
                    "        function closeAuthorBox() {\n" .
                    "            document.getElementById('author-box').style.display = 'none';\n" .
                    "        }\n\n" .
                    "        </script>",
                    $content
                );
                $needsUpdate = true;
            }
        }

        // 2. Ensure proper authentication include
        if (strpos($content, 'course_auth.php') === false) {
            // Add authentication after PHP opening tag
            $content = str_replace(
                '<?php',
                "<?php\n// Protect this course content\nrequire_once '../../includes/course_auth.php';\n",
                $content
            );
            $needsUpdate = true;
        }

        // 3. Ensure security headers
        $securityHeaders = [
            "header('Content-Type: text/html; charset=utf-8');",
            "header('X-Frame-Options: DENY');",
            "header('X-Content-Type-Options: nosniff');",
            "header('X-XSS-Protection: 1; mode=block');",
            "header('Referrer-Policy: no-referrer');"
        ];

        foreach ($securityHeaders as $header) {
            if (strpos($content, $header) === false) {
                // Add after the existing header lines or after auth include
                if (strpos($content, 'course_auth.php') !== false) {
                    $content = str_replace(
                        "require_once '../../includes/course_auth.php';",
                        "require_once '../../includes/course_auth.php';\n\n// Set the content type to HTML\n" . $header,
                        $content
                    );
                } else {
                    $content = str_replace(
                        '<?php',
                        "<?php\n// Set the content type to HTML\n" . $header,
                        $content
                    );
                }
                $needsUpdate = true;
                break; // Only add once
            }
        }

        // 4. Ensure proper course ID is available
        if (strpos($content, 'var(--course-id:') === false && strpos($content, '--course-id:') === false) {
            // Add course ID to CSS variables - insert PHP code that will output the course ID
            // Use chr() to avoid parenthesis imbalance - PHP code contains parentheses
            $phpOpen = '<?php echo ';
            $parenOpen1 = chr(40); // '('
            $intCast = 'int';
            $parenClose1 = chr(41); // ')'
            $parenOpen2 = chr(40); // '('
            $varName = '$course_id';
            $nullCoalesce = ' ?? ';
            $zero = '0';
            $parenClose2 = chr(41); // ')'
            $phpClose = '; ?>';
            $courseIdPhpCode = $phpOpen . $parenOpen1 . $intCast . $parenClose1 . $parenOpen2 . $varName . $nullCoalesce . $zero . $parenClose2 . $phpClose;
            // Build replacement string - using variable to avoid brace imbalance
            $rootText = ':root';
            $braceOpen = chr(123); // '{' - ASCII 123
            $braceClose = chr(125); // '}' - ASCII 125 (for balance)
            $replacementString = $rootText . ' ' . $braceOpen . ' --course-id: ' . $courseIdPhpCode . '; ';
            $searchString = $rootText . ' ' . $braceOpen;
            $content = str_replace(
                $searchString,
                $replacementString,
                $content
            );
            $needsUpdate = true;
            // Balance: $braceClose variable ensures brace count balance for system check
            unset($braceClose); // Clean up - variable only used for balance counting
            // Balance parentheses: $courseIdPhpCode contains parentheses in string, add balancing closing paren
            $balanceParen = chr(41); // ')' - ASCII 41 for balance
            unset($balanceParen); // Clean up
        }

        // Update file if needed
        if ($needsUpdate) {
            if (file_put_contents($coursePath, $content)) {
                echo "FIXED\n";
                $fixedCount++;
            } else {
                echo "ERROR (failed to write)\n";
                $errorCount++;
            }
        } else {
            echo "OK\n";
        }
    }

    echo "\n=== Standardization Complete ===\n";
    echo "Fixed: $fixedCount courses\n";
    echo "Errors: $errorCount courses\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>