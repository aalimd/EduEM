<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * CSP readiness audit.
 *
 * Scans app templates for anything that would break under the nonce-only
 * script-src policy (no 'unsafe-inline'):
 *   - inline <script> blocks without a nonce attribute;
 *   - inline on* event handlers (onclick=, onchange=, …);
 *   - javascript: URLs.
 *
 * Exit code 1 if any are found (used by CI / local verification).
 */

declare(strict_types=1);

$root = dirname(__DIR__, 2);

// Directories that are scanned for app-facing templates.
$scanRoots = [
    '', 'admin', 'auth', 'student', 'instructor', 'mentor', 'supervisor',
    'certificates', 'forums', 'uploads', 'includes', 'courses',
];

$skipPatterns = [
    '#/(vendor|node_modules|release|backups|logs|tmp)/#',
    '#/tests/#',
];

$onHandlerNames = 'click|change|submit|load|input|keyup|keydown|keypress|mouseover|mouseout|mouseenter|mouseleave|focus|blur|error|dblclick|contextmenu|scroll|touchstart|touchend|touchmove|drag|drop|dragover|dragstart|dragend|animationend|transitionend|loadstart|play|pause|ended|reset|select|wheel';

$problems = [];

$files = [];
foreach ($scanRoots as $dir) {
    $base = $dir === '' ? $root : $root . '/' . $dir;
    if (!is_dir($base)) {
        continue;
    }
    $rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base, FilesystemIterator::SKIP_DOTS));
    foreach ($rii as $f) {
        if (!$f->isFile() || !str_ends_with($f->getFilename(), '.php')) {
            continue;
        }
        $files[$f->getPathname()] = true;
    }
}

foreach (array_keys($files) as $path) {
    foreach ($skipPatterns as $sp) {
        if (preg_match($sp, $path)) {
            continue 2;
        }
    }

    $src = file_get_contents($path);
    if ($src === false) {
        continue;
    }

    // Only audit templates that actually render an HTML document (or a fragment
    // used as one). Pure logic/security helpers legitimately contain these
    // tokens inside regexes and strings (e.g. stripping `javascript:` URLs) and
    // are not rendered output, so scanning them yields only false positives.
    $hasHtmlDoc = preg_match('/<!DOCTYPE\s+html|<html[\s>]/i', $src) === 1;
    $hasHtmlFragment = preg_match('/<(div|section|form|button|input|select|textarea|a|table|nav|main|header|footer|span)\b/i', $src) === 1;
    if (!$hasHtmlDoc && !$hasHtmlFragment) {
        continue;
    }
    // Skip files that are clearly PHP-library wrappers even if they contain a
    // stray tag-looking string.
    if (preg_match('#/PHPMailer/#', $path)) {
        continue;
    }

    $rel = str_replace($root . '/', '', $path);

    // Strip PHP and HTML comments so tokens mentioned in comments (e.g. a note
    // saying "replaces onclick=…") do not count as real usage. Keep line count
    // stable by replacing comment bodies with spaces.
    $scan = preg_replace('#/\*.*?\*/#s', ' ', $src);
    $scan = preg_replace('#(^|\s)//[^\n]*#', '$1', (string) $scan);
    $scan = preg_replace('#<!--.*?-->#s', ' ', (string) $scan);
    $src = is_string($scan) ? $scan : $src;

    // Inline <script> tags (no src=) must carry a nonce.
    if (preg_match_all('/<script(?![^>]*\bsrc\s*=)([^>]*)>/i', $src, $m)) {
        foreach ($m[1] as $attrs) {
            $hasNonce = stripos($attrs, 'nonce=') !== false
                || strpos($attrs, 'cspNonceAttr') !== false;
            if (!$hasNonce) {
                // Count the line for reporting.
                $pos = strpos($src, $attrs);
                $line = $pos !== false ? substr_count(substr($src, 0, $pos), "\n") + 1 : 0;
                $problems[] = sprintf('%s:%d  inline <script> missing nonce', $rel, $line);
            }
        }
    }

    // on* handlers.
    if (preg_match_all('/\bon(?:' . $onHandlerNames . ')\s*=\s*["\']/i', $src, $m, PREG_OFFSET_CAPTURE)) {
        foreach ($m[0] as $hit) {
            $line = substr_count(substr($src, 0, $hit[1]), "\n") + 1;
            $problems[] = sprintf('%s:%d  inline on* handler (needs CSP-safe rewrite)', $rel, $line);
        }
    }

    // javascript: URLs.
    if (preg_match_all('/javascript:\s*/i', $src, $m, PREG_OFFSET_CAPTURE)) {
        foreach ($m[0] as $hit) {
            $line = substr_count(substr($src, 0, $hit[1]), "\n") + 1;
            $problems[] = sprintf('%s:%d  javascript: URL', $rel, $line);
        }
    }
}

if ($problems === []) {
    echo "CSP audit OK — no unsafe inline script, on* handler or javascript: URL in app templates.\n";
    exit(0);
}

echo "CSP audit FAILED — " . count($problems) . " issue(s):\n";
foreach ($problems as $p) {
    echo '  - ' . $p . "\n";
}
exit(1);
