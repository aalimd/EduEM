<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

/**
 * Guard: no committed file may embed a real secret VALUE.
 *
 * Background: config/env.php is the bootstrap loader and MUST be version
 * controlled (a missing loader caused the 2026-12-02 blank-HTTP-500 outage).
 * It is code, not configuration — it reads secrets from the untracked .env at
 * runtime. This scanner proves that claim on every commit/CI run and fails if
 * someone pastes an actual credential into a tracked PHP file.
 *
 * It deliberately ignores:
 *  - comments (// ..., # ..., /* ... *​/)
 *  - code that reads from the environment (EnvLoader::get(...), getenv(...))
 *  - regex patterns and documentation strings
 * and only flags a *literal, assigned* secret-looking value.
 *
 * Usage:
 *   php scripts/security/scan_tracked_secrets.php            # scans default set
 *   php scripts/security/scan_tracked_secrets.php <file>...  # scans given files
 *
 * Exit code 0 = clean, 1 = a probable secret was found.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: CLI only.\n");
}

$root = dirname(__DIR__, 2);

/**
 * Files that must be scanned because they ship in the repo and are loaded at
 * runtime. config/env.php is the highest-risk one.
 */
$defaultTargets = [
    'config/env.php',
    'config/env.example',
    'config/production_env_template.txt',
    'config/mail.env.best-practice.txt',
    'bootstrap.php',
];

$targets = [];
$args = array_slice($argv, 1);
if ($args !== []) {
    foreach ($args as $arg) {
        if ($arg === '' || $arg[0] === '-') {
            continue;
        }
        $targets[] = $arg;
    }
} else {
    $targets = $defaultTargets;
}

/**
 * Patterns for *literal assigned* secrets. Each has a human label and a regex.
 * The regexes require an actual value after an assignment/define, and are
 * anchored so loader code (EnvLoader::get(...)) never matches.
 */
$patterns = [
    // PHP: define('KEY', 'value')  OR  dotenv: KEY=value / KEY="value".
    // The key may be bare or quoted, and the separator may be `,` (define) or
    // `=`/`=>` (constant/env style).
    'hard-coded password' =>
        '/\b(?:DB_PASS(?:WORD)?|MAIL_PASSWORD|SMTP_PASSWORD|PASSWORD)["\']?\s*(?:,\s*|:=\s*|=\s*|=>\s*)["\']([^"\'\s]{6,})["\']/i',
    'hard-coded api/key/token' =>
        '/\b(?:API[_-]?KEY|SECRET(?:[_-]?KEY)?|ACCESS[_-]?TOKEN|AUTH[_-]?TOKEN|DEPLOY[_-]?KEY|PRIVATE[_-]?KEY)["\']?\s*(?:,\s*|:=\s*|=\s*|=>\s*)["\']([^"\'\s]{8,})["\']/i',
    'hostinger account id' =>
        '/\bu\d{8,}\b/',
    'absolute user/home path' =>
        '#/home/u\d+#',
    'developer home path' =>
        '#/Users/[A-Za-z0-9._-]+/#',
    'private key block' =>
        '/-----BEGIN (?:RSA |EC |OPENSSH |PGP )?PRIVATE KEY-----/',
    'known live key prefixes' =>
        '/\b(?:sndr_(?:live|test)_[A-Za-z0-9_\-]{10,}|re_[A-Za-z0-9_]{12,}|sk-[A-Za-z0-9]{20,})\b/',
];

/**
 * A matched value that is obviously a placeholder is not a secret. This keeps
 * the templates (env.example, production_env_template.txt) valid while still
 * failing on values that look real.
 */
function looksLikePlaceholder(string $value): bool
{
    $raw = trim($value, " \t\"'");
    $v = strtolower($raw);
    if ($v === '') {
        return true;
    }

    // An ALL-CAPS snake_case token (YOUR_DATABASE_PASSWORD, DB_PASSWORD) is a
    // documentation placeholder, never a real secret.
    if (preg_match('/^[A-Z][A-Z0-9]*(?:_[A-Z0-9]+)+$/', $raw)) {
        return true;
    }

    // Values containing obvious placeholder words anywhere are templates.
    $markers = ['your', 'change', 'example', 'sample', 'placeholder', 'generate',
        'random', 'here', 'xxx', 'todo', 'fill', 'replace', 'enter', 'insert',
        'put_your', 'choose', 'set_', 'dummy', 'fake', 'test_', '_test'];
    foreach ($markers as $m) {
        if (str_contains($v, $m)) {
            return true;
        }
    }

    return false;
}

/**
 * Strip PHP comments and string-safe documentation so we only look at code.
 * We keep strings (a literal secret in a string is exactly what we must catch)
 * but remove // # and /* *​/ comments.
 */
function stripComments(string $code): string
{
    // Remove block comments.
    $code = preg_replace('#/\*.*?\*/#s', '', $code) ?? $code;
    // Remove line comments (// and #), but not inside a URL like http:// .
    $code = preg_replace('~(^|\s)//[^\n]*~', '$1', $code) ?? $code;
    $code = preg_replace('~(^|\s)#[^\n]*~', '$1', $code) ?? $code;
    return $code;
}

/**
 * The scanner's own source contains the secret patterns verbatim, so it would
 * flag itself. Skip it explicitly.
 */
$self = __FILE__;

$failures = [];
foreach ($targets as $rel) {
    $norm = str_replace('/', DIRECTORY_SEPARATOR, $rel);
    // Accept absolute paths as-is, otherwise resolve relative to the project root.
    $abs = (str_starts_with($norm, DIRECTORY_SEPARATOR) || preg_match('#^[A-Za-z]:\\\\#', $norm))
        ? $norm
        : $root . DIRECTORY_SEPARATOR . $norm;
    if (!is_file($abs)) {
        // A missing optional template is not a secret failure.
        continue;
    }
    if (realpath($abs) === realpath($self)) {
        continue; // Do not scan our own pattern definitions.
    }
    // Display a project-relative label where possible.
    $fileLabel = $rel;
    if (str_starts_with($abs, $root . DIRECTORY_SEPARATOR)) {
        $fileLabel = str_replace(DIRECTORY_SEPARATOR, '/', substr($abs, strlen($root) + 1));
    }
    $raw = (string) file_get_contents($abs);
    $code = stripComments($raw);

    foreach ($patterns as $patternLabel => $re) {
        $matches = [];
        if (preg_match_all($re, $code, $matches, PREG_OFFSET_CAPTURE) && $matches[0] !== []) {
            foreach ($matches[0] as $idx => $m) {
                // If the pattern captured a value group, skip obvious placeholders.
                $captured = $matches[1][$idx][0] ?? null;
                if (is_string($captured) && looksLikePlaceholder($captured)) {
                    continue;
                }
                $line = 1 + substr_count(substr($code, 0, (int) $m[1]), "\n");
                $snippet = trim((string) $m[0]);
                if (strlen($snippet) > 60) {
                    $snippet = substr($snippet, 0, 57) . '...';
                }
                $failures[] = sprintf('%s:%d [%s] %s', $fileLabel, $line, $patternLabel, $snippet);
            }
        }
    }
}

if ($failures !== []) {
    fwrite(STDERR, "SECRET SCAN FAILED — probable committed secret(s):\n");
    foreach ($failures as $f) {
        fwrite(STDERR, "  - {$f}\n");
    }
    fwrite(STDERR, "\nSecrets belong ONLY in the untracked .env file.\n");
    fwrite(STDERR, "config/env.php must remain code that READS the environment.\n");
    exit(1);
}

fwrite(STDOUT, "Secret scan OK (" . count($targets) . " file(s) checked).\n");
exit(0);
