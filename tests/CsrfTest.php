<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

use EduBasic\Security\Csrf;
use PHPUnit\Framework\TestCase;

final class CsrfTest extends TestCase
{
    protected function setUp(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $_SESSION = [];
    }

    public function testGenerateAndValidate(): void
    {
        $token = Csrf::generate();
        $this->assertNotSame('', $token);
        $this->assertTrue(Csrf::validate($token));
        $this->assertFalse(Csrf::validate('invalid-token'));
    }

    public function testSecureTokenRoundTrip(): void
    {
        $token = Csrf::generateSecure();
        $this->assertTrue(Csrf::validateSecure($token));
    }
}
