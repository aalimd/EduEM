<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Codebase static analyzer — admin / CLI only.
 */
if (PHP_SAPI !== 'cli') {
    require_once __DIR__ . '/includes/auth.php';
    checkRole('admin');
    requireFullActivation();
    header('Content-Type: text/plain; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
}

// Simple PHP analyzer for EduBasic codebase
$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator(__DIR__)
);

$functions = [];
$emptyCatches = [];
$todos = [];
$sqlInjections = [];
$missingRequires = [];

foreach ($iterator as $file) {
    if ($file->isDir())
        continue;
    $path = $file->getPathname();

    // Skip vendor, git, and this script
    if (str_contains($path, '/vendor/') || str_contains($path, '/.git/') || basename($path) === 'audit.php')
        continue;

    if (pathinfo($path, PATHINFO_EXTENSION) === 'php') {
        $content = file_get_contents($path);
        $relPath = str_replace(__DIR__ . '/', '', $path);

        // 1. Find functions map
        if (preg_match_all('/function\s+([a-zA-Z0-9_]+)\s*\(/i', $content, $matches)) {
            foreach ($matches[1] as $funcName) {
                // Ignore anonymous functions or common class methods by context (basic check)
                if (in_array(strtolower($funcName), ['__construct', 'render', 'execute', 'getid', 'query']))
                    continue;

                if (!isset($functions[$funcName])) {
                    $functions[$funcName] = [];
                }
                if (!in_array($relPath, $functions[$funcName])) {
                    $functions[$funcName][] = $relPath;
                }
            }
        }

        // 2. Find Empty catches (silent failures)
        if (preg_match('/catch\s*\([^)]+\)\s*\{\s*\}/is', $content)) {
            $emptyCatches[] = $relPath;
        }

        // 3. Find TODOs/FIXMEs
        if (preg_match_all('/(TODO|FIXME):?\s*([^\n\r]*)/i', $content, $todoMatches)) {
            foreach ($todoMatches[2] as $todo) {
                $todos[] = "$relPath: " . trim($todo);
            }
        }

        // 4. Basic SQL Injection check (concat/interpolation in queries)
        // Look for $db->query("... $var ...") or SELECT ... " . $var
        if (preg_match('/->(?:query|prepare|exec)\s*\(\s*["\'][^"\']*?(?:\$[a-zA-Z0-9_]+|\.\s*\$[a-zA-Z0-9_]+)/i', $content, $sqlMatches)) {
            if (str_contains($content, '->prepare') && str_contains($content, 'execute([')) {
                // likely safe, using prepared statement correctly
            } else {
                $sqlInjections[] = "$relPath (Line matching: " . substr(str_replace("\n", ' ', $sqlMatches[0]), 0, 50) . "...)";
            }
        }

        // 5. Find require/include statements pointing to files that don't exist
        if (preg_match_all('/(?<![a-zA-Z0-9_$])(?:require|include)(?:_once)?\s*\(?\s*[\'"]([^\'"]+)[\'"]\s*\)?\s*;/i', $content, $reqMatches)) {
            foreach ($reqMatches[1] as $target) {
                if (str_contains($target, '$') || str_contains($target, '{')) {
                    continue; // dynamic path — cannot verify statically
                }
                $candidate = $target;
                if (str_starts_with($candidate, '__DIR__')) {
                    continue;
                }
                if ($candidate[0] === '/') {
                    continue;
                }
                $resolved = realpath(dirname($path) . '/' . $candidate);
                if ($resolved === false) {
                    $missingRequires[] = "$relPath -> $target";
                }
            }
        }
    }
}

// Filter to only actual duplicates (found in >1 file)
$duplicates = array_filter($functions, function ($paths) {
    return count($paths) > 1;
});

echo "=== Potential Duplicate Functions (Conflicts if both included) ===\n";
if (empty($duplicates))
    echo "None found.\n";
foreach ($duplicates as $func => $paths) {
    echo "[$func] found in:\n";
    foreach ($paths as $p)
        echo "  - $p\n";
}

echo "\n=== Empty Catch Blocks (Silent Failures) ===\n";
if (empty($emptyCatches))
    echo "None found.\n";
foreach (array_unique($emptyCatches) as $p) {
    echo "  - $p\n";
}

echo "\n=== Possible SQL Injection Risks (Unprepared Variables) ===\n";
if (empty($sqlInjections))
    echo "None found.\n";
foreach (array_unique($sqlInjections) as $p) {
    echo "  - $p\n";
}

echo "\n=== Pending TODOs and FIXMEs ===\n";
if (empty($todos))
    echo "None found.\n";
foreach ($todos as $t) {
    echo "  - $t\n";
}

echo "\n=== Missing Require/Include Targets ===\n";
$missingRequires = array_values(array_unique($missingRequires));
if (empty($missingRequires))
    echo "None found.\n";
foreach ($missingRequires as $m) {
    echo "  - $m\n";
}
