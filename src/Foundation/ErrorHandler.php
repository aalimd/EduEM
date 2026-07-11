<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

namespace EduBasic\Foundation;

/**
 * Modern error/exception registration for PHP 8.4+.
 * Coexists with legacy includes/error_handler.php during migration.
 */
final class ErrorHandler
{
    private static bool $registered = false;

    public static function register(bool $debug = false): void
    {
        if (self::$registered) {
            return;
        }
        self::$registered = true;

        error_reporting(E_ALL);
        ini_set('display_errors', $debug ? '1' : '0');
        ini_set('log_errors', '1');
        ini_set('display_startup_errors', $debug ? '1' : '0');

        set_error_handler(static function (int $errno, string $errstr, string $errfile, int $errline) use ($debug): bool {
            // Respect @-operator
            if (!(error_reporting() & $errno)) {
                return true;
            }

            // Convert recoverable errors to ErrorException for consistent handling.
            if (in_array($errno, [E_USER_ERROR, E_RECOVERABLE_ERROR], true)) {
                throw new \ErrorException($errstr, 0, $errno, $errfile, $errline);
            }

            $label = match ($errno) {
                E_WARNING, E_USER_WARNING => 'Warning',
                E_NOTICE, E_USER_NOTICE => 'Notice',
                E_DEPRECATED, E_USER_DEPRECATED => 'Deprecated',
                default => 'Error',
            };

            error_log(sprintf('%s: %s in %s on line %d', $label, $errstr, $errfile, $errline));

            if ($debug && in_array($errno, [E_DEPRECATED, E_USER_DEPRECATED, E_WARNING, E_USER_WARNING, E_NOTICE, E_USER_NOTICE], true)) {
                // Keep output minimal; legacy handler may also render.
                return false;
            }

            return true;
        });

        set_exception_handler(static function (\Throwable $e) use ($debug): void {
            error_log(sprintf(
                'Uncaught %s: %s in %s:%d',
                $e::class,
                $e->getMessage(),
                $e->getFile(),
                $e->getLine()
            ));

            if (PHP_SAPI === 'cli') {
                fwrite(STDERR, $e . PHP_EOL);
                exit(1);
            }

            if (!headers_sent()) {
                http_response_code(500);
                header('Content-Type: text/html; charset=utf-8');
            }

            if ($debug) {
                echo '<pre style="background:#fee2e2;color:#991b1b;padding:1rem;border-radius:8px;white-space:pre-wrap;">';
                echo htmlspecialchars((string) $e, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                echo '</pre>';
                return;
            }

            echo '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><title>Server Error</title></head>';
            echo '<body style="font-family:system-ui,sans-serif;text-align:center;padding:3rem">';
            echo '<h1>Server Error</h1><p>Something went wrong. Please try again later.</p></body></html>';
        });
    }
}
