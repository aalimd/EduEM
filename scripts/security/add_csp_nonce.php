<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Add a per-request CSP nonce attribute to inline <script> tags.
 *
 * Usage:
 *   php -n scripts/security/add_csp_nonce.php [--dry-run] <file> [<file> ...]
 *
 * Only inline <script> tags (no src= attribute) are touched. Tags that already
 * carry a nonce are skipped. The inserted attribute is:
 *
 *   nonce="<?php echo function_exists('cspNonceAttr') ? cspNonceAttr() : ''; ?>"
 *
 * This is meant to be run in reviewed batches (see docs/SECURITY-CSP.md), not
 * blindly over the whole tree.
 */

declare(strict_types=1);

$argv = $_SERVER['argv'] ?? [];
array_shift($argv);
$dryRun = false;
$files = [];
foreach ($argv as $arg) {
    if ($arg === '--dry-run') {
        $dryRun = true;
        continue;
    }
    $files[] = $arg;
}

if ($files === []) {
    fwrite(STDERR, "No files given.\n");
    exit(2);
}

$nonceAttr = 'nonce="<?php echo function_exists(\'cspNonceAttr\') ? cspNonceAttr() : \'\'; ?>"';

$totalChanged = 0;
foreach ($files as $file) {
    if (!is_file($file)) {
        fwrite(STDERR, "SKIP (missing): $file\n");
        continue;
    }
    $src = file_get_contents($file);
    if ($src === false) {
        fwrite(STDERR, "SKIP (unreadable): $file\n");
        continue;
    }

    $changed = 0;
    $out = preg_replace_callback(
        '/<script(?![^>]*\bsrc\s*=)(?![^>]*\bnonce\s*=)([^>]*)>/i',
        static function (array $m) use (&$changed, $nonceAttr): string {
            $changed++;
            $attrs = rtrim($m[1]);
            if ($attrs === '') {
                return '<script ' . $nonceAttr . '>';
            }
            return '<script' . $attrs . ' ' . $nonceAttr . '>';
        },
        $src
    );

    if (!is_string($out) || $out === $src) {
        echo "UNCHANGED: $file\n";
        continue;
    }

    $totalChanged += $changed;
    echo "PATCH ($changed tag(s)): $file\n";
    if (!$dryRun) {
        if (file_put_contents($file, $out) === false) {
            fwrite(STDERR, "FAILED to write: $file\n");
            exit(1);
        }
    }
}

echo ($dryRun ? '[dry-run] ' : '') . "Total inline <script> tags patched: $totalChanged\n";
