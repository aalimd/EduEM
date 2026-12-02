<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Global Error Handler (PHP 8.4+)
 * Prevents opaque HTTP 500s and centralizes logging.
 * Prefer EduBasic\Foundation\ErrorHandler for new code paths.
 */

declare(strict_types=1);

// Set error reporting based on environment
$debugMode = false;
if (class_exists('EnvLoader')) {
    $debugMode = EnvLoader::get('APP_DEBUG', 'false') === 'true';
}

// Always collect deprecations in logs; only display when debugging.
error_reporting(E_ALL);
ini_set('display_errors', $debugMode ? '1' : '0');
ini_set('log_errors', '1');
ini_set('display_startup_errors', $debugMode ? '1' : '0');

/**
 * @return string
 */
function edubasicErrorTypeLabel(int $errno): string
{
    return match ($errno) {
        E_ERROR => 'Fatal Error',
        E_WARNING => 'Warning',
        E_PARSE => 'Parse Error',
        E_NOTICE => 'Notice',
        E_CORE_ERROR => 'Core Error',
        E_CORE_WARNING => 'Core Warning',
        E_COMPILE_ERROR => 'Compile Error',
        E_COMPILE_WARNING => 'Compile Warning',
        E_USER_ERROR => 'User Error',
        E_USER_WARNING => 'User Warning',
        E_USER_NOTICE => 'User Notice',
        E_RECOVERABLE_ERROR => 'Recoverable Error',
        E_DEPRECATED => 'Deprecated',
        E_USER_DEPRECATED => 'User Deprecated',
        default => 'Unknown Error',
    };
}

function customErrorHandler(int $errno, string $errstr, string $errfile, int $errline): bool
{
    // Respect error_reporting / @ operator
    if (!(error_reporting() & $errno)) {
        return true;
    }

    $isProduction = class_exists('EnvLoader')
        ? EnvLoader::get('APP_ENV', 'production') === 'production'
        : true;

    // In production, don't *display* routine notices, but never swallow them silently;
    // always log. (Previously returned `true` without logging.)
    if (
        $isProduction &&
        in_array($errno, [E_WARNING, E_NOTICE, E_USER_WARNING, E_USER_NOTICE], true)
    ) {
        $errorMessage = sprintf(
            '%s: %s in %s on line %d',
            edubasicErrorTypeLabel($errno),
            $errstr,
            $errfile,
            $errline
        );
        if (class_exists(\EduBasic\Security\Secrets::class)) {
            \EduBasic\Security\Secrets::log($errorMessage);
        } else {
            error_log($errorMessage);
        }
        return true;
    }

    $errorMessage = sprintf(
        '%s: %s in %s on line %d',
        edubasicErrorTypeLabel($errno),
        $errstr,
        $errfile,
        $errline
    );

    if (class_exists(\EduBasic\Security\Secrets::class)) {
        \EduBasic\Security\Secrets::log($errorMessage);
    } else {
        error_log($errorMessage);
    }

    $showDebug = class_exists('EnvLoader') ? EnvLoader::isDebug() : false;
    if (!$showDebug) {
        return true;
    }

    echo "<div style='background: #fee2e2; color: #dc2626; padding: 10px; margin: 10px; border-radius: 4px; border-left: 4px solid #dc2626;'>";
    echo '<strong>Error:</strong> ' . htmlspecialchars($errorMessage, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    echo '</div>';

    return true;
}

set_error_handler('customErrorHandler');

function customExceptionHandler(Throwable $exception): void
{
    $errorMessage = sprintf(
        'Uncaught %s: %s in %s on line %d',
        $exception::class,
        $exception->getMessage(),
        $exception->getFile(),
        $exception->getLine()
    );

    if (class_exists(\EduBasic\Security\Secrets::class)) {
        \EduBasic\Security\Secrets::log($errorMessage);
    } else {
        error_log($errorMessage);
    }

    $showDebug = class_exists('EnvLoader') ? EnvLoader::isDebug() : false;
    if (!$showDebug) {
        if (!headers_sent()) {
            http_response_code(500);
            header('Content-Type: text/html; charset=utf-8');
        }
        echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server Error</title>
    <style>
        body { font-family: system-ui, Arial, sans-serif; text-align: center; padding: 50px; }
        .error { color: #dc2626; }
    </style>
</head>
<body>
    <h1 class="error">Server Error</h1>
    <p>Something went wrong. Please try again later.</p>
    <p><a href="javascript:history.back()">Go Back</a></p>
</body>
</html>';
        exit;
    }

    echo "<div style='background: #fee2e2; color: #dc2626; padding: 20px; margin: 20px; border-radius: 8px; border-left: 4px solid #dc2626;'>";
    echo '<h2>Fatal Error</h2>';
    echo '<p><strong>Message:</strong> ' . htmlspecialchars($exception->getMessage(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
    echo '<p><strong>File:</strong> ' . htmlspecialchars($exception->getFile(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
    echo '<p><strong>Line:</strong> ' . htmlspecialchars((string) $exception->getLine(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
    echo '<h3>Stack Trace:</h3>';
    echo '<pre>' . htmlspecialchars($exception->getTraceAsString(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</pre>';
    echo '</div>';
}

set_exception_handler('customExceptionHandler');

function shutdownHandler(): void
{
    $error = error_get_last();
    if ($error === null) {
        return;
    }

    $fatalTypes = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR];
    if (!in_array($error['type'], $fatalTypes, true)) {
        return;
    }

    error_log(sprintf(
        'Fatal error: %s in %s on line %d',
        $error['message'],
        $error['file'],
        $error['line']
    ));

    $showDebug = class_exists('EnvLoader') ? EnvLoader::isDebug() : false;
    if ($showDebug || headers_sent()) {
        return;
    }

    http_response_code(500);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server Error</title>
</head>
<body style="text-align: center; padding: 50px; font-family: system-ui, sans-serif;">
    <h1 style="color: #dc2626;">Server Error</h1>
    <p>Something went wrong. Please try again later.</p>
</body>
</html>';
}

register_shutdown_function('shutdownHandler');

/**
 * User-safe error string for UI display.
 * Always logs the real exception; only exposes details when APP_DEBUG is on.
 *
 * @param Throwable|Exception|string $e
 */
if (!function_exists('publicErrorMessage')) {
    function publicErrorMessage($e, string $publicMessage = 'An unexpected error occurred. Please try again.'): string
    {
        $detail = '';
        if ($e instanceof Throwable) {
            $detail = $e->getMessage();
            error_log('publicErrorMessage: ' . $detail . ' in ' . $e->getFile() . ':' . $e->getLine());
        } elseif (is_string($e) && $e !== '') {
            $detail = $e;
            error_log('publicErrorMessage: ' . $detail);
        }

        $showDebug = class_exists('EnvLoader') ? EnvLoader::isDebug() : false;
        if ($showDebug && $detail !== '') {
            return $publicMessage . ' [debug: ' . $detail . ']';
        }

        return $publicMessage;
    }
}

/**
 * Validate a MySQL identifier (table/column) for safe interpolation.
 */
if (!function_exists('safeSqlIdentifier')) {
    function safeSqlIdentifier(mixed $name): ?string
    {
        $name = (string) $name;
        if ($name === '' || strlen($name) > 64) {
            return null;
        }
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $name)) {
            return null;
        }
        return $name;
    }
}

/**
 * Quote a validated MySQL identifier with backticks, or return null.
 */
if (!function_exists('quoteSqlIdentifier')) {
    function quoteSqlIdentifier(mixed $name): ?string
    {
        $safe = safeSqlIdentifier($name);
        if ($safe === null) {
            return null;
        }
        return '`' . str_replace('`', '``', $safe) . '`';
    }
}

/**
 * Check whether a table exists in the current database (parameterized).
 */
if (!function_exists('dbTableExists')) {
    function dbTableExists(mixed $db, mixed $table): bool
    {
        if (!$db instanceof PDO) {
            return false;
        }
        $safe = safeSqlIdentifier($table);
        if ($safe === null) {
            return false;
        }
        try {
            $stmt = $db->prepare(
                'SELECT 1 FROM information_schema.TABLES
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?
                 LIMIT 1'
            );
            $stmt->execute([$safe]);
            return (bool) $stmt->fetchColumn();
        } catch (Throwable $e) {
            try {
                $stmt = $db->query('SHOW TABLES LIKE ' . $db->quote($safe));
                return $stmt && $stmt->fetchColumn() !== false;
            } catch (Throwable $e2) {
                error_log('dbTableExists failed for ' . $safe . ': ' . $e2->getMessage());
                return false;
            }
        }
    }
}
