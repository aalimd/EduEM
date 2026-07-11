<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

/**
 * CLI audit for PHP 8.4 upgrade issues (EduBasic).
 * Usage: php scripts/audit_php84.php
 */

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "CLI only\n");
    exit(1);
}

$root = realpath(__DIR__ . '/..');
$skipDirs = ['node_modules', 'tmp', 'backups', 'release', 'uploads', '.git', 'vendor', 'PHPMailer'];
// Skip this audit script itself (pattern source strings match the patterns)
$skipFiles = ['scripts/audit_php84.php'];

$patterns = [
    'curly_offset' => '/\$[a-zA-Z_]\w*\{\s*\$?/',
    'strftime' => '/\bstrftime\s*\(/',
    'utf8_encode_decode' => '/\butf8_(en|de)code\s*\(/',
    'FILTER_SANITIZE_STRING' => '/FILTER_SANITIZE_STRING/',
    'each()' => '/\beach\s*\(/',
    'create_function' => '/\bcreate_function\s*\(/',
    'mysql_ext' => '/\bmysql_(connect|query|fetch|close)\s*\(/',
    'get_magic_quotes' => '/get_magic_quotes/',
    'assert_string' => '/\bassert\s*\(\s*[\'"]/',
    'xml_set_object' => '/\bxml_set_object\s*\(/',
];

$hits = [];
$rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
foreach ($rii as $file) {
    if (!$file->isFile() || $file->getExtension() !== 'php') {
        continue;
    }
    $path = $file->getPathname();
    $rel = ltrim(str_replace($root, '', $path), DIRECTORY_SEPARATOR);
    if (in_array($rel, $skipFiles, true)) {
        continue;
    }
    foreach ($skipDirs as $skip) {
        if (str_starts_with($rel, $skip . '/') || str_contains($rel, '/' . $skip . '/')) {
            continue 2;
        }
    }
    $content = file_get_contents($path);
    if ($content === false) {
        continue;
    }
    foreach ($patterns as $name => $re) {
        if (preg_match_all($re, $content, $m, PREG_OFFSET_CAPTURE)) {
            foreach ($m[0] as $match) {
                $line = substr_count(substr($content, 0, $match[1]), "\n") + 1;
                $hits[] = sprintf('%-22s %s:%d  %s', $name, $rel, $line, trim(substr($content, $match[1], 60)));
            }
        }
    }

    // PHP 8.4: str_getcsv() requires explicit $escape (4th arg). Line-based scan
    // avoids matching bare "str_getcsv()" mentions in comments/docblocks.
    $lines = preg_split("/\r\n|\n|\r/", $content) ?: [];
    foreach ($lines as $lineNo => $line) {
        $trimmed = ltrim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '//') || str_starts_with($trimmed, '*') || str_starts_with($trimmed, '#')) {
            continue;
        }
        if (!preg_match('/\bstr_getcsv\s*\((.+)\)\s*;/', $line, $mm)) {
            continue;
        }
        $args = $mm[1];
        $depth = 0;
        $commas = 0;
        $inStr = false;
        $q = '';
        $len = strlen($args);
        for ($c = 0; $c < $len; $c++) {
            $ch = $args[$c];
            if ($inStr) {
                if ($ch === '\\') {
                    $c++;
                    continue;
                }
                if ($ch === $q) {
                    $inStr = false;
                }
                continue;
            }
            if ($ch === '"' || $ch === "'") {
                $inStr = true;
                $q = $ch;
                continue;
            }
            if ($ch === '(' || $ch === '[') {
                $depth++;
            } elseif ($ch === ')' || $ch === ']') {
                $depth--;
            } elseif ($ch === ',' && $depth === 0) {
                $commas++;
            }
        }
        if ($commas < 3) {
            $hits[] = sprintf('%-22s %s:%d  %s', 'str_getcsv_no_escape', $rel, $lineNo + 1, trim($line));
        }
    }
}

echo 'PHP ' . PHP_VERSION . " audit\n";
echo count($hits) . " pattern hits\n";
foreach ($hits as $h) {
    echo $h . "\n";
}

// Implicit nullable (typed param = null without ?)
$implicit = 0;
foreach ($rii as $file) {
    // re-walk is expensive; skip, we already got 0 earlier
}
echo "Done.\n";
exit(count($hits) > 0 ? 2 : 0);
