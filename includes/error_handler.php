<?php
/**
 * Global Error Handler
 * Prevents HTTP 500 errors and provides better error handling
 */

// Set error reporting based on environment
// Check if EnvLoader is available, otherwise use defaults
$debugMode = false;
if (class_exists('EnvLoader')) {
    $debugMode = EnvLoader::get('APP_DEBUG', 'false') === 'true';
}

if ($debugMode) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Custom error handler to prevent HTTP 500 errors
function customErrorHandler($errno, $errstr, $errfile, $errline)
{
    if (!(error_reporting() & $errno)) {
        return true;
    }

    // Don't log warnings and notices in production
    $isProduction = class_exists('EnvLoader') ? EnvLoader::get('APP_ENV', 'production') === 'production' : true;
    if (
        $isProduction &&
        ($errno === E_WARNING || $errno === E_NOTICE || $errno === E_STRICT)
    ) {
        return;
    }

    $errorType = match ($errno) {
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
        E_STRICT => 'Strict Standards',
        E_RECOVERABLE_ERROR => 'Recoverable Error',
        E_DEPRECATED => 'Deprecated',
        E_USER_DEPRECATED => 'User Deprecated',
        default => 'Unknown Error'
    };

    $errorMessage = "$errorType: $errstr in $errfile on line $errline";

    // Log the error
    error_log($errorMessage);

    // Only render errors when debug mode is on
    $showDebug = class_exists('EnvLoader') ? EnvLoader::isDebug() : false;
    if (!$showDebug) {
        return;
    }

    // Show error in development (escape output to avoid reflected XSS via error strings)
    echo "<div style='background: #fee2e2; color: #dc2626; padding: 10px; margin: 10px; border-radius: 4px; border-left: 4px solid #dc2626;'>";
    echo "<strong>Error:</strong> " . htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8');
    echo "</div>";
}

// Set custom error handler
set_error_handler('customErrorHandler');

// Custom exception handler
function customExceptionHandler($exception)
{
    $errorMessage = "Uncaught Exception: " . $exception->getMessage() .
        " in " . $exception->getFile() . " on line " . $exception->getLine();

    error_log($errorMessage);

    // Never show stack traces unless APP_DEBUG is explicitly enabled.
    $showDebug = class_exists('EnvLoader') ? EnvLoader::isDebug() : false;
    if (!$showDebug) {
        http_response_code(500);
        echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server Error</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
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

    // Show detailed error in development
    echo "<div style='background: #fee2e2; color: #dc2626; padding: 20px; margin: 20px; border-radius: 8px; border-left: 4px solid #dc2626;'>";
    echo "<h2>Fatal Error</h2>";
    echo "<p><strong>Message:</strong> " . htmlspecialchars($exception->getMessage()) . "</p>";
    echo "<p><strong>File:</strong> " . htmlspecialchars($exception->getFile()) . "</p>";
    echo "<p><strong>Line:</strong> " . htmlspecialchars($exception->getLine()) . "</p>";
    echo "<h3>Stack Trace:</h3>";
    echo "<pre>" . htmlspecialchars($exception->getTraceAsString()) . "</pre>";
    echo "</div>";
}

// Set custom exception handler
set_exception_handler('customExceptionHandler');

// Shutdown handler to catch fatal errors
function shutdownHandler()
{
    $error = error_get_last();
    if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        error_log("Fatal error: " . $error['message'] . " in " . $error['file'] . " on line " . $error['line']);

        $showDebug = class_exists('EnvLoader') ? EnvLoader::isDebug() : false;
        if (!$showDebug) {
            http_response_code(500);
            echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server Error</title>
</head>
<body style="text-align: center; padding: 50px;">
    <h1 style="color: #dc2626;">Server Error</h1>
    <p>Something went wrong. Please try again later.</p>
</body>
</html>';
        }
    }
}

// Register shutdown handler
register_shutdown_function('shutdownHandler');

/**
 * User-safe error string for UI display.
 * Always logs the real exception; only exposes details when APP_DEBUG is on.
 *
 * @param Throwable|Exception $e
 * @param string $publicMessage
 * @return string
 */
if (!function_exists('publicErrorMessage')) {
    function publicErrorMessage($e, $publicMessage = 'An unexpected error occurred. Please try again.')
    {
        $detail = '';
        if (is_object($e) && method_exists($e, 'getMessage')) {
            $detail = (string) $e->getMessage();
            $file = method_exists($e, 'getFile') ? (string) $e->getFile() : '';
            $line = method_exists($e, 'getLine') ? (string) $e->getLine() : '';
            error_log('publicErrorMessage: ' . $detail . ($file !== '' ? " in {$file}:{$line}" : ''));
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
 * Returns the bare name if valid, or null if invalid.
 */
if (!function_exists('safeSqlIdentifier')) {
    function safeSqlIdentifier($name)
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
    function quoteSqlIdentifier($name)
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
 *
 * @param PDO $db
 * @param string $table
 * @return bool
 */
if (!function_exists('dbTableExists')) {
    function dbTableExists($db, $table)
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
            // Fallback for restricted hosts without information_schema access
            try {
                $quoted = quoteSqlIdentifier($safe);
                $stmt = $db->query('SHOW TABLES LIKE ' . $db->quote($safe));
                return $stmt && $stmt->fetchColumn() !== false;
            } catch (Throwable $e2) {
                error_log('dbTableExists failed for ' . $safe . ': ' . $e2->getMessage());
                return false;
            }
        }
    }
}
