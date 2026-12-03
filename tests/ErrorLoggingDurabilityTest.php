<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Durability guards for error logging.
 *
 * The 2026-12-02 outage produced a blank HTTP 500 with no trace because the
 * server had log_errors=Off and nothing forced a writable log path before the
 * fatal. config/env.php now forces logging on every web request; these tests
 * keep that from being silently removed.
 */
final class ErrorLoggingDurabilityTest extends TestCase
{
    private static function root(): string
    {
        return dirname(__DIR__);
    }

    public function testEnvBootstrapForcesErrorLogging(): void
    {
        $env = file_get_contents(self::root() . '/config/env.php');
        $this->assertIsString($env);

        $this->assertStringContainsString("ini_set('log_errors'", $env, 'log_errors must be forced on.');
        $this->assertStringContainsString("'error_log'", $env, 'A concrete error_log path must be set.');
        $this->assertStringContainsString('php_errors.log', $env, 'Errors must land in logs/php_errors.log.');
        // display_errors must be gated on debug so production never leaks internals.
        $this->assertStringContainsString('display_errors', $env);
        $this->assertStringContainsString('isDebug()', $env);
    }

    public function testErrorLogDirectoryIsProtected(): void
    {
        $htaccess = self::root() . '/logs/.htaccess';
        $this->assertFileExists($htaccess);
        $contents = (string) file_get_contents($htaccess);
        $this->assertStringContainsString('Require all denied', $contents);
    }
}
