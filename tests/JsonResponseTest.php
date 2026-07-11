<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

use EduBasic\Http\JsonResponse;
use PHPUnit\Framework\TestCase;

final class JsonResponseTest extends TestCase
{
    public function testSendEncodesPayloadWithoutExit(): void
    {
        ob_start();
        JsonResponse::send(['ok' => true, 'n' => 1], 200, false);
        $out = ob_get_clean();

        $this->assertNotFalse($out);
        $decoded = json_decode($out, true, 512, JSON_THROW_ON_ERROR);
        $this->assertTrue($decoded['ok']);
        $this->assertSame(1, $decoded['n']);
    }
}
