<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

namespace EduBasic\Support;

/**
 * Time helpers using modern PHP APIs (prefer DateTimeImmutable).
 */
final class Clock
{
    public static function now(): \DateTimeImmutable
    {
        return new \DateTimeImmutable('now');
    }

    public static function utcNow(): \DateTimeImmutable
    {
        return new \DateTimeImmutable('now', new \DateTimeZone('UTC'));
    }

    public static function formatSql(?\DateTimeInterface $dt = null): string
    {
        $dt ??= self::now();
        return $dt->format('Y-m-d H:i:s');
    }

    public static function formatIso(?\DateTimeInterface $dt = null): string
    {
        $dt ??= self::utcNow();
        return $dt->format(\DateTimeInterface::ATOM);
    }
}
