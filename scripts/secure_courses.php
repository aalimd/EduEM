<?php
require_once __DIR__ . '/../bootstrap.php';

function argValue($name)
{
    global $argv;
    foreach ($argv as $arg) {
        if (strpos($arg, $name . '=') === 0) {
            return substr($arg, strlen($name) + 1);
        }
    }
    return null;
}

function hasFlag($name)
{
    global $argv;
    return in_array($name, $argv, true);
}

function nowStamp()
{
    return date('Ymd_His');
}

function listCourseIndexFiles($coursesDir)
{
    $out = [];
    $items = @scandir($coursesDir);
    if (!$items) return $out;
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;
        $dir = $coursesDir . DIRECTORY_SEPARATOR . $item;
        if (!is_dir($dir)) continue;
        $index = $dir . DIRECTORY_SEPARATOR . 'index.php';
        if (is_file($index)) $out[] = $index;
    }
    sort($out);
    return $out;
}

function ensureCspNonceBlock($php)
{
    if (strpos($php, '$cspNonce') !== false && stripos($php, 'Content-Security-Policy') !== false) {
        return $php;
    }

    $needle = "header('Referrer-Policy: no-referrer');";
    $pos = strpos($php, $needle);
    if ($pos === false) {
        return $php;
    }

    $insert = "\n\n\$cspNonce = base64_encode(random_bytes(16));\n" .
        "\$cspHeader = \"default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; script-src 'self' 'nonce-{\$cspNonce}'; object-src 'none'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com; font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com; connect-src 'self'\";\n" .
        "header('Content-Security-Policy: ' . \$cspHeader);\n";

    $after = $pos + strlen($needle);
    return substr($php, 0, $after) . $insert . substr($php, $after);
}

function addNonceToScriptTags($html)
{
    return preg_replace_callback(
        '/<script\\b(?![^>]*\\bnonce=)/i',
        function ($m) {
            return $m[0] . ' nonce="<?php echo $cspNonce; ?>"';
        },
        $html
    );
}

function convertInlineHandlersToDataOn($content)
{
    $content = preg_replace_callback(
        '/\\s(on[a-zA-Z]+)\\s*=\\s*(\"[^\"]*\"|\\\'[^\\\']*\\\')/m',
        function ($m) {
            $attr = strtolower($m[1]);
            $event = substr($attr, 2);
            if ($event === '') return $m[0];
            return ' data-on-' . $event . '=' . $m[2];
        },
        $content
    );
    return $content;
}

function ensureRuntimeScriptIncluded($content)
{
    if (strpos($content, 'assets/course_event_runtime.js') !== false) {
        $content = preg_replace('/course_event_runtime\\.js\\?v=\\d+/i', 'course_event_runtime.js?v=2', $content);
        return $content;
    }

    $scriptTag = '<script src="../../assets/course_event_runtime.js?v=2" defer></script>';

    $headClose = stripos($content, '</head>');
    if ($headClose === false) return $content;

    return substr($content, 0, $headClose) . "\n    " . $scriptTag . "\n" . substr($content, $headClose);
}

function ensureScriptJsVersion($content)
{
    if (strpos($content, 'assets/script.js') === false) return $content;
    $content = preg_replace('/assets\\/script\\.js\\?v=[0-9.]+/i', 'assets/script.js?v=2.5', $content);
    return $content;
}

function writeBackup($path, $content, $stamp)
{
    $backup = $path . '.pre_secure_' . $stamp;
    return file_put_contents($backup, $content) !== false;
}

$apply = hasFlag('--apply');
$only = argValue('--only');
$root = realpath(__DIR__ . '/..');
$coursesDir = $root . DIRECTORY_SEPARATOR . 'courses';
$stamp = nowStamp();

$files = listCourseIndexFiles($coursesDir);
if ($only) {
    $files = array_values(array_filter($files, function ($p) use ($only) {
        return strpos($p, DIRECTORY_SEPARATOR . $only . DIRECTORY_SEPARATOR . 'index.php') !== false;
    }));
}

$changed = 0;
$skipped = 0;
$errors = 0;

foreach ($files as $file) {
    $original = file_get_contents($file);
    if ($original === false) {
        $errors++;
        echo "ERROR read: $file\n";
        continue;
    }

    $content = $original;

    $phpClosePos = strpos($content, '?>');
    if ($phpClosePos !== false) {
        $phpPart = substr($content, 0, $phpClosePos + 2);
        $rest = substr($content, $phpClosePos + 2);
        $phpPart2 = ensureCspNonceBlock($phpPart);
        $content = $phpPart2 . $rest;
    }

    $content = ensureRuntimeScriptIncluded($content);
    $content = ensureScriptJsVersion($content);
    $content = addNonceToScriptTags($content);
    $content = convertInlineHandlersToDataOn($content);

    if ($content === $original) {
        $skipped++;
        continue;
    }

    if ($apply) {
        if (!writeBackup($file, $original, $stamp)) {
            $errors++;
            echo "ERROR backup: $file\n";
            continue;
        }
        if (file_put_contents($file, $content) === false) {
            $errors++;
            echo "ERROR write: $file\n";
            continue;
        }
    }

    $changed++;
}

echo "FILES=" . count($files) . " CHANGED=$changed SKIPPED=$skipped ERRORS=$errors APPLY=" . ($apply ? '1' : '0') . "\n";
