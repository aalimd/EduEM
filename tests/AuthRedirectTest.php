<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Auth\Redirect;
use PHPUnit\Framework\TestCase;

final class AuthRedirectTest extends TestCase
{
    public function testTruthy(): void
    {
        $this->assertTrue(Redirect::isTruthy('1'));
        $this->assertTrue(Redirect::isTruthy('true'));
        $this->assertTrue(Redirect::isTruthy('YES'));
        $this->assertFalse(Redirect::isTruthy('0'));
        $this->assertFalse(Redirect::isTruthy('no'));
        $this->assertFalse(Redirect::isTruthy(''));
    }

    public function testSanitizeRejectsOpenRedirects(): void
    {
        $this->assertNull(Redirect::sanitizeInternal('https://evil.example/phish', 'localhost', ''));
        $this->assertNull(Redirect::sanitizeInternal('//evil.example/phish', 'localhost', ''));
        $this->assertNull(Redirect::sanitizeInternal('javascript:alert(1)', 'localhost', ''));
        $this->assertNull(Redirect::sanitizeInternal('../etc/passwd', 'localhost', ''));
        $this->assertNull(Redirect::sanitizeInternal('', 'localhost', ''));
    }

    public function testSanitizeAcceptsInternalPaths(): void
    {
        $this->assertSame('/student/dashboard.php', Redirect::sanitizeInternal('/student/dashboard.php', 'localhost', ''));
        $this->assertSame(
            '/EduBasic/student/dashboard.php',
            Redirect::sanitizeInternal('/student/dashboard.php', 'localhost', '/EduBasic')
        );
        $this->assertSame(
            '/EduBasic/admin/dashboard.php',
            Redirect::sanitizeInternal('https://localhost/EduBasic/admin/dashboard.php', 'localhost', '/EduBasic')
        );
    }

    public function testMaskEmailAndAppendQuery(): void
    {
        $masked = Redirect::maskEmail('admin@example.com');
        $this->assertStringContainsString('@', $masked);
        $this->assertStringContainsString('*', $masked);
        $this->assertStringNotContainsString('admin@example.com', $masked);

        $url = Redirect::appendQuery('/auth/login.php', 'next', '/student/dashboard.php');
        $this->assertStringContainsString('next=', $url);
        $this->assertStringStartsWith('/auth/login.php?', $url);
    }

    public function testRoleDashboardRelative(): void
    {
        $this->assertSame('admin/dashboard.php', Redirect::roleDashboardRelative('admin'));
        $this->assertSame('student/dashboard.php', Redirect::roleDashboardRelative('student'));
        $this->assertSame('student/dashboard.php', Redirect::roleDashboardRelative('unknown'));
    }

    public function testIsHomeScript(): void
    {
        $this->assertTrue(Redirect::isHomeScript('/index.php', '/index.php'));
        $this->assertTrue(Redirect::isHomeScript('/index.html', '/index.html'));
        $this->assertFalse(Redirect::isHomeScript('/EduBasic/index.php', '/EduBasic/index.php'));
        $this->assertFalse(Redirect::isHomeScript('/student/dashboard.php', '/student/dashboard.php'));
        $this->assertTrue(method_exists(Redirect::class, 'maybeRedirectLoggedInFromHome'));
    }
}
