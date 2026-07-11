<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Auth\Activation;
use PHPUnit\Framework\TestCase;

final class AuthActivationTest extends TestCase
{
    /** @return array<string, mixed> */
    private function baseUser(array $overrides = []): array
    {
        return array_merge([
            'email_verified' => 1,
            'admin_approved' => 1,
            'is_active' => 1,
            'role' => 'student',
        ], $overrides);
    }

    public function testInvalidUserIdRedirectsToLogin(): void
    {
        $this->assertSame(Activation::PATH_LOGIN, Activation::redirectTarget(0, false));
        $this->assertSame(Activation::PATH_LOGIN, Activation::redirectTarget(-1, true));
        $this->assertFalse(Activation::isFullyActivated(0, false));
    }

    public function testDecideUnverifiedEmail(): void
    {
        $path = Activation::decideFromUserRow(
            $this->baseUser(['email_verified' => 0]),
            true,
            false,
            false
        );
        $this->assertSame(Activation::PATH_VERIFY_EMAIL, $path);
    }

    public function testDecidePendingApproval(): void
    {
        $path = Activation::decideFromUserRow(
            $this->baseUser(['admin_approved' => 0]),
            true,
            false,
            false
        );
        $this->assertSame(Activation::PATH_PENDING_APPROVAL, $path);
    }

    public function testDecideDeactivated(): void
    {
        $path = Activation::decideFromUserRow(
            $this->baseUser(['is_active' => 0]),
            true,
            false,
            false
        );
        $this->assertSame(Activation::PATH_DEACTIVATED, $path);
    }

    public function testDecideSkipsSubscriptionWhenNotRequired(): void
    {
        $path = Activation::decideFromUserRow(
            $this->baseUser(),
            false,
            true,
            false
        );
        $this->assertNull($path);
    }

    public function testDecideNonStudentSkipsSubscription(): void
    {
        $path = Activation::decideFromUserRow(
            $this->baseUser(['role' => 'instructor']),
            true,
            true,
            false
        );
        $this->assertNull($path);
    }

    public function testDecideStudentNeedsSubscriptionWhenGateOn(): void
    {
        $path = Activation::decideFromUserRow(
            $this->baseUser(),
            true,
            true,
            false
        );
        $this->assertSame(Activation::PATH_SUBSCRIPTION_REQUIRED, $path);
    }

    public function testDecideStudentOkWithActiveSubscription(): void
    {
        $path = Activation::decideFromUserRow(
            $this->baseUser(),
            true,
            true,
            true
        );
        $this->assertNull($path);
    }

    public function testDecideStudentOkWhenGateOff(): void
    {
        $path = Activation::decideFromUserRow(
            $this->baseUser(),
            true,
            false,
            false
        );
        $this->assertNull($path);
    }

    public function testSyncSessionFromUserSetsFlags(): void
    {
        $_SESSION = [];
        Activation::syncSessionFromUser($this->baseUser([
            'email_verified' => 1,
            'admin_approved' => 0,
            'is_active' => 1,
            'role' => 'student',
        ]), 42);
        $this->assertSame(1, $_SESSION['email_verified']);
        $this->assertSame(0, $_SESSION['admin_approved']);
        $this->assertTrue($_SESSION['pending_admin_approval'] ?? false);
        $this->assertSame('student', $_SESSION['role']);
        $this->assertArrayNotHasKey('verification_user_id', $_SESSION);
    }

    public function testSyncUnverifiedSetsVerificationUserId(): void
    {
        $_SESSION = [];
        Activation::syncSessionFromUser($this->baseUser(['email_verified' => 0]), 99);
        $this->assertSame(99, $_SESSION['verification_user_id']);
        $this->assertArrayNotHasKey('pending_admin_approval', $_SESSION);
    }

    public function testBcWrapperMatchesFacade(): void
    {
        if (!function_exists('resolveActivationRedirectTarget')) {
            require_once dirname(__DIR__) . '/includes/auth.php';
        }
        $this->assertSame(
            Activation::redirectTarget(0, false),
            resolveActivationRedirectTarget(0, false)
        );
    }
}
