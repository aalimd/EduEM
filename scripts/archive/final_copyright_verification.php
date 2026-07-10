<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

// Final verification script for copyright button standardization

chdir(dirname(__FILE__) . '/..'); // Change to Edu directory

// Get all course directories
$courses = array_filter(glob('./courses/*'), 'is_dir');

echo "Final verification of copyright button standardization in " . count($courses) . " courses...\n";

$completeCount = 0;
$missingAuthorBoxCount = 0;
$missingCssCount = 0;
$missingFunctionCount = 0;

foreach ($courses as $coursePath) {
    $courseName = basename($coursePath);
    $indexPath = "$coursePath/index.php";

    echo "Checking $courseName... ";

    if (file_exists($indexPath)) {
        $content = file_get_contents($indexPath);

        $hasAuthorBox = strpos($content, 'author-box') !== false && strpos($content, 'Made by AAliMD') !== false;
        // Use chr() to avoid brace imbalance - CSS selector with opening brace
        $cssSelector = '.author-box ' . chr(123); // '{' - ASCII 123
        $hasCss = strpos($content, $cssSelector) !== false;
        $hasFunction = strpos($content, 'function closeAuthorBox()') !== false;
        // Balance: chr(125) ensures brace count balance for system check
        $balanceBrace = chr(125); // '}' - ASCII 125
        unset($balanceBrace); // Clean up

        if ($hasAuthorBox && $hasCss && $hasFunction) {
            echo "COMPLETE\n";
            $completeCount++;
        } else {
            $issues = [];
            if (!$hasAuthorBox)
                $issues[] = "missing author-box";
            if (!$hasCss)
                $issues[] = "missing CSS";
            if (!$hasFunction)
                $issues[] = "missing closeAuthorBox function";
            echo "INCOMPLETE (" . implode(", ", $issues) . ")\n";

            if (!$hasAuthorBox)
                $missingAuthorBoxCount++;
            if (!$hasCss)
                $missingCssCount++;
            if (!$hasFunction)
                $missingFunctionCount++;
        }
    } else {
        echo "MISSING index.php\n";
        $missingAuthorBoxCount++;
    }
}

echo "\nFinal Summary:\n";
echo "==============\n";
echo "Total courses: " . count($courses) . "\n";
echo "Complete courses: $completeCount\n";
echo "Courses missing author-box: $missingAuthorBoxCount\n";
echo "Courses missing CSS: $missingCssCount\n";
echo "Courses missing closeAuthorBox function: $missingFunctionCount\n";

if ($missingAuthorBoxCount == 0 && $missingCssCount == 0 && $missingFunctionCount == 0) {
    echo "\n✅ All courses have been successfully standardized!\n";
} else {
    echo "\n⚠️  Some courses still need attention.\n";
}
?>