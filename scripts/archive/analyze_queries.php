<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

/**
 * Quick Win Optimization Script
 * Scans codebase for SELECT * queries and generates optimization report
 */

// Change to project root
chdir(__DIR__ . '/..');

echo "=== SELECT * Query Analyzer ===\n\n";

// Directories to scan
$directories = [
    'admin',
    'instructor',
    'student',
    'auth',
    'includes'
];

$totalQueries = 0;
$fileResults = [];

foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        continue;
    }

    $files = glob($dir . '/*.php');

    foreach ($files as $file) {
        $content = file_get_contents($file);

        // Find SELECT * queries
        if (preg_match_all('/SELECT\s+\*\s+FROM/i', $content, $matches, PREG_OFFSET_CAPTURE)) {
            $count = count($matches[0]);
            $totalQueries += $count;

            $fileResults[] = [
                'file' => $file,
                'count' => $count,
                'priority' => determinePriority($file)
            ];
        }
    }
}

// Sort by priority and count
usort($fileResults, function ($a, $b) {
    if ($a['priority'] !== $b['priority']) {
        return $a['priority'] - $b['priority'];
    }
    return $b['count'] - $a['count'];
});

// Display results
echo "Total SELECT * queries found: {$totalQueries}\n\n";
echo "Files by priority:\n";
echo str_repeat('=', 80) . "\n";

$priorityLabels = ['Critical', 'High', 'Medium', 'Low'];

foreach ($fileResults as $result) {
    $priority = $priorityLabels[$result['priority']] ?? 'Unknown';
    printf(
        "[%s] %s - %d queries\n",
        $priority,
        $result['file'],
        $result['count']
    );
}

echo "\n" . str_repeat('=', 80) . "\n";
echo "\nTop 10 files to optimize first:\n";
echo str_repeat('-', 80) . "\n";

$top10 = array_slice($fileResults, 0, 10);
foreach ($top10 as $i => $result) {
    printf(
        "%d. %s (%d queries)\n",
        $i + 1,
        basename($result['file']),
        $result['count']
    );
}

echo "\n";

/**
 * Determine optimization priority based on file location and usage
 */
function determinePriority($file)
{
    // Critical: Frequently accessed pages
    if (preg_match('/(dashboard|course_auth|login|register)\.php/', $file)) {
        return 0; // Critical
    }

    // High: Student and instructor features
    if (preg_match('/(student|instructor)\//', $file)) {
        return 1; // High
    }

    // Medium: Admin features
    if (preg_match('/admin\//', $file)) {
        return 2; // Medium
    }

    // Low: Other files
    return 3; // Low
}

// Generate optimization suggestions
echo "\nOptimization Suggestions:\n";
echo str_repeat('=', 80) . "\n";
echo "1. Run: mysql -u root -p edu_platform_local < config/quick_win_indexes.sql\n";
echo "2. Optimize top 10 files listed above\n";
echo "3. Test performance improvements\n";
echo "4. Deploy to staging for verification\n";
echo "\n";
?>