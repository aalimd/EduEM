<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Course\Enrollment;
use EduBasic\Database\Connection;
use PHPUnit\Framework\TestCase;

final class CourseEnrollmentTest extends TestCase
{
    public function testCompletionStatusFromPercentage(): void
    {
        $this->assertSame('not_started', Enrollment::completionStatusFromPercentage(0));
        $this->assertSame('in_progress', Enrollment::completionStatusFromPercentage(1));
        $this->assertSame('in_progress', Enrollment::completionStatusFromPercentage(99));
        $this->assertSame('completed', Enrollment::completionStatusFromPercentage(100));
        $this->assertSame('completed', Enrollment::completionStatusFromPercentage(150));
        $this->assertSame('not_started', Enrollment::completionStatusFromPercentage(-5));
    }

    public function testInvalidIdsAreSafe(): void
    {
        $this->assertFalse(Enrollment::checkAccess(0, 1));
        $this->assertFalse(Enrollment::checkAccess(1, 0));
        $this->assertFalse(Enrollment::hasCompleted(0, 1));
        $this->assertNull(Enrollment::progress(0, 1));
        $this->assertFalse(Enrollment::verifyOwnership(0, 1));
        $this->assertFalse(Enrollment::updateProgress(0, 1, 50));
        $this->assertSame([], Enrollment::enrolledCourses(0));

        $stats = Enrollment::enrollmentStats(0);
        $this->assertSame(0, (int) $stats['total_enrollments']);
        $this->assertArrayHasKey('completion_rate', $stats);
    }

    public function testCurrentCourseIdSync(): void
    {
        Enrollment::setCurrentCourseId(42);
        $this->assertSame(42, Enrollment::currentCourseId());
        $this->assertSame(42, (int) ($GLOBALS['CURRENT_COURSE_ID'] ?? 0));
        Enrollment::setCurrentCourseId(0);
        $this->assertSame(0, Enrollment::currentCourseId());
    }

    public function testBcWrappersAndDbSafeCalls(): void
    {
        // Load without running full course_auth side effects: functions only if already defined
        // via subscription-free path — require_once course_auth would redirect/login.
        // Exercise class against DB when available.
        $pdo = Connection::pdo();
        if ($pdo === null) {
            $this->markTestSkipped('Database unavailable');
        }

        $this->assertFalse(Enrollment::checkAccess(999999, 999999));
        $this->assertFalse(Enrollment::hasCompleted(999999, 999999));
        $this->assertNull(Enrollment::progress(999999, 999999));
        $this->assertFalse(Enrollment::verifyOwnership(999999, 999999));
        $this->assertFalse(Enrollment::updateProgress(999999, 999999, 10));
        $this->assertSame([], Enrollment::enrolledCourses(999999));
        $stats = Enrollment::enrollmentStats(999999);
        $this->assertSame(0, (int) $stats['total_enrollments']);
    }
}
