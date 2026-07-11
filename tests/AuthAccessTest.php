<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

use EduBasic\Auth\Access;
use EduBasic\Database\Connection;
use EduBasic\Foundation\Version;
use PHPUnit\Framework\TestCase;

final class AuthAccessTest extends TestCase
{
    public function testAccessDefaultsWithoutSessionUser(): void
    {
        $this->assertFalse(Access::isLoggedIn() && Access::userId() < 0);
        $this->assertIsString(Access::role());
        $this->assertSame(Version::MIN_PHP, '8.4.0');
        $this->assertContains('admin', Access::knownRoles());
        $this->assertIsBool(Access::isAdmin());
        $this->assertTrue(method_exists(Access::class, 'logout'));
        $this->assertTrue(method_exists(Access::class, 'currentUser'));
    }

    public function testBcAccessWrappers(): void
    {
        if (!function_exists('getCurrentUser')) {
            require_once dirname(__DIR__) . '/includes/auth.php';
        }
        $this->assertTrue(function_exists('getCurrentUser'));
        $this->assertTrue(function_exists('isLoggedIn'));
        $this->assertTrue(function_exists('isUserAdmin'));
        $this->assertTrue(function_exists('logout'));
        $this->assertSame(Access::isLoggedIn(), isLoggedIn());
        $this->assertSame(Access::isAdmin(), isUserAdmin());
    }

    public function testConnectionHelperLoads(): void
    {
        // May be null if DB down; must not throw
        $pdo = Connection::pdo();
        $this->assertTrue($pdo === null || $pdo instanceof PDO);
    }
}
