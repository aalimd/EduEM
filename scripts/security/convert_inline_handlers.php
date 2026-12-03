<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Convert inline on* handlers to data-csp-on* attributes.
 *
 *   onclick="doThing()"   ->  data-csp-onclick="doThing()"
 *
 * The paired assets/js/csp-inline-compat.js runtime restores identical
 * behaviour (expression evaluated with `this` = element, return false cancels).
 *
 * Usage:
 *   php -n scripts/security/convert_inline_handlers.php [--dry-run] <file> [...]
 *
 * Only double-quoted and single-quoted attribute values are handled. The value
 * is copied verbatim (HTML-entity safe) because the attribute is consumed as a
 * JS expression, exactly like the original handler.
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

$eventNames = 'click|change|submit|load|input|keyup|keydown|keypress|mouseover|mouseout|mouseenter|mouseleave|focus|blur|error|dblclick|contextmenu|scroll|touchstart|touchend|touchmove|drag|drop|dragover|dragstart|dragend|animationend|transitionend|loadstart|play|pause|ended|reset|select|wheel';

$total = 0;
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

    $count = 0;
    // Match  on<event>="..."  or  on<event>='...'  (no attribute value escaping games).
    $out = preg_replace_callback(
        '/\bon(' . $eventNames . ')\s*=\s*"([^"]*)"/i',
        static function (array $m) use (&$count): string {
            $count++;
            return 'data-csp-on' . strtolower($m[1]) . '="' . $m[2] . '"';
        },
        $src
    );
    // Single-quoted variant, only when the value has no embedded double quote.
    if (is_string($out)) {
        $out = preg_replace_callback(
            '/\bon(' . $eventNames . ')\s*=\s*\'([^\']*)\'/i',
            static function (array $m) use (&$count): string {
                $count++;
                return 'data-csp-on' . strtolower($m[1]) . '="' . str_replace('"', '&quot;', $m[2]) . '"';
            },
            $out
        );
    }

    if (!is_string($out) || $out === $src) {
        echo "UNCHANGED: $file\n";
        continue;
    }
    $total += $count;
    echo "PATCH ($count handler(s)): $file\n";
    if (!$dryRun) {
        if (file_put_contents($file, $out) === false) {
            fwrite(STDERR, "FAILED to write: $file\n");
            exit(1);
        }
    }
}

echo ($dryRun ? '[dry-run] ' : '') . "Total handlers converted: $total\n";
