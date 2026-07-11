<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Course\PageAuth;
use PHPUnit\Framework\TestCase;

final class CoursePageAuthTest extends TestCase
{
    public function testResolveDirectoryFromScriptFilename(): void
    {
        $this->assertSame(
            'BackPainManagement',
            PageAuth::resolveDirectory('/var/www/courses/BackPainManagement/index.php', null)
        );
        $this->assertSame(
            'TraumaResus',
            PageAuth::resolveDirectory('', '/EduBasic/courses/TraumaResus/index.php')
        );
        $this->assertSame('', PageAuth::resolveDirectory('', ''));
    }

    public function testLoginRedirectUrlAddsDepth(): void
    {
        unset($_GET['redirect_depth']);
        $url = PageAuth::loginRedirectUrl('/EduBasic/courses/Foo/index.php', '/EduBasic');
        $this->assertStringContainsString('/EduBasic/auth/login.php', $url);
        $this->assertStringContainsString('redirect=', $url);
        $this->assertStringContainsString('redirect_depth=1', $url);

        $_GET['redirect_depth'] = '2';
        $url2 = PageAuth::loginRedirectUrl('/EduBasic/courses/Foo/index.php', '/EduBasic');
        $this->assertStringContainsString('redirect_depth=3', $url2);
        unset($_GET['redirect_depth']);
    }

    public function testDenyRedirectUrlVariants(): void
    {
        $course = ['id' => 9, 'title' => 'Demo Course'];

        $adminish = PageAuth::denyRedirectUrl($course, [
            'has_access' => false,
            'has_subscription_access' => false,
            'has_enrollment' => false,
            'role' => 'instructor',
        ], '/EduBasic');
        $this->assertStringContainsString('error=access_denied', $adminish);

        $needEnroll = PageAuth::denyRedirectUrl($course, [
            'has_access' => false,
            'has_subscription_access' => true,
            'has_enrollment' => false,
            'role' => 'student',
        ], '/EduBasic');
        $this->assertStringContainsString('error=enrollment_required', $needEnroll);
    }

    public function testIsAjaxRequest(): void
    {
        unset($_SERVER['HTTP_X_REQUESTED_WITH']);
        $this->assertFalse(PageAuth::isAjaxRequest());
        $_SERVER['HTTP_X_REQUESTED_WITH'] = 'XMLHttpRequest';
        $this->assertTrue(PageAuth::isAjaxRequest());
        unset($_SERVER['HTTP_X_REQUESTED_WITH']);
    }
}
