<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Auth\Activation;
use EduBasic\Auth\BetaAck;
use PHPUnit\Framework\TestCase;

final class AuthBetaAckTest extends TestCase
{
    public function testBetaAckConfigDefaults(): void
    {
        $this->assertSame('beta_notice', BetaAck::key());
        $this->assertNotSame('', BetaAck::version());
        $this->assertSame('auth/beta_acknowledgement.php', BetaAck::relativePath());
        $this->assertTrue(BetaAck::isBypassPath('/var/www/auth/beta_acknowledgement.php'));
        $this->assertFalse(BetaAck::isBypassPath('/var/www/student/dashboard.php'));
        $this->assertIsBool(BetaAck::isRequired());
    }

    public function testActivationInvalidUserRedirectsToLogin(): void
    {
        // Loads auth.php via Activation facade
        $target = Activation::redirectTarget(0, false);
        $this->assertIsString($target);
        $this->assertStringContainsString('login', $target);
        $this->assertFalse(Activation::isFullyActivated(0, false));
    }

    public function testBetaAckInvalidUserNotAcknowledged(): void
    {
        $this->assertFalse(BetaAck::hasAcknowledged(0));
        $this->assertFalse(BetaAck::record(0));
    }
}
