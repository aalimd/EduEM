<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

namespace EduBasic\Foundation;

/**
 * Runtime version metadata for the EM Edu Platform.
 */
final class Version
{
    public const APP_NAME = 'EM Edu Platform';

    public const APP_CODE = 'EduBasic';

    /** Semantic app release label (platform, not course content). */
    public const APP_VERSION = '2.0.0-php84';

    /** Minimum supported PHP version. */
    public const MIN_PHP = '8.4.0';

    /** Recommended PHP series. */
    public const RECOMMENDED_PHP = '8.4';

    public static function phpSatisfied(?string $version = null): bool
    {
        return version_compare($version ?? PHP_VERSION, self::MIN_PHP, '>=');
    }

    /**
     * @return array{app: string, code: string, version: string, php: string, php_ok: bool, min_php: string}
     */
    public static function summary(): array
    {
        return [
            'app' => self::APP_NAME,
            'code' => self::APP_CODE,
            'version' => self::APP_VERSION,
            'php' => PHP_VERSION,
            'php_ok' => self::phpSatisfied(),
            'min_php' => self::MIN_PHP,
        ];
    }
}
