<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Auth\Access;
use EduBasic\Auth\Activation;
use EduBasic\Auth\Gates;
use EduBasic\Course\Access as CourseAccess;
use EduBasic\Course\Enrollment;
use EduBasic\Course\PageAuth;
use EduBasic\Course\Progress;
use EduBasic\Course\Shell;
use EduBasic\Database\Connection;
use EduBasic\Foundation\Maintenance;
use EduBasic\Foundation\Version;
use EduBasic\Subscription\Catalog;
use EduBasic\Subscription\Content;
use EduBasic\Subscription\Mutations;
use EduBasic\Subscription\Payment;
use EduBasic\Subscription\PlanCourses;
use EduBasic\Subscription\Plans;
use EduBasic\Subscription\UserSubscriptions;
use PHPUnit\Framework\TestCase;

/**
 * Lightweight integration smoke — no authenticated session required.
 * Guards against upgrade regressions in core bootstrapping.
 */
final class BootstrapSmokeTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        // Mimic local web environment without starting a real request
        $_SERVER['HTTP_HOST'] = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $_SERVER['SERVER_NAME'] = $_SERVER['SERVER_NAME'] ?? 'localhost';
        $_SERVER['REQUEST_URI'] = $_SERVER['REQUEST_URI'] ?? '/EduBasic/';
        $_SERVER['SCRIPT_FILENAME'] = $_SERVER['SCRIPT_FILENAME'] ?? dirname(__DIR__, 2) . '/index.php';
        $_SERVER['DOCUMENT_ROOT'] = $_SERVER['DOCUMENT_ROOT'] ?? '/Applications/XAMPP/xamppfiles/htdocs';

        require_once dirname(__DIR__, 2) . '/bootstrap.php';
    }

    public function testPlatformVersionAndPhpGate(): void
    {
        $this->assertTrue(Version::phpSatisfied());
        $this->assertTrue(version_compare(PHP_VERSION, '8.4.0', '>='));
        $summary = Version::summary();
        $this->assertSame('EduBasic', $summary['code']);
    }

    public function testDatabaseConnectionAvailableLocally(): void
    {
        $pdo = Connection::pdo();
        $this->assertInstanceOf(PDO::class, $pdo);
        $one = $pdo->query('SELECT 1')->fetchColumn();
        $this->assertTrue((int) $one === 1);
    }

    public function testCoreFacadesLoad(): void
    {
        $this->assertFalse(Access::isLoggedIn());
        $this->assertIsBool(Catalog::isEnabled());
        $this->assertIsArray(Catalog::plans());
        $this->assertFalse(Mutations::create(0, 0));
        $this->assertFalse(CourseAccess::hasAccess(0, 0));
        $this->assertSame(0, Shell::wordCount(''));
        $this->assertSame(Activation::PATH_LOGIN, Activation::redirectTarget(0, false));
        $this->assertFalse(Gates::isAjaxRequest());
        $this->assertIsBool(Maintenance::isEnabled());
        $this->assertIsArray(Plans::list());
        $this->assertNull(UserSubscriptions::current(0));
        $this->assertIsArray(Content::statistics());
        $this->assertSame([], PlanCourses::matrixRows(0));
        $this->assertFalse(Payment::processStatusUpdate(0, 'completed', 1)['success']);
    }

    public function testProgressFacadeSafeWithoutEnrollment(): void
    {
        $pdo = Connection::pdo();
        $this->assertInstanceOf(PDO::class, $pdo);
        $progress = Progress::make($pdo);
        $result = $progress->updateProgress(1, 1, 'completed');
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        // May fail for missing enrollment/access — must not throw
        $this->assertIsBool((bool) $result['success']);
        $stats = $progress->completionStats(1);
        $this->assertArrayHasKey('total_enrollments', $stats);
    }

    public function testEnrollmentFacadeSafeWithoutSession(): void
    {
        $this->assertSame('completed', Enrollment::completionStatusFromPercentage(100));
        $this->assertFalse(Enrollment::checkAccess(0));
        $this->assertSame([], Enrollment::enrolledCourses(0));
        $this->assertSame(0, (int) Enrollment::enrollmentStats(0)['total_enrollments']);
        $this->assertFalse(Enrollment::canAccessContent(0));
    }

    public function testPageAuthPureHelpers(): void
    {
        $this->assertSame(
            'StandardTemplate',
            PageAuth::resolveDirectory('/x/courses/StandardTemplate/index.php')
        );
        $url = PageAuth::loginRedirectUrl('/EduBasic/courses/X/index.php', '/EduBasic');
        $this->assertStringContainsString('login.php', $url);
        $deny = PageAuth::denyRedirectUrl(
            ['id' => 1, 'title' => 'T'],
            [
                'has_access' => false,
                'has_subscription_access' => true,
                'has_enrollment' => false,
                'role' => 'student',
            ],
            '/EduBasic'
        );
        $this->assertStringContainsString('enrollment_required', $deny);
    }

    public function testSubscriptionAndCourseFacadesCoherent(): void
    {
        $this->assertIsArray(Catalog::plans());
        $this->assertIsArray(Catalog::statistics());
        $this->assertIsArray(Catalog::features());
        $this->assertSame([], Catalog::planCourseMatrix(0));
        $this->assertNull(Catalog::userSubscription(0));
        $this->assertFalse(CourseAccess::hasAccess(0, 0));
        $this->assertFalse(CourseAccess::hasAccess(0, 999999));
        $this->assertSame('primary', Shell::normalizeTone('nope'));
        $this->assertGreaterThanOrEqual(3, Shell::estimateMinutes(['title' => 'A'], [], [], [], [], [], [], [], ''));
    }

    public function testPublicVersionEndpointContractViaInclude(): void
    {
        // version.php is self-contained and public
        ob_start();
        try {
            include dirname(__DIR__, 2) . '/api/version.php';
        } catch (Throwable $e) {
            ob_end_clean();
            $this->fail('version.php threw: ' . $e->getMessage());
        }
        $out = (string) ob_get_clean();
        $data = json_decode($out, true);
        $this->assertIsArray($data);
        $this->assertTrue($data['success'] ?? false);
        $this->assertTrue($data['php']['satisfied'] ?? false);
        $this->assertSame('EduBasic', $data['code'] ?? null);
    }
}
