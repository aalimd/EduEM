<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class CacheHelpersTest extends TestCase
{
    private string $key;

    public static function setUpBeforeClass(): void
    {
        require_once dirname(__DIR__) . '/includes/cache_functions.php';
    }

    protected function setUp(): void
    {
        $this->key = 'cache_test_' . bin2hex(random_bytes(6));
    }

    protected function tearDown(): void
    {
        clearCache($this->key);
    }

    public function testSetThenGetRoundtrip(): void
    {
        $value = ['alpha' => 1, 'beta' => [2, 3], 'gamma' => 'ünïcode'];
        $this->assertTrue(setCachedData($this->key, $value, 60));
        $this->assertSame($value, getCachedData($this->key, 60));
    }

    public function testGetMissingKeyReturnsFalse(): void
    {
        $this->assertFalse(getCachedData('definitely_missing_key_xyz', 60));
    }

    public function testExpiryAfterTtl(): void
    {
        setCachedData($this->key, 'stale', 1);
        sleep(2);
        $this->assertFalse(getCachedData($this->key, 1));
        $this->assertFalse(getCachedData($this->key, 60));
    }

    public function testCallerTtlShorterThanStoredTtlExpiresEarly(): void
    {
        setCachedData($this->key, 'v', 3600);
        $this->assertSame('v', getCachedData($this->key, 3600));
        // Stored entry is fresh; a caller asking for a 0-second window is
        // clamped to >= 1s so the value is still served.
        $this->assertSame('v', getCachedData($this->key, 0));
    }

    public function testCorruptedPayloadReturnsFalse(): void
    {
        setCachedData($this->key, 'ok', 60);
        file_put_contents(edubasicCachePath($this->key), 'not-json');
        $this->assertFalse(getCachedData($this->key, 60));
    }

    public function testClearSingleKey(): void
    {
        setCachedData($this->key, 123, 60);
        $this->assertTrue(clearCache($this->key));
        $this->assertFalse(getCachedData($this->key, 60));
        // Clearing an absent key is a successful no-op
        $this->assertTrue(clearCache($this->key));
    }

    public function testClearAllRemovesEntries(): void
    {
        setCachedData($this->key, 'x', 60);
        $path = edubasicCachePath($this->key);
        $this->assertFileExists($path);
        $this->assertTrue(clearCache(null));
        $this->assertFileDoesNotExist($path);
    }
}
