<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Security\Secrets;
use PHPUnit\Framework\TestCase;

final class SecretsSecurityTest extends TestCase
{
    public function testRedactPasswordsAndAuth(): void
    {
        $this->assertStringContainsString(
            '[REDACTED]',
            Secrets::redact('password=supersecret123')
        );
        $this->assertStringNotContainsString(
            'supersecret123',
            Secrets::redact('password=supersecret123')
        );
        $this->assertStringContainsString(
            '[REDACTED]',
            Secrets::redact('AUTH PLAIN AGFiYwBkZWY=')
        );
        $this->assertStringContainsString(
            '[REDACTED]',
            Secrets::redact('Authorization: Zoho-enczapikey abc.def.ghi')
        );
        $this->assertStringContainsString(
            '[REDACTED]',
            Secrets::redact('Bearer eyJhbGciOiJIUzI1NiJ9.payload')
        );
    }

    public function testRedactDsnAndMaskEmail(): void
    {
        $dsn = 'mysql:unix_socket=/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock;dbname=edu';
        $safe = Secrets::redactDsn($dsn);
        $this->assertStringContainsString('[SOCKET]', $safe);
        $this->assertStringNotContainsString('/Applications/', $safe);

        $this->assertSame('a***@example.com', Secrets::maskEmail('admin@example.com'));
        $this->assertTrue(Secrets::isUnsetSecret(''));
        $this->assertTrue(Secrets::isUnsetSecret('change_me'));
        $this->assertFalse(Secrets::isUnsetSecret('real-long-secret-value'));
    }

    public function testNoHardcodedHostingerDbAccountInInstallHelper(): void
    {
        $path = dirname(__DIR__) . '/install/install_helper.php';
        $this->assertFileExists($path);
        $src = (string) file_get_contents($path);
        $this->assertStringNotContainsString('u331306605', $src);
        $this->assertStringContainsString('your_hostinger_db_user', $src);
    }

    public function testEnvExamplesHaveNoRealPasswords(): void
    {
        foreach (['.env.example', 'config/env.example'] as $rel) {
            $path = dirname(__DIR__) . '/' . $rel;
            if (!is_file($path)) {
                continue;
            }
            $src = (string) file_get_contents($path);
            $this->assertStringNotContainsString('u331306605', $src);
            // Must not embed non-placeholder password values on MAIL_PASSWORD lines
            foreach (preg_split('/\R/', $src) as $line) {
                if (!preg_match('/^\s*MAIL_PASSWORD\s*=\s*(.*)$/', $line, $m)) {
                    continue;
                }
                $val = trim($m[1], " \t\"'");
                // Ignore comments after value
                if (str_contains($val, '#')) {
                    $val = trim(explode('#', $val, 2)[0], " \t\"'");
                }
                $ok = $val === ''
                    || str_contains(strtolower($val), 'your_')
                    || str_contains(strtolower($val), 'here')
                    || str_contains(strtolower($val), 'change')
                    || str_contains(strtolower($val), 'placeholder');
                $this->assertTrue($ok, "MAIL_PASSWORD in {$rel} must be empty or a placeholder, got: {$val}");
            }
        }
    }

    public function testMailAndDbDefaultsAreEnvOnly(): void
    {
        $emailPath = dirname(__DIR__) . '/includes/email_functions.php';
        $this->assertFileExists($emailPath);
        $emailSrc = (string) file_get_contents($emailPath);
        // Empty-string defaults — never hardcode a provider host or mailbox.
        $this->assertMatchesRegularExpression(
            "/EnvLoader::get\\(\\s*'MAIL_HOST'\\s*,\\s*''\\s*\\)/",
            $emailSrc
        );
        $this->assertMatchesRegularExpression(
            "/EnvLoader::get\\(\\s*'MAIL_PASSWORD'\\s*,\\s*''\\s*\\)/",
            $emailSrc
        );
        $this->assertMatchesRegularExpression(
            "/EnvLoader::get\\(\\s*'MAIL_FROM_ADDRESS'\\s*,\\s*''\\s*\\)/",
            $emailSrc
        );
        $this->assertStringContainsString('sendEmailViaSndr', $emailSrc);
        $this->assertStringContainsString('sendEmailViaZeptoMail', $emailSrc);
        $this->assertStringContainsString('api.sndr.sh', $emailSrc);
        $this->assertStringNotContainsString('noreply@aamd.sa', $emailSrc);
        $this->assertStringNotContainsString('u331306605', $emailSrc);
        $this->assertStringNotContainsString('sndr_live_', $emailSrc);

        $dbPath = dirname(__DIR__) . '/config/db.php';
        $dbSrc = (string) file_get_contents($dbPath);
        $this->assertStringNotContainsString('u331306605', $dbSrc);
        $this->assertStringContainsString('Secrets::redact', $dbSrc);
        $this->assertStringContainsString('Secrets::redactDsn', $dbSrc);
    }

    public function testHealthCheckDoesNotExposeDbHost(): void
    {
        $path = dirname(__DIR__) . '/health_check.php';
        $this->assertFileExists($path);
        $src = (string) file_get_contents($path);
        $this->assertStringNotContainsString("'host' => defined('DB_HOST')", $src);
        $this->assertStringContainsString("credentials_source' => '.env'", $src);
        $this->assertStringContainsString('sndr_key_set', $src);
        $this->assertStringContainsString('zeptomail_key_set', $src);
    }

    public function testHtaccessDeniesEnvFiles(): void
    {
        $path = dirname(__DIR__) . '/.htaccess';
        $this->assertFileExists($path);
        $src = (string) file_get_contents($path);
        $this->assertStringContainsString('^\.env', $src);
        $this->assertStringContainsString('Require all denied', $src);
    }

    public function testBackupScriptsDoNotPassPasswordOnCli(): void
    {
        foreach (['scripts/backup_db.php', 'scripts/automated_backup.php'] as $rel) {
            $path = dirname(__DIR__) . '/' . $rel;
            if (!is_file($path)) {
                continue;
            }
            $src = (string) file_get_contents($path);
            $this->assertStringContainsString('defaults-extra-file', $src, "{$rel} should use defaults-extra-file");
            // Flag literal --password= on the exec command path (not comments).
            $this->assertDoesNotMatchRegularExpression(
                '/--password=\s*[\'"]?\s*\.\s*escapeshellarg\s*\(\s*DB_PASS/',
                $src,
                "{$rel} must not put DB_PASS on the process argv"
            );
        }
    }

    public function testInstallFormHasNoHardcodedMailSecrets(): void
    {
        $path = dirname(__DIR__) . '/install/index.php';
        $this->assertFileExists($path);
        $src = (string) file_get_contents($path);
        $this->assertStringNotContainsString('wSsVR', $src);
        // password fields must not ship pre-filled long secrets
        $this->assertDoesNotMatchRegularExpression(
            '/name=["\']mail_password["\'][^>]*value=["\'][^"\']{12,}["\']/',
            $src
        );
        $this->assertDoesNotMatchRegularExpression(
            '/value=["\'][A-Za-z0-9+\/]{40,}={0,2}["\']/',
            $src
        );
    }

    public function testProductionEnvTemplateHasNoRealSecrets(): void
    {
        $path = dirname(__DIR__) . '/config/production_env_template.txt';
        if (!is_file($path)) {
            $this->markTestSkipped('template missing');
        }
        $src = (string) file_get_contents($path);
        $this->assertStringNotContainsString('wSsVR', $src);
        $this->assertStringNotContainsString('sndr_live_', $src);
        // No non-placeholder secret values on credential lines
        foreach (preg_split('/\R/', $src) as $line) {
            if (!preg_match('/^\s*(MAIL_PASSWORD|SNDR_API_KEY|ZEPTOMAIL_API_KEY|DB_PASS|HOSTINGER_DB_PASS)\s*=\s*(.*)$/', $line, $m)) {
                continue;
            }
            $val = trim($m[2], " \t\"'");
            if ($val === '') {
                continue;
            }
            $ok = (bool) preg_match('/your_|YOUR_|change|replace|here|placeholder|generate/i', $val);
            $this->assertTrue($ok, "Template credential {$m[1]} must be empty or placeholder, got: {$val}");
        }
    }
}
