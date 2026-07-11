<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Course\Access;
use EduBasic\Subscription\Catalog;
use PHPUnit\Framework\TestCase;

final class CourseAccessTest extends TestCase
{
    protected function setUp(): void
    {
        Access::resetUserStatusCache();
    }

    public function testInvalidIdsDenied(): void
    {
        $this->assertFalse(Access::hasAccess(0, 0));
        $this->assertFalse(Access::hasAccess(1, 0));
        $this->assertFalse(Catalog::hasCourseAccess(0, 0));
    }

    public function testIsExplicitlyFreeCourse(): void
    {
        $this->assertTrue(Access::isExplicitlyFreeCourse(['is_free' => 1, 'subscription_level' => 'basic']));
        $this->assertTrue(Access::isExplicitlyFreeCourse(['is_free' => 0, 'subscription_level' => 'free']));
        $this->assertFalse(Access::isExplicitlyFreeCourse(['is_free' => 0, 'subscription_level' => 'premium']));
    }

    public function testIsActivatedStudent(): void
    {
        $this->assertTrue(Access::isActivatedStudent([
            'role' => 'student',
            'is_active' => 1,
            'email_verified' => 1,
            'admin_approved' => 1,
        ]));
        $this->assertFalse(Access::isActivatedStudent([
            'role' => 'student',
            'is_active' => 0,
            'email_verified' => 1,
            'admin_approved' => 1,
        ]));
        $this->assertFalse(Access::isActivatedStudent([
            'role' => 'instructor',
            'is_active' => 1,
            'email_verified' => 1,
            'admin_approved' => 1,
        ]));
    }

    public function testPlanLevelCoversCourse(): void
    {
        $this->assertTrue(Access::planLevelCoversCourse('premium', 'basic', 10.0));
        $this->assertTrue(Access::planLevelCoversCourse('advanced', 'intermediate', 10.0));
        $this->assertFalse(Access::planLevelCoversCourse('basic', 'premium', 10.0));
        $this->assertTrue(Access::planLevelCoversCourse('basic', 'all', 9.99));
        $this->assertFalse(Access::planLevelCoversCourse('free', 'all', 0.0));
        $this->assertFalse(Access::planLevelCoversCourse('basic', '', 10.0));
        $this->assertNull(Access::planLevelCoversCourse('unknown', 'basic', 10.0));
        $this->assertNull(Access::planLevelCoversCourse('basic', 'mystery', 10.0));
    }

    public function testBcWrapperAndSubscriptionFlag(): void
    {
        require_once dirname(__DIR__) . '/includes/subscription_functions.php';
        $this->assertTrue(function_exists('hasAccessToCourse'));
        $this->assertSame(
            Access::hasAccess(0, 0),
            hasAccessToCourse(0, 0)
        );
        $this->assertIsBool(Access::subscriptionSystemEnabled());
    }
}
