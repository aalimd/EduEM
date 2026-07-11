<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Security\Http;
use EduBasic\Security\RateLimit;
use EduBasic\Security\Uploads;
use PHPUnit\Framework\TestCase;

final class SecurityRateLimitUploadsTest extends TestCase
{
    public function testUploadExtensionAllowlist(): void
    {
        $this->assertTrue(Uploads::isAllowedExtension('notes.pdf'));
        $this->assertTrue(Uploads::isAllowedExtension('photo.JPG'));
        $this->assertFalse(Uploads::isAllowedExtension('shell.php'));
        $this->assertFalse(Uploads::isAllowedExtension('x.phtml'));
        $this->assertFalse(Uploads::isAllowedExtension('evil.php.pdf'));
        $this->assertFalse(Uploads::isAllowedExtension('noext'));
        $this->assertFalse(Uploads::isAllowedExtension("bad\0name.pdf"));
        $this->assertContains('pdf', Uploads::ALLOWED_EXTENSIONS);
        $this->assertArrayHasKey('pdf', Uploads::allowedMimesByExtension());
    }

    public function testIsSafeFileUploadRejectsNonUploadArray(): void
    {
        $this->assertFalse(Uploads::isSafe([]));
        $this->assertFalse(Uploads::isSafe([
            'tmp_name' => '/tmp/not-a-real-upload',
            'name' => 'a.pdf',
            'size' => 100,
            'error' => UPLOAD_ERR_OK,
        ]));
    }

    public function testRateLimitCheckAndReset(): void
    {
        $key = 'phpunit_' . bin2hex(random_bytes(8));
        RateLimit::reset($key);

        $this->assertTrue(RateLimit::check($key, 3, 60));
        $this->assertTrue(RateLimit::check($key, 3, 60));
        $this->assertTrue(RateLimit::check($key, 3, 60));
        // 4th within window should fail
        $this->assertFalse(RateLimit::check($key, 3, 60));

        $remaining = RateLimit::remaining($key, 3, 60);
        $this->assertSame(0, $remaining);

        RateLimit::reset($key);
        $this->assertSame(3, RateLimit::remaining($key, 3, 60));
        $this->assertTrue(RateLimit::check($key, 3, 60));
        RateLimit::reset($key);
    }

    public function testContentTypeAndBcWrappers(): void
    {
        $this->assertSame('application/pdf', Http::sanitizeContentTypeHeader('Application/PDF'));
        $this->assertSame('application/octet-stream', Http::sanitizeContentTypeHeader('text/html; charset=utf-8'));

        require_once dirname(__DIR__) . '/includes/security.php';
        $this->assertTrue(function_exists('checkRateLimit'));
        $this->assertTrue(function_exists('isSafeFileUpload'));
        $this->assertSame(
            Http::sanitizeContentTypeHeader('image/png'),
            sanitizeContentTypeHeader('image/png')
        );

        $k = 'phpunit_bc_' . bin2hex(random_bytes(4));
        resetRateLimit($k);
        $this->assertTrue(checkRateLimit($k, 2, 60));
        $this->assertTrue(checkRateLimit($k, 2, 60));
        $this->assertFalse(checkRateLimit($k, 2, 60));
        resetRateLimit($k);
    }
}
