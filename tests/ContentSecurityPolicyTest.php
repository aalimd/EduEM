<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Durability guards for the CSP hardening (2026-12-03).
 *
 * 'unsafe-eval' must never come back: no shipped JS needs it, and it turns any
 * XSS into arbitrary code execution. 'unsafe-inline' for scripts must remain
 * UNTIL the nonce migration in docs/SECURITY-CSP.md ships — adding a nonce while
 * inline scripts still exist would silently break every page script.
 */
final class ContentSecurityPolicyTest extends TestCase
{
    private static function root(): string
    {
        return dirname(__DIR__);
    }

    /**
     * Remove full-line shell/# comments so a comment mentioning a token does not
     * count as usage. (We document the removal of 'unsafe-eval' in a comment.)
     */
    private static function stripComments(string $contents): string
    {
        $lines = preg_split('/\R/', $contents) ?: [];
        $out = [];
        foreach ($lines as $line) {
            if (preg_match('/^\s*#/', $line) === 1) {
                continue;
            }
            $out[] = $line;
        }
        return implode("\n", $out);
    }

    public function testHtaccessCspHasNoUnsafeEval(): void
    {
        $htaccess = self::stripComments((string) file_get_contents(self::root() . '/.htaccess'));
        $this->assertStringContainsString('Content-Security-Policy', $htaccess);
        $this->assertStringNotContainsString(
            "'unsafe-eval'",
            $htaccess,
            "CSP must not allow 'unsafe-eval' — no shipped JS uses eval()/new Function()."
        );
    }

    public function testInstallerTemplateCspHasNoUnsafeEval(): void
    {
        $installer = file_get_contents(self::root() . '/install/install_helper.php');
        $this->assertIsString($installer);
        $this->assertStringNotContainsString(
            "'unsafe-eval'",
            $installer,
            'The installer\'s generated .htaccess template must not reintroduce unsafe-eval.'
        );
    }

    public function testNonceIsOnlyEnforcedAfterFullMigration(): void
    {
        $htaccess = file_get_contents(self::root() . '/.htaccess');
        $this->assertIsString($htaccess);

        // If a nonce ever appears in the enforced script-src, EVERY inline
        // <script> in an HTML template must carry a nonce — otherwise the
        // browser ignores 'unsafe-inline' and blocks the un-nonced scripts.
        if (preg_match("/script-src[^\"]*'nonce-/", $htaccess) === 1) {
            $missing = [];
            $rii = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator(self::root(), FilesystemIterator::SKIP_DOTS)
            );
            foreach ($rii as $file) {
                $path = $file->getPathname();
                if (!preg_match('/\.php$/', $path)) {
                    continue;
                }
                if (preg_match('#/(vendor|node_modules|tests|release|backups)/#', $path)) {
                    continue;
                }
                $src = (string) file_get_contents($path);
                // Only HTML templates.
                if (!preg_match('/<!DOCTYPE\s+html|<html[\s>]/i', $src)) {
                    continue;
                }
                if (preg_match_all('/<script(?![^>]*\bsrc=)([^>]*)>/i', $src, $m)) {
                    foreach ($m[1] as $attrs) {
                        if (stripos($attrs, 'nonce=') === false && stripos($attrs, 'cspNonceAttr') === false) {
                            $missing[] = str_replace(self::root() . '/', '', $path);
                            break;
                        }
                    }
                }
            }
            $this->assertSame(
                [],
                $missing,
                'script-src uses a nonce but these templates have inline <script> without a nonce: '
                . implode(', ', $missing) . ' — migrate them first (see docs/SECURITY-CSP.md).'
            );
        } else {
            // Pre-migration state: unsafe-inline must be the mechanism.
            $this->assertStringContainsString("script-src 'self' 'unsafe-inline'", $htaccess);
        }
    }
}
