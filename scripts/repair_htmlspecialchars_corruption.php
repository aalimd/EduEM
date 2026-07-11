<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);
/**
 * Repair leftover corruption from an earlier unsafe htmlspecialchars batch rewrite.
 * Safe to re-run (idempotent on already-fixed code).
 */
if (PHP_SAPI !== 'cli') { fwrite(STDERR, "CLI only\n"); exit(1); }
$root = realpath(__DIR__ . '/..');
$skip = ['node_modules','tmp','backups','release','vendor','.git','PHPMailer'];
$fixed = 0;
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
foreach ($it as $file) {
    if (!$file->isFile() || $file->getExtension() !== 'php') continue;
    $path = $file->getPathname();
    $rel = ltrim(str_replace($root, '', $path), DIRECTORY_SEPARATOR);
    $rel = str_replace('\\', '/', $rel);
    foreach ($skip as $s) {
        if ($rel === $s || str_starts_with($rel, $s . '/')) continue 2;
    }
    $orig = file_get_contents($path);
    if ($orig === false || !str_contains($orig, 'ENT_QUOTES')) continue;
    $c = $orig;
    $patterns = [
        "/function_exists\\s*\\(\\s*(['\\\"][^'\\\"]+['\\\"])\\s*,\\s*ENT_QUOTES\\s*\\|\\s*ENT_SUBSTITUTE\\s*,\\s*['\\\"]UTF-8['\\\"]\\s*\\)/" => 'function_exists($1)',
        "/getAppPageTitle\\s*\\(\\s*([^,\\)]+?)\\s*,\\s*ENT_QUOTES\\s*\\|\\s*ENT_SUBSTITUTE\\s*,\\s*['\\\"]UTF-8['\\\"]\\s*\\)/" => 'getAppPageTitle($1)',
        "/getAppTeamLabel\\s*\\(\\s*([^,\\)]+?)\\s*,\\s*ENT_QUOTES\\s*\\|\\s*ENT_SUBSTITUTE\\s*,\\s*['\\\"]UTF-8['\\\"]\\s*\\)/" => 'getAppTeamLabel($1)',
        "/getAppBrandName\\s*\\(\\s*ENT_QUOTES\\s*\\|\\s*ENT_SUBSTITUTE\\s*,\\s*['\\\"]UTF-8['\\\"]\\s*\\)/" => 'getAppBrandName()',
        "/\\bucfirst\\s*\\(\\s*([^,\\)]+?)\\s*,\\s*ENT_QUOTES\\s*\\|\\s*ENT_SUBSTITUTE\\s*,\\s*['\\\"]UTF-8['\\\"]\\s*\\)/" => 'ucfirst($1)',
        "/\\bjson_encode\\s*\\(\\s*([^,\\)]+?)\\s*,\\s*ENT_QUOTES\\s*\\|\\s*ENT_SUBSTITUTE\\s*,\\s*['\\\"]UTF-8['\\\"]\\s*\\)/" => 'json_encode($1)',
        "/\\btoCleanUrl\\s*\\(\\s*([^,\\)]+?)\\s*,\\s*ENT_QUOTES\\s*\\|\\s*ENT_SUBSTITUTE\\s*,\\s*['\\\"]UTF-8['\\\"]\\s*\\)/" => 'toCleanUrl($1)',
        "/\\bhttp_build_query\\s*\\(\\s*([^,\\)]+?)\\s*,\\s*ENT_QUOTES\\s*\\|\\s*ENT_SUBSTITUTE\\s*,\\s*['\\\"]UTF-8['\\\"]\\s*\\)/" => 'http_build_query($1)',
        "/\\basset_relative_url\\s*\\(\\s*([^,\\)]+?)\\s*,\\s*ENT_QUOTES\\s*\\|\\s*ENT_SUBSTITUTE\\s*,\\s*['\\\"]UTF-8['\\\"]\\s*\\)/" => "asset_relative_url($1, '')",
        "/\\bpwa_asset_url\\s*\\(\\s*([^,\\)]+?)\\s*,\\s*ENT_QUOTES\\s*\\|\\s*ENT_SUBSTITUTE\\s*,\\s*['\\\"]UTF-8['\\\"]\\s*\\)/" => 'pwa_asset_url($1)',
        "/,\\s*ENT_QUOTES\\s*\\|\\s*ENT_SUBSTITUTE\\s*,\\s*['\\\"]UTF-8['\\\"]\\s*,\\s*ENT_QUOTES(?:\\s*\\|\\s*ENT_SUBSTITUTE)?\\s*,\\s*['\\\"]UTF-8['\\\"]\\s*\\)/" => ", ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')",
        "/,\\s*ENT_QUOTES\\s*\\|\\s*ENT_SUBSTITUTE\\s*,\\s*['\\\"]UTF-8['\\\"]\\s*,\\s*ENT_QUOTES\\s*\\)/" => ", ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')",
        "/,\\s*ENT_QUOTES\\s*,\\s*['\\\"]UTF-8['\\\"]\\s*,\\s*ENT_QUOTES\\s*\\|\\s*ENT_SUBSTITUTE\\s*,\\s*['\\\"]UTF-8['\\\"]\\s*\\)/" => ", ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')",
    ];
    foreach ($patterns as $re => $rep) {
        $c = preg_replace($re, $rep, $c) ?? $c;
    }
    if ($c !== $orig) {
        $tmp = tempnam(sys_get_temp_dir(), 'rep');
        file_put_contents($tmp, $c);
        exec(escapeshellarg(PHP_BINARY).' -l '.escapeshellarg($tmp).' 2>&1', $o, $code);
        @unlink($tmp);
        if ($code === 0) {
            file_put_contents($path, $c);
            $fixed++;
            echo "fixed $rel\n";
        } else {
            echo "skip $rel (parse)\n";
        }
    }
}
echo "done fixed=$fixed\n";
