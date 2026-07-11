<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Auth\Access;
use EduBasic\Auth\Gates;
use EduBasic\Course\Progress;
use EduBasic\Database\Connection;
use EduBasic\Http\JsonResponse;
use PHPUnit\Framework\TestCase;

final class AuthGatesTest extends TestCase
{
    public function testAccessKnownRolesAndCanActAsWithoutSession(): void
    {
        $this->assertContains('student', Access::knownRoles());
        $this->assertFalse(Access::isLoggedIn());
        $this->assertSame(0, Access::userId());
        $this->assertFalse(Access::canActAs('admin'));
        $this->assertSame('', Access::role());
    }

    public function testGatesClassIsLoadable(): void
    {
        $this->assertTrue(class_exists(Gates::class));
        $this->assertTrue(method_exists(Gates::class, 'requireLogin'));
        $this->assertTrue(method_exists(Gates::class, 'requireFullActivation'));
    }

    public function testJsonResponseErrorPayloadShape(): void
    {
        ob_start();
        JsonResponse::send(['success' => false, 'message' => 'x'], 400, false);
        $out = ob_get_clean();
        $this->assertIsString($out);
        $decoded = json_decode($out, true, 512, JSON_THROW_ON_ERROR);
        $this->assertFalse($decoded['success']);
        $this->assertSame('x', $decoded['message']);
    }

    public function testProgressFacadeLoadsWithDatabaseWhenAvailable(): void
    {
        // Ensure bootstrap-less path can resolve Connection via config
        if (!function_exists('getDB')) {
            require_once dirname(__DIR__) . '/config/env.php';
            require_once dirname(__DIR__) . '/config/db.php';
        }

        $pdo = Connection::pdo();
        if ($pdo === null) {
            $this->markTestSkipped('Database unavailable');
        }

        $progress = Progress::make($pdo);
        $this->assertInstanceOf(Progress::class, $progress);
        $this->assertInstanceOf(ProgressService::class, $progress->legacy());
    }
}
