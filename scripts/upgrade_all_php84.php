<?php
declare(strict_types=1);

/**
 * Batch PHP 8.4 modernization for every application PHP file.
 *
 * SAFE transforms only (htmlspecialchars rewriting is intentionally excluded —
 * nested parentheses / casts break naive regexes).
 *
 * - Upgrade marker (idempotent)
 * - PHP_SAPI → PHP_SAPI
 * - Simple str_contains($h, 'literal') → str_contains (literal needles only)
 *
 * Usage: php scripts/upgrade_all_php84.php [--dry-run]
 */

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "CLI only\n");
    exit(1);
}

$root = realpath(__DIR__ . '/..');
$dry = in_array('--dry-run', $argv, true);

$skipDirs = [
    'node_modules', 'tmp', 'backups', 'release', 'vendor', '.git',
    'includes/PHPMailer',
];

$marker = 'PHP 8.4+ runtime target';
$report = [
    'scanned' => 0,
    'changed' => 0,
    'skipped' => 0,
    'files' => [],
];

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)
);

foreach ($iterator as $file) {
    if (!$file->isFile() || strtolower($file->getExtension()) !== 'php') {
        continue;
    }

    $abs = $file->getPathname();
    $rel = ltrim(str_replace($root, '', $abs), DIRECTORY_SEPARATOR);
    $rel = str_replace('\\', '/', $rel);

    foreach ($skipDirs as $skip) {
        if ($rel === $skip || str_starts_with($rel, rtrim($skip, '/') . '/')) {
            $report['skipped']++;
            continue 2;
        }
    }

    if (str_contains($rel, '/PHPMailer/')) {
        $report['skipped']++;
        continue;
    }

    $report['scanned']++;
    $original = file_get_contents($abs);
    if ($original === false) {
        continue;
    }

    $content = $original;
    $changes = [];

    $new = preg_replace('/\bphp_sapi_name\s*\(\s*\)/', 'PHP_SAPI', $content);
    if (is_string($new) && $new !== $content) {
        $content = $new;
        $changes[] = 'php_sapi_name→PHP_SAPI';
    }

    // Only literal-string needles (single or double quoted) — avoids variable-order footguns
    $new = preg_replace(
        "/strpos\s*\(\s*([^,]+),\s*('(?:\\\\'|[^'])*'|\"(?:\\\\\"|[^\"])*\")\s*\)\s*!==\s*false/",
        'str_contains($1, $2)',
        $content
    );
    if (is_string($new) && $new !== $content) {
        $content = $new;
        $changes[] = 'str_contains';
    }

    $new = preg_replace(
        "/strpos\s*\(\s*([^,]+),\s*('(?:\\\\'|[^'])*'|\"(?:\\\\\"|[^\"])*\")\s*\)\s*===\s*false/",
        '!str_contains($1, $2)',
        $content
    );
    if (is_string($new) && $new !== $content) {
        $content = $new;
        $changes[] = '!str_contains';
    }

    if (!str_contains($content, $marker)) {
        if (preg_match('/^<\?php\s*\n/', $content)) {
            $content = preg_replace(
                '/^<\?php\s*\n/',
                "<?php\n/** @note {$marker} (EduBasic modernization) */\n",
                $content,
                1
            );
            $changes[] = 'upgrade marker';
        } elseif (str_starts_with($content, '<?php')) {
            $content = preg_replace(
                '/^<\?php/',
                "<?php\n/** @note {$marker} (EduBasic modernization) */",
                $content,
                1
            );
            $changes[] = 'upgrade marker';
        }
    }

    if ($content !== $original) {
        // Sanity: must still parse
        $tmp = tempnam(sys_get_temp_dir(), 'eduphp');
        file_put_contents($tmp, $content);
        $out = [];
        $code = 0;
        exec(escapeshellarg(PHP_BINARY) . ' -l ' . escapeshellarg($tmp) . ' 2>&1', $out, $code);
        @unlink($tmp);
        if ($code !== 0) {
            echo "SKIP (would break parse): $rel\n";
            continue;
        }

        $report['changed']++;
        $report['files'][] = $rel . ' [' . implode(', ', $changes) . ']';
        if (!$dry) {
            file_put_contents($abs, $content);
        }
    }
}

echo ($dry ? "DRY-RUN " : '') . "PHP 8.4 batch upgrade (safe)\n";
echo "Scanned: {$report['scanned']}\n";
echo "Changed: {$report['changed']}\n";
echo "Skipped: {$report['skipped']}\n";

$reportPath = $root . '/reports/php84_batch_upgrade.json';
if (!$dry) {
    if (!is_dir(dirname($reportPath))) {
        @mkdir(dirname($reportPath), 0755, true);
    }
    file_put_contents($reportPath, json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    echo "Report: reports/php84_batch_upgrade.json\n";
}

exit(0);
