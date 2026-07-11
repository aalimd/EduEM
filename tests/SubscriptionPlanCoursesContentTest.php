<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Subscription\Catalog;
use EduBasic\Subscription\Content;
use EduBasic\Subscription\PlanCourses;
use PHPUnit\Framework\TestCase;

final class SubscriptionPlanCoursesContentTest extends TestCase
{
    public function testPlanCoursesInvalidIds(): void
    {
        $this->assertSame([], PlanCourses::matrixRows(0));
        $this->assertSame([], PlanCourses::accessibleCourses(0));
        $this->assertSame([], Catalog::planCourseMatrix(0));
        $this->assertFalse(PlanCourses::isEditablePlan(null, 0));
        $this->assertFalse(PlanCourses::isEditableCourse(null, 0));
        $this->assertNull(PlanCourses::coursePermissionTarget(null, 0));
        $this->assertFalse(PlanCourses::assignCourse(0, 1));
        $this->assertFalse(PlanCourses::removeCourse(0, 1));
        $this->assertFalse(PlanCourses::copyPermissions(1, 1));
    }

    public function testPermissionStatsEmptyShape(): void
    {
        $empty = PlanCourses::emptyPermissionStats();
        $this->assertArrayHasKey('total_courses', $empty);
        $this->assertArrayHasKey('accessible_courses', $empty);
        $this->assertSame(0, $empty['total_courses']);

        // plan 0 yields empty matrix -> empty-ish stats
        $stats = PlanCourses::permissionStats(0);
        $this->assertArrayHasKey('total_courses', $stats);
        $this->assertSame(0, $stats['total_courses']);
    }

    public function testContentHelpersReturnArrays(): void
    {
        $this->assertIsArray(Content::features());
        $this->assertIsArray(Content::faqs());
        $this->assertIsArray(Content::activeCourses());
        $this->assertIsArray(Content::statistics());
        $this->assertIsArray(Content::planFeatures([]));
        $this->assertIsArray(Catalog::features());
        $this->assertIsArray(Catalog::faqs());
        $this->assertIsArray(Catalog::statistics());
        $this->assertIsArray(Catalog::activeCourses());
    }

    public function testBcWrappers(): void
    {
        require_once dirname(__DIR__) . '/includes/subscription_functions.php';
        $this->assertTrue(function_exists('buildPlanCourseMatrixRows'));
        $this->assertTrue(function_exists('getCoursePermissionStats'));
        $this->assertTrue(function_exists('getSubscriptionStatistics'));
        $this->assertTrue(function_exists('getSubscriptionFeatures'));
        $this->assertTrue(function_exists('getAllCourses'));
        $this->assertTrue(function_exists('assignCourseToPlan'));
        $this->assertTrue(function_exists('syncCoursePlanAssignments'));
        $this->assertSame([], buildPlanCourseMatrixRows(0));
        $this->assertIsArray(getSubscriptionStatistics());
        $this->assertIsArray(getAllCourses());
    }
}
