<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.
");
}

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
    if (str_contains($php, '$cspNonce') && stripos($php, 'Content-Security-Policy') !== false) {
        return $php;
    }

    $needle = "header('Referrer-Policy: no-referrer');";
    $pos = strpos($php, $needle);
    if ($pos === false) {
        return $php;
    }

    $insert = "\n\n\$cspNonce = base64_encode(random_bytes(16));\n" .
        "\$cspHeader = \"default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; script-src 'self' 'nonce-{\$cspNonce}'; object-src 'none'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline'; font-src 'self'; connect-src 'self'\";\n" .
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
    if (str_contains($content, "asset_relative_url('assets/course_event_runtime.js'")) {
        return $content;
    }

    if (str_contains($content, 'assets/course_event_runtime.js')) {
        $content = preg_replace(
            '/<script([^>]*)src="..\\/..\\/assets\\/course_event_runtime\\.js\\?v=[0-9.]+"([^>]*)><\\/script>/i',
            '<script$1src="<?php echo htmlspecialchars(asset_relative_url(\'assets/course_event_runtime.js\', \'../../\'), ENT_QUOTES); ?>"$2></script>',
            $content
        );
        return $content;
    }

    $scriptTag = '<script src="<?php echo htmlspecialchars(asset_relative_url(\'assets/course_event_runtime.js\', \'../../\'), ENT_QUOTES); ?>" defer></script>';

    $headClose = stripos($content, '</head>');
    if ($headClose === false) return $content;

    return substr($content, 0, $headClose) . "\n    " . $scriptTag . "\n" . substr($content, $headClose);
}

function ensureCourseShellCssReference($content)
{
    if (str_contains($content, "asset_relative_url('assets/css/course-shell-ui.css'")) {
        return $content;
    }

    if (!str_contains($content, 'assets/css/course-shell-ui.css')) return $content;

    return preg_replace(
        '/href="..\\/..\\/assets\\/css\\/course-shell-ui\\.css\\?v=[0-9.]+"/i',
        'href="<?php echo htmlspecialchars(asset_relative_url(\'assets/css/course-shell-ui.css\', \'../../\'), ENT_QUOTES); ?>"',
        $content
    );
}

function ensureScriptJsReference($content)
{
    if (str_contains($content, "asset_relative_url('assets/script.js'")) {
        return $content;
    }

    if (!str_contains($content, 'assets/script.js')) return $content;

    $content = preg_replace(
        '/src="..\\/..\\/assets\\/script\\.js\\?v=[0-9.]+"/i',
        'src="<?php echo htmlspecialchars(asset_relative_url(\'assets/script.js\', \'../../\'), ENT_QUOTES); ?>"',
        $content
    );

    return $content;
}

function ensureCourseShellJsReference($content)
{
    if (str_contains($content, "asset_relative_url('assets/js/course_shell.js'")) {
        return $content;
    }

    if (!str_contains($content, 'assets/js/course_shell.js')) return $content;

    return preg_replace(
        '/src="..\\/..\\/assets\\/js\\/course_shell\\.js\\?v=[0-9.]+"/i',
        'src="<?php echo htmlspecialchars(asset_relative_url(\'assets/js/course_shell.js\', \'../../\'), ENT_QUOTES); ?>"',
        $content
    );
}

function ensureTailwindBrowserRuntimeReference($content)
{
    if (str_contains($content, "asset_relative_url('assets/vendor/tailwind/tailwind-browser-3.4.17.min.js'")) {
        return $content;
    }

    if (
        !str_contains($content, 'cdn.tailwindcss.com') &&
        !str_contains($content, 'assets/vendor/tailwind/tailwind-browser-3.4.17.min.js')
    ) {
        return $content;
    }

    return preg_replace(
        '/<script([^>]*)src="(?:https:\\/\\/cdn\\.tailwindcss\\.com(?:\\/[^"]*)?|..\\/..\\/assets\\/vendor\\/tailwind\\/tailwind-browser-3\\.4\\.17\\.min\\.js(?:\\?[^"]*)?)"([^>]*)><\\/script>/i',
        '<script$1src="<?php echo htmlspecialchars(asset_relative_url(\'assets/vendor/tailwind/tailwind-browser-3.4.17.min.js\', \'../../\'), ENT_QUOTES); ?>"$2></script>',
        $content
    );
}

function insertHeadMarkup($content, $markup)
{
    $headClose = stripos($content, '</head>');
    if ($headClose === false) {
        return $content;
    }

    return substr($content, 0, $headClose) . "\n    " . $markup . "\n" . substr($content, $headClose);
}

function ensureSiteFontsReference($content)
{
    $replacement = 'href="../../assets/css/site-fonts.css"';

    if (str_contains($content, 'assets/css/site-fonts.css')) {
        return preg_replace(
            '/href="(?:\\.\\.\\/){1,2}assets\\/css\\/site-fonts\\.css(?:\\?[^"]*)?"/i',
            $replacement,
            $content
        );
    }

    if (stripos($content, 'fonts.googleapis.com') !== false) {
        $updated = preg_replace(
            '/<link[^>]+href="https:\\/\\/fonts\\.googleapis\\.com\\/css2\\?[^"]*"[^>]*>\\s*/i',
            '    <link rel="stylesheet" href="../../assets/css/site-fonts.css">' . "\n",
            $content,
            1
        );
        if (is_string($updated)) {
            return $updated;
        }
    }

    return $content;
}

function ensureFontAwesomeReference($content)
{
    $replacement = 'href="../../assets/vendor/fontawesome/css/all.min.css"';

    if (str_contains($content, 'assets/vendor/fontawesome/css/all.min.css')) {
        return preg_replace(
            '/href="(?:\\.\\.\\/){1,2}assets\\/vendor\\/fontawesome\\/css\\/all\\.min\\.css(?:\\?[^"]*)?"/i',
            $replacement,
            $content
        );
    }

    if (stripos($content, 'cdnjs.cloudflare.com/ajax/libs/font-awesome') !== false) {
        $updated = preg_replace(
            '/<link[^>]+href="https:\\/\\/cdnjs\\.cloudflare\\.com\\/ajax\\/libs\\/font-awesome\\/[^"]+\\/css\\/all(?:\\.min)?\\.css[^"]*"[^>]*>\\s*/i',
            '    <link rel="stylesheet" href="../../assets/vendor/fontawesome/css/all.min.css">' . "\n",
            $content,
            1
        );
        if (is_string($updated)) {
            return $updated;
        }
    }

    if (preg_match('/\\bfa[srlbd]?\\s+fa-/i', $content)) {
        return insertHeadMarkup($content, '<link rel="stylesheet" href="../../assets/vendor/fontawesome/css/all.min.css">');
    }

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
    $content = ensureCourseShellCssReference($content);
    $content = ensureScriptJsReference($content);
    $content = ensureCourseShellJsReference($content);
    $content = ensureTailwindBrowserRuntimeReference($content);
    $content = ensureFontAwesomeReference($content);
    $content = ensureSiteFontsReference($content);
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
