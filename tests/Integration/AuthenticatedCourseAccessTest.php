<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Course\Access as CourseAccess;
use EduBasic\Course\Enrollment;
use EduBasic\Course\PageAuth;
use EduBasic\Course\Progress;
use EduBasic\Database\Connection;
use EduBasic\Subscription\Catalog;
use EduBasic\Subscription\UserSubscriptions;
use PHPUnit\Framework\TestCase;

/**
 * Integration tests using real local DB rows (no HTTP login).
 * Exercises typed facades with fixture IDs discovered from the database.
 */
final class AuthenticatedCourseAccessTest extends TestCase
{
    private PDO $pdo;

    protected function setUp(): void
    {
        $pdo = Connection::pdo();
        if ($pdo === null) {
            $this->markTestSkipped('Database unavailable');
        }
        $this->pdo = $pdo;
        // Course\Access caches user activation status per request
        if (method_exists(CourseAccess::class, 'resetUserStatusCache')) {
            CourseAccess::resetUserStatusCache();
        }
    }

    /**
     * @return array{student_id:int, course_id:int, directory_name:string}|null
     */
    private function findEnrolledFreeCourseFixture(): ?array
    {
        $stmt = $this->pdo->query("
            SELECT e.student_id, e.course_id, c.directory_name
            FROM enrollments e
            JOIN courses c ON c.id = e.course_id AND c.is_active = 1
                AND (c.is_free = 1 OR c.subscription_level = 'free')
            JOIN users u ON u.id = e.student_id
                AND u.role = 'student'
                AND u.is_active = 1
                AND u.email_verified = 1
                AND u.admin_approved = 1
            ORDER BY e.id DESC
            LIMIT 1
        ");
        $row = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : false;
        return is_array($row) ? [
            'student_id' => (int) $row['student_id'],
            'course_id' => (int) $row['course_id'],
            'directory_name' => (string) $row['directory_name'],
        ] : null;
    }

    /**
     * @return array{user_id:int, plan_id:int}|null
     */
    private function findActiveSubscriberFixture(): ?array
    {
        $stmt = $this->pdo->query("
            SELECT us.user_id, us.plan_id
            FROM user_subscriptions us
            JOIN users u ON u.id = us.user_id AND u.role = 'student' AND u.is_active = 1
            WHERE us.status = 'active' AND us.end_date >= CURDATE()
            ORDER BY us.id DESC
            LIMIT 1
        ");
        $row = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : false;
        return is_array($row) ? [
            'user_id' => (int) $row['user_id'],
            'plan_id' => (int) $row['plan_id'],
        ] : null;
    }

    public function testFreeEnrolledStudentHasCourseAccess(): void
    {
        $fx = $this->findEnrolledFreeCourseFixture();
        if ($fx === null) {
            $this->markTestSkipped('No free enrolled student fixture');
        }

        $userId = $fx['student_id'];
        $courseId = $fx['course_id'];

        $this->assertTrue(
            CourseAccess::hasAccess($userId, $courseId),
            'Free course should grant subscription entitlement'
        );
        $this->assertTrue(
            Enrollment::checkAccess($courseId, $userId),
            'Enrolled student should pass enrollment gate'
        );
        $this->assertTrue(Enrollment::canAccessContent($courseId, null, $userId));

        $enrolled = Enrollment::enrolledCourses($userId);
        $this->assertNotEmpty($enrolled);
        $ids = array_map(static fn(array $r): int => (int) ($r['id'] ?? 0), $enrolled);
        $this->assertContains($courseId, $ids);

        $progress = Enrollment::progress($courseId, $userId);
        $this->assertIsArray($progress);
        $this->assertSame($courseId, (int) ($progress['course_id'] ?? 0));
    }

    public function testProgressFacadeReadsEnrollment(): void
    {
        $fx = $this->findEnrolledFreeCourseFixture();
        if ($fx === null) {
            $this->markTestSkipped('No free enrolled student fixture');
        }

        $progress = Progress::make($this->pdo);
        $row = $progress->get($fx['student_id'], $fx['course_id']);
        $this->assertIsArray($row);
        $this->assertArrayHasKey('enrollment_id', $row);
        $this->assertArrayHasKey('completion_status', $row);

        $slide = $progress->getCurrentSlide($fx['student_id'], $fx['course_id']);
        $this->assertGreaterThanOrEqual(1, $slide);

        $all = $progress->allForUser($fx['student_id']);
        $this->assertIsArray($all);
        $this->assertNotEmpty($all);

        $stats = $progress->completionStats($fx['student_id']);
        $this->assertGreaterThanOrEqual(1, (int) $stats['total_enrollments']);
    }

    public function testPageAuthLoadsCourseByDirectory(): void
    {
        $fx = $this->findEnrolledFreeCourseFixture();
        if ($fx === null) {
            $this->markTestSkipped('No free enrolled student fixture');
        }

        $course = PageAuth::loadActiveCourseByDirectory($this->pdo, $fx['directory_name']);
        $this->assertIsArray($course);
        $this->assertSame($fx['course_id'], (int) ($course['id'] ?? 0));

        $user = [
            'id' => $fx['student_id'],
            'role' => 'student',
        ];
        $access = PageAuth::evaluateAccess($this->pdo, $user, $fx['course_id']);
        $this->assertTrue($access['has_enrollment']);
        $this->assertTrue($access['has_subscription_access']);
        $this->assertTrue($access['has_access']);
    }

    public function testActiveSubscriberCatalogHelpers(): void
    {
        $fx = $this->findActiveSubscriberFixture();
        if ($fx === null) {
            $this->markTestSkipped('No active subscriber fixture');
        }

        $sub = UserSubscriptions::current($fx['user_id']);
        $this->assertIsArray($sub);
        $this->assertSame($fx['plan_id'], (int) ($sub['plan_id'] ?? 0));

        $viaCatalog = Catalog::userSubscription($fx['user_id']);
        $this->assertIsArray($viaCatalog);

        $history = UserSubscriptions::history($fx['user_id']);
        $this->assertNotEmpty($history);

        $stats = UserSubscriptions::stats($fx['user_id']);
        $this->assertGreaterThanOrEqual(1, (int) $stats['total_subscriptions']);
        $this->assertNotNull($stats['active_subscription']);
    }

    public function testEnrollmentStatsForRealCourse(): void
    {
        $fx = $this->findEnrolledFreeCourseFixture();
        if ($fx === null) {
            $this->markTestSkipped('No free enrolled student fixture');
        }

        $stats = Enrollment::enrollmentStats($fx['course_id']);
        $this->assertGreaterThanOrEqual(1, (int) $stats['total_enrollments']);
        $this->assertArrayHasKey('completion_rate', $stats);
    }
}
