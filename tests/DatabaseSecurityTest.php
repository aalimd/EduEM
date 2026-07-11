<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Security\Secrets;
use PHPUnit\Framework\TestCase;

/**
 * Ensures DB credentials and query paths stay secure (no hardcoded secrets, safe PDO).
 */
final class DatabaseSecurityTest extends TestCase
{
    public function testDbConfigLoadsCredentialsOnlyFromEnv(): void
    {
        $path = dirname(__DIR__) . '/config/db.php';
        $this->assertFileExists($path);
        $src = (string) file_get_contents($path);

        $this->assertStringContainsString('EnvLoader::get', $src);
        $this->assertStringContainsString("EnvLoader::get('DB_PASS'", $src);
        $this->assertStringContainsString("EnvLoader::get('HOSTINGER_DB_PASS'", $src);
        $this->assertStringContainsString('PDO::ATTR_EMULATE_PREPARES => false', $src);
        $this->assertStringContainsString('MYSQL_ATTR_MULTI_STATEMENTS', $src);
        $this->assertStringContainsString('Secrets::redact', $src);
        $this->assertStringContainsString('403 Forbidden', $src);

        // No hardcoded Hostinger account or password literals
        $this->assertStringNotContainsString('u331306605', $src);
        $this->assertStringNotContainsString('u857148016', $src);
        $this->assertDoesNotMatchRegularExpression(
            "/define\s*\(\s*['\"]DB_PASS['\"]\s*,\s*['\"][^'\"]+['\"]\s*\)/",
            $src
        );
        // Password never appears in DSN string construction
        $this->assertDoesNotMatchRegularExpression(
            '/mysql:.*DB_PASS|DB_PASS.*mysql:/',
            $src
        );
    }

    public function testConnectionFacadeUsesGetDb(): void
    {
        $path = dirname(__DIR__) . '/src/Database/Connection.php';
        $this->assertFileExists($path);
        $src = (string) file_get_contents($path);
        $this->assertStringContainsString('getDB()', $src);
        $this->assertStringNotContainsString('new PDO', $src);
    }

    public function testSecretsRedactAccessDeniedUser(): void
    {
        $raw = "SQLSTATE[HY000] [1045] Access denied for user 'u857148016_edugi'@'localhost' (using password: YES)";
        $safe = Secrets::redact($raw);
        $this->assertStringNotContainsString('u857148016_edugi', $safe);
        $this->assertStringContainsString('[REDACTED]', $safe);
    }

    public function testLoginUsesPreparedStatements(): void
    {
        $path = dirname(__DIR__) . '/auth/login.php';
        $src = (string) file_get_contents($path);
        $this->assertStringContainsString('->prepare(', $src);
        $this->assertStringContainsString('username = ? OR email = ?', $src);
        $this->assertStringNotContainsString('WHERE username = \'$', $src);
        $this->assertStringNotContainsString('WHERE username = "' . '$', $src);
    }

    public function testEnvExamplesHaveEmptyOrPlaceholderDbPass(): void
    {
        foreach (['.env.example', 'config/env.example'] as $rel) {
            $path = dirname(__DIR__) . '/' . $rel;
            if (!is_file($path)) {
                continue;
            }
            $src = (string) file_get_contents($path);
            foreach (preg_split('/\R/', $src) as $line) {
                if (!preg_match('/^\s*(?:#\s*)?(?:LOCAL_|HOSTINGER_)?DB_PASS\s*=\s*(.*)$/', $line, $m)) {
                    continue;
                }
                if (str_starts_with(ltrim($line), '#')) {
                    // commented example line — must still be placeholder-ish
                    $val = trim($m[1], " \t\"'");
                    if ($val === '') {
                        continue;
                    }
                    $this->assertMatchesRegularExpression(
                        '/your_|password|change|secure|here/i',
                        $val,
                        "Commented DB_PASS in {$rel} should be a placeholder"
                    );
                    continue;
                }
                $val = trim($m[1], " \t\"'");
                if (str_contains($val, '#')) {
                    $val = trim(explode('#', $val, 2)[0], " \t\"'");
                }
                $ok = $val === ''
                    || (bool) preg_match('/your_|password|change|secure|here|placeholder/i', $val);
                $this->assertTrue($ok, "DB_PASS in {$rel} must be empty or placeholder, got: {$val}");
            }
        }
    }
}
