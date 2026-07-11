<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class PhpRequirementsTest extends TestCase
{
    public function testMinimumPhpConstant(): void
    {
        $this->assertSame('8.4.0', EDUBASIC_MIN_PHP);
        $this->assertSame('8.4', EDUBASIC_RECOMMENDED_PHP);
    }

    public function testCurrentRuntimeMeetsMinimum(): void
    {
        $this->assertTrue(edubasic_php_version_ok());
        $this->assertTrue(version_compare(PHP_VERSION, '8.4.0', '>='));
    }

    public function testRequiredExtensionsPresent(): void
    {
        $missing = edubasic_missing_extensions();
        $this->assertSame([], $missing, 'Missing extensions: ' . implode(', ', $missing));
    }

    public function testVersionGateRejectsOldPhp(): void
    {
        $this->assertFalse(edubasic_php_version_ok('8.2.4'));
        $this->assertFalse(edubasic_php_version_ok('8.3.99'));
        $this->assertTrue(edubasic_php_version_ok('8.4.0'));
        $this->assertTrue(edubasic_php_version_ok('8.5.0'));
    }
}
