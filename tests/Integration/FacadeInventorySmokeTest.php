<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Auth\Access;
use EduBasic\Auth\Activation;
use EduBasic\Auth\BetaAck;
use EduBasic\Auth\Gates;
use EduBasic\Auth\Redirect;
use EduBasic\Course\Access as CourseAccess;
use EduBasic\Course\Enrollment;
use EduBasic\Course\PageAuth;
use EduBasic\Course\Progress;
use EduBasic\Course\Shell;
use EduBasic\Database\Connection;
use EduBasic\Foundation\Maintenance;
use EduBasic\Foundation\Version;
use EduBasic\Http\JsonResponse;
use EduBasic\Security\Csrf;
use EduBasic\Subscription\Catalog;
use EduBasic\Subscription\Content;
use EduBasic\Subscription\Currency;
use EduBasic\Subscription\Levels;
use EduBasic\Subscription\Mutations;
use EduBasic\Subscription\Payment;
use EduBasic\Subscription\PaymentStatus;
use EduBasic\Subscription\PlanCourses;
use EduBasic\Subscription\Plans;
use EduBasic\Subscription\Promotion;
use EduBasic\Subscription\Schema;
use EduBasic\Subscription\System;
use EduBasic\Subscription\UserSubscriptions;
use PHPUnit\Framework\TestCase;

/**
 * Ensures modernization facades remain loadable and basic contracts hold.
 */
final class FacadeInventorySmokeTest extends TestCase
{
    public function testAllPrimaryFacadesAreLoadable(): void
    {
        $classes = [
            Access::class,
            Activation::class,
            BetaAck::class,
            Gates::class,
            Redirect::class,
            CourseAccess::class,
            Enrollment::class,
            PageAuth::class,
            Progress::class,
            Shell::class,
            Connection::class,
            Maintenance::class,
            Version::class,
            JsonResponse::class,
            Csrf::class,
            Catalog::class,
            Content::class,
            Currency::class,
            Levels::class,
            Mutations::class,
            Payment::class,
            PaymentStatus::class,
            PlanCourses::class,
            Plans::class,
            Promotion::class,
            Schema::class,
            System::class,
            UserSubscriptions::class,
        ];

        foreach ($classes as $class) {
            $this->assertTrue(class_exists($class), "Missing facade: {$class}");
        }
    }

    public function testSafeZeroIdContracts(): void
    {
        $this->assertFalse(Access::isLoggedIn());
        $this->assertSame(Activation::PATH_LOGIN, Activation::redirectTarget(0));
        $this->assertFalse(CourseAccess::hasAccess(0, 0));
        $this->assertFalse(Enrollment::checkAccess(0));
        $this->assertSame([], PlanCourses::matrixRows(0));
        $this->assertNull(Plans::find(0));
        $this->assertNull(UserSubscriptions::current(0));
        $this->assertFalse(Mutations::create(0, 0));
        $this->assertFalse(Payment::processStatusUpdate(0, 'completed', 1)['success']);
        $this->assertSame('SAVE10', Promotion::normalizeCode(' save10 '));
        $this->assertStringContainsString('10.00', Currency::format(10, 'USD'));
        $this->assertIsBool(System::isEnabled());
        $this->assertIsBool(Maintenance::isEnabled());
        $this->assertTrue(Version::phpSatisfied());
        $this->assertSame('primary', Shell::normalizeTone('x'));
        $this->assertFalse(Schema::promotionTablesReady(null));
    }

    public function testDatabaseBackedFacadesDoNotFatal(): void
    {
        $pdo = Connection::pdo();
        if ($pdo === null) {
            $this->markTestSkipped('DB unavailable');
        }

        $this->assertIsArray(Catalog::plans());
        $this->assertIsArray(Catalog::statistics());
        $this->assertIsArray(Content::features());
        $this->assertIsArray(Content::faqs());
        $this->assertIsArray(Content::activeCourses());
        $this->assertIsArray(Plans::list(true, false));
        $this->assertIsArray(UserSubscriptions::emptyStats());

        $progress = Progress::make($pdo);
        $this->assertIsArray($progress->updateProgress(1, 1));
        $this->assertIsArray($progress->completionStats(1));
        $this->assertIsArray(Enrollment::enrollmentStats(1));
        $this->assertIsArray(Enrollment::enrolledCourses(1));
    }
}
