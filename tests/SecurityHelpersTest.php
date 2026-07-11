<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class SecurityHelpersTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once dirname(__DIR__) . '/includes/security.php';
    }

    public function testIpAndPasswordHelpers(): void
    {
        $this->assertTrue(isValidIpAddress('127.0.0.1'));
        $this->assertFalse(isValidIpAddress('not-an-ip'));

        $hash = hashPassword('Str0ngPass!');
        $this->assertIsString($hash);
        $this->assertNotFalse($hash);
        $this->assertTrue(verifyPassword('Str0ngPass!', $hash));
        $this->assertFalse(verifyPassword('wrong', $hash));
    }

    public function testSanitizeFilenameAndSecureString(): void
    {
        $this->assertSame('safe-file.pdf', sanitizeFilename('../../safe-file.pdf'));
        // generateSecureString($n) returns hex of n/2 bytes → length n (even)
        $this->assertSame(32, strlen(generateSecureString(32)));
        $this->assertSame(32, strlen(generateSecureString(31))); // odd lengths rounded up to 32
    }

    public function testCoursePathAndCssHelpers(): void
    {
        $this->assertTrue(isSafeCourseDirectoryName('Airway'));
        $this->assertFalse(isSafeCourseDirectoryName('../etc'));
        $this->assertFalse(isSafeCourseDirectoryName('bad name'));

        $path = resolveSafeCourseFilePath('Airway', 'index.php');
        $this->assertIsString($path);
        $this->assertStringContainsString('courses' . DIRECTORY_SEPARATOR . 'Airway', $path);

        $this->assertSame('#1e40af', sanitizeCssColor('javascript:alert(1)'));
        $this->assertSame('#0d9488', sanitizeCssColor('#0d9488'));
        $this->assertSame('application/pdf', sanitizeContentTypeHeader('application/pdf'));
        $this->assertSame('application/octet-stream', sanitizeContentTypeHeader('bad; drop'));
    }

    public function testRateLimitHelpers(): void
    {
        $key = 'phpunit_rate_' . bin2hex(random_bytes(4));
        $this->assertTrue(checkRateLimit($key, 5, 60));
        $this->assertGreaterThanOrEqual(0, getRateLimitRemaining($key, 5, 60));
        resetRateLimit($key);
        $this->assertSame(5, getRateLimitRemaining($key, 5, 60));
    }

    public function testOutboundUrlAndContentDisposition(): void
    {
        $this->assertNull(sanitizeOutboundHttpsUrl('http://example.com'));
        $this->assertNull(sanitizeOutboundHttpsUrl('javascript:alert(1)'));
        $this->assertSame('https://example.com/a', sanitizeOutboundHttpsUrl('https://example.com/a'));

        $disp = buildSafeContentDisposition("evil\r\nName.pdf");
        $this->assertStringStartsWith('attachment; filename="', $disp);
        $this->assertStringNotContainsString("\r", $disp);
        $this->assertStringNotContainsString("\n", $disp);
    }
}
