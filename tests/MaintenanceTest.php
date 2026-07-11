<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Foundation\Maintenance;
use PHPUnit\Framework\TestCase;

final class MaintenanceTest extends TestCase
{
    public function testIsEnabledIsBoolean(): void
    {
        $this->assertIsBool(Maintenance::isEnabled());
    }

    public function testAllowedRequestForLoginAndMaintenance(): void
    {
        $this->assertTrue(Maintenance::isAllowedRequest('/EduBasic/auth/login.php', '/EduBasic/auth/login.php'));
        $this->assertTrue(Maintenance::isAllowedRequest('/auth/maintenance.php', '/auth/maintenance.php'));
        $this->assertFalse(Maintenance::isAllowedRequest('/student/dashboard.php', '/EduBasic/student/dashboard.php'));
    }

    public function testPathForScriptMatchesLegacy(): void
    {
        $this->assertSame('maintenance.php', Maintenance::pathForScript('/EduBasic/auth/login.php'));
        $this->assertSame('../../auth/maintenance.php', Maintenance::pathForScript('/EduBasic/courses/foo/index.php'));
        $this->assertSame('../auth/maintenance.php', Maintenance::pathForScript('/EduBasic/student/dashboard.php'));
        $this->assertSame('../auth/maintenance.php', Maintenance::pathForScript('/EduBasic/admin/dashboard.php'));
        $this->assertSame('../auth/maintenance.php', Maintenance::pathForScript('/EduBasic/index.php'));
    }

    public function testBcWrapperExists(): void
    {
        if (!function_exists('checkMaintenanceMode')) {
            require_once dirname(__DIR__) . '/includes/auth.php';
        }
        $this->assertTrue(function_exists('checkMaintenanceMode'));
        $this->assertTrue(method_exists(Maintenance::class, 'enforce'));
    }
}
