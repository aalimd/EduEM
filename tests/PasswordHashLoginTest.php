<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/includes/security.php';

/**
 * Regression: password reset used hashPassword() (Argon2id) but login only
 * accepted bcrypt \$2[ayb]\$ prefixes, so reset passwords could never log in.
 */
final class PasswordHashLoginTest extends TestCase
{
    public function testArgon2idHashIsRecognizedAndVerifies(): void
    {
        if (!defined('PASSWORD_ARGON2ID')) {
            $this->markTestSkipped('Argon2id not available');
        }

        $plain = 'ResetPassw0rd!';
        $hash = hashPassword($plain);
        $this->assertIsString($hash);
        $this->assertNotFalse($hash);
        $this->assertStringStartsWith('$argon2', (string) $hash);

        $this->assertTrue(isRecognizedPasswordHash((string) $hash));
        $this->assertTrue(verifyPassword($plain, (string) $hash));
        $this->assertFalse(verifyPassword('wrong-password', (string) $hash));
    }

    public function testBcryptHashStillWorks(): void
    {
        $plain = 'BcryptPassw0rd!';
        $hash = password_hash($plain, PASSWORD_BCRYPT, ['cost' => 10]);
        $this->assertTrue(isRecognizedPasswordHash($hash));
        $this->assertTrue(verifyPassword($plain, $hash));
    }

    public function testLegacyLoginBugWouldHaveRejectedArgon2(): void
    {
        if (!defined('PASSWORD_ARGON2ID')) {
            $this->markTestSkipped('Argon2id not available');
        }
        $hash = (string) hashPassword('SomethingSecure1!');
        // Old buggy check from login.php
        $oldWouldAccept = (bool) preg_match('/^\$2[ayb]\$/', $hash);
        $this->assertFalse($oldWouldAccept, 'Argon2id must not match old bcrypt-only regex');
        $this->assertTrue(isRecognizedPasswordHash($hash));
    }

    public function testLoginPhpNoLongerUsesBcryptOnlyRegex(): void
    {
        $src = (string) file_get_contents(dirname(__DIR__) . '/auth/login.php');
        $this->assertStringNotContainsString("preg_match('/^\\$2[ayb]\\$/'", $src);
        $this->assertStringContainsString('verifyPassword', $src);
        $this->assertStringContainsString('upgradePasswordHashIfNeeded', $src);
        $this->assertStringContainsString('LOWER(email)', $src);
    }

    public function testResetFormPreservesTokenOnPost(): void
    {
        $src = (string) file_get_contents(dirname(__DIR__) . '/auth/reset_password.php');
        $this->assertStringContainsString("\$_POST['token']", $src);
        $this->assertStringContainsString('name="token"', $src);
        $this->assertStringContainsString('hashPassword', $src);
    }

    public function testUserPasswordMutationsPreferHashPasswordHelper(): void
    {
        $files = [
            'student/profile.php',
            'admin/profile.php',
            'admin/users.php',
            'admin/edit_user.php',
            'instructor/profile.php',
            'mentor/profile.php',
            'supervisor/profile.php',
            'api/profile.php',
            'auth/reset_password.php',
            'includes/controllers/register_controller.php',
        ];
        foreach ($files as $rel) {
            $path = dirname(__DIR__) . '/' . $rel;
            $this->assertFileExists($path, $rel);
            $src = (string) file_get_contents($path);
            $this->assertStringContainsString(
                'hashPassword',
                $src,
                "{$rel} should use hashPassword() for user passwords"
            );
        }
    }
}
