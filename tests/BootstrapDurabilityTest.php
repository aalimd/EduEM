<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Guards against the bootstrap-durability failure that caused the
 * 2026-12-02 outage: a fully functional app served a blank HTTP 500 on every
 * page because the tracked bootstrap loader `config/env.php` was missing from
 * the deployment.
 *
 * These tests assert the properties that keep that from happening again:
 *  - config/env.php exists (the loader code, not secrets);
 *  - it is version-controlled so every Git/FTP/CI deploy ships it;
 *  - config/db.php fails loudly instead of fatally when the loader is absent;
 *  - the release builder refuses to produce a package without it.
 */
final class BootstrapDurabilityTest extends TestCase
{
    private static function root(): string
    {
        return dirname(__DIR__);
    }

    public function testBootstrapLoaderFileExists(): void
    {
        $loader = self::root() . '/config/env.php';
        $this->assertFileExists($loader, 'config/env.php (the bootstrap loader) must exist.');

        $contents = (string) file_get_contents($loader);
        $this->assertStringContainsString('class EnvLoader', $contents,
            'config/env.php must define the EnvLoader bootstrap class.');
        $this->assertStringContainsString('EnvLoader::load()', $contents,
            'config/env.php must auto-load environment variables on include.');
    }

    public function testBootstrapLoaderIsVersionControlled(): void
    {
        if (!is_dir(self::root() . '/.git')) {
            $this->markTestSkipped('Not a git checkout (release package); tracking check N/A.');
        }

        $tracked = [];
        $exitCode = 0;
        exec('git -C ' . escapeshellarg(self::root()) . ' ls-files -- config/env.php 2>/dev/null', $tracked, $exitCode);

        $this->assertSame(0, $exitCode, 'git ls-files failed.');
        $this->assertContains(
            'config/env.php',
            array_map('trim', $tracked),
            'config/env.php must be tracked in git so deploys ship it (see .gitignore).'
        );
    }

    public function testBootstrapLoaderIsNotIgnored(): void
    {
        if (!is_dir(self::root() . '/.git')) {
            $this->markTestSkipped('Not a git checkout (release package); ignore check N/A.');
        }

        $output = [];
        $exitCode = 0;
        // git check-ignore exits 0 when the path IS ignored, 1 when it is NOT.
        exec('git -C ' . escapeshellarg(self::root()) . ' check-ignore config/env.php 2>/dev/null', $output, $exitCode);

        $this->assertNotSame(
            0,
            $exitCode,
            'config/env.php must NOT be gitignored (it is code, not secrets); secrets belong in .env.'
        );
    }

    public function testDbConfigGuardsAgainstMissingLoader(): void
    {
        $dbPhp = (string) file_get_contents(self::root() . '/config/db.php');
        $this->assertStringContainsString("'/env.php'", $dbPhp);
        $this->assertMatchesRegularExpression(
            '/is_file\s*\(\s*\$__edubasicEnvFile\s*\)/',
            $dbPhp,
            'config/db.php must check is_file() before requiring env.php to fail clearly.'
        );
        $this->assertStringContainsString('Bootstrap loader missing', $dbPhp,
            'config/db.php must log a clear message when the loader is missing.');
    }

    public function testReleaseBuilderRequiresLoader(): void
    {
        $builder = (string) file_get_contents(self::root() . '/scripts/build_release.php');
        $this->assertStringContainsString('config/env.php', $builder,
            'build_release.php must require/verify config/env.php in the package.');
        $this->assertStringContainsString('VERIFIED=config/env.php present in archive', $builder,
            'build_release.php must verify the loader is inside the produced archive.');
    }
}
