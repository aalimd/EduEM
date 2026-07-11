<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

use EduBasic\Foundation\Version;
use EduBasic\Support\Str;
use EduBasic\Support\Clock;
use PHPUnit\Framework\TestCase;

final class FoundationVersionTest extends TestCase
{
    public function testVersionSummary(): void
    {
        $summary = Version::summary();
        $this->assertSame(Version::APP_CODE, $summary['code']);
        $this->assertTrue($summary['php_ok']);
        $this->assertSame(Version::MIN_PHP, $summary['min_php']);
    }

    public function testStrHelpers(): void
    {
        $this->assertTrue(Str::isBlank('  '));
        $this->assertFalse(Str::isBlank('x'));
        $this->assertSame('ab…', Str::limit('abcdef', 2));
        $this->assertSame('&lt;b&gt;', Str::e('<b>'));
        $this->assertSame(32, strlen(Str::random(16)));
    }

    public function testClock(): void
    {
        $sql = Clock::formatSql();
        $this->assertMatchesRegularExpression('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $sql);
        $iso = Clock::formatIso();
        $this->assertNotFalse(strtotime($iso));
    }
}
