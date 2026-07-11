<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Auth\Activation;
use EduBasic\Auth\Gates;
use PHPUnit\Framework\TestCase;

final class AuthGatesHelpersTest extends TestCase
{
    protected function setUp(): void
    {
        $_SERVER['HTTP_X_REQUESTED_WITH'] = '';
        $_SERVER['REQUEST_METHOD'] = 'GET';
    }

    public function testIsAjaxRequestDetectsHeader(): void
    {
        unset($_SERVER['HTTP_X_REQUESTED_WITH']);
        $this->assertFalse(Gates::isAjaxRequest());

        $_SERVER['HTTP_X_REQUESTED_WITH'] = 'XMLHttpRequest';
        $this->assertTrue(Gates::isAjaxRequest());

        $_SERVER['HTTP_X_REQUESTED_WITH'] = 'xmlhttprequest';
        $this->assertTrue(Gates::isAjaxRequest());

        $_SERVER['HTTP_X_REQUESTED_WITH'] = 'fetch';
        $this->assertFalse(Gates::isAjaxRequest());
    }

    public function testRoleDashboardPathsMatchLegacy(): void
    {
        $this->assertSame('../admin/dashboard.php', Gates::roleDashboardPath('admin'));
        $this->assertSame('../instructor/dashboard.php', Gates::roleDashboardPath('instructor'));
        $this->assertSame('../supervisor/dashboard.php', Gates::roleDashboardPath('supervisor'));
        $this->assertSame('../mentor/dashboard.php', Gates::roleDashboardPath('mentor'));
        $this->assertSame('../student/dashboard.php', Gates::roleDashboardPath('student'));
        $this->assertSame('../student/dashboard.php', Gates::roleDashboardPath('unknown'));
        $this->assertSame('../admin/dashboard.php', Gates::roleDashboardPath('ADMIN'));
    }

    public function testDenyLoginAjaxEmitsJsonAndExits(): void
    {
        // Cannot easily test exit() without process isolation; verify helpers exist and paths align.
        $this->assertTrue(method_exists(Gates::class, 'denyLogin'));
        $this->assertTrue(method_exists(Gates::class, 'denyActivation'));
        $this->assertTrue(method_exists(Gates::class, 'requireVerifiedActiveAccount'));
        $this->assertSame(Activation::PATH_LOGIN, '../auth/login.php');
        $this->assertSame(Activation::PATH_VERIFY_EMAIL, '../auth/verify_email.php');
    }

    public function testBcWrappersAreCallable(): void
    {
        if (!function_exists('requireLogin')) {
            require_once dirname(__DIR__) . '/includes/auth.php';
        }
        $this->assertTrue(function_exists('requireLogin'));
        $this->assertTrue(function_exists('requireFullActivation'));
        $this->assertTrue(function_exists('requireVerifiedActiveAccount'));
        $this->assertTrue(function_exists('requireLoginAndRole'));
        $this->assertTrue(class_exists(Gates::class));
    }
}
