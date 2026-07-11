<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Certificates\Service as Certificates;
use EduBasic\Security\Http;
use PHPUnit\Framework\TestCase;

final class CertificatesAndSecurityTest extends TestCase
{
    public function testCertificateNumberAndVerificationCodeFormat(): void
    {
        $num = Certificates::generateNumber(42, 7);
        $this->assertMatchesRegularExpression('/^CERT-\d{4}-\d{6}-\d{8}-\d{4}$/', $num);
        $code = Certificates::generateVerificationCode();
        $this->assertSame(32, strlen($code));
        $this->assertTrue(ctype_xdigit($code));
    }

    public function testDefaultSettingsShape(): void
    {
        $s = Certificates::defaultSettings();
        $this->assertArrayHasKey('certificate_title', $s);
        $this->assertArrayHasKey('primary_color', $s);
        $this->assertSame('#1e40af', $s['primary_color']);
        $settings = Certificates::settings();
        $this->assertIsArray($settings);
        $this->assertArrayHasKey('certificate_title', $settings);
    }

    public function testCertificateLookupsInvalidIds(): void
    {
        $this->assertSame([], Certificates::forUser(0));
        $this->assertFalse(Certificates::byId(0));
        $this->assertFalse(Certificates::verify(''));
        $this->assertFalse(Certificates::forUserCourse(0, 1));
        $this->assertFalse(Certificates::trackDownload(0));
        $this->assertFalse(Certificates::trackEmail(0));
        $this->assertIsArray(Certificates::signatures());
    }

    public function testBcCertificateWrappers(): void
    {
        require_once dirname(__DIR__) . '/includes/certificate_functions.php';
        $this->assertTrue(function_exists('generateCertificateNumber'));
        $this->assertSame(
            strlen(Certificates::generateVerificationCode()),
            strlen(generateVerificationCode())
        );
        $this->assertIsArray(getCertificateSettings());
        $this->assertFalse(getCertificateById(0));
        $this->assertSame([], getUserCertificates(0));
    }

    public function testOutboundUrlAndContentDisposition(): void
    {
        $this->assertSame(
            'https://example.com/a',
            Http::sanitizeOutboundHttpsUrl('https://example.com/a')
        );
        $this->assertNull(Http::sanitizeOutboundHttpsUrl('http://example.com'));
        $this->assertNull(Http::sanitizeOutboundHttpsUrl('javascript:alert(1)'));
        $this->assertNull(Http::sanitizeOutboundHttpsUrl('https://user:pass@example.com/'));

        $disp = Http::buildSafeContentDisposition("report\r\n.pdf");
        $this->assertStringContainsString('attachment;', $disp);
        $this->assertStringContainsString('filename=', $disp);

        $this->assertSame('&lt;b&gt;', Http::sanitizeForDatabase('<b>'));
        $this->assertSame(['a' => '&amp;'], Http::sanitizeForDatabase(['a' => '&']));
    }
}
