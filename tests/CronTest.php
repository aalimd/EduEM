<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

use EduBasic\Support\Cron;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class CronTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        date_default_timezone_set('UTC');
    }

    public function testEveryFifteenMinutesFromKnownTime(): void
    {
        // Wed 2026-08-26 06:37:29 UTC
        $from = gmmktime(6, 37, 29, 8, 26, 2026);
        $this->assertSame(
            gmmktime(6, 45, 0, 8, 26, 2026),
            Cron::nextRunTimestamp('*/15 * * * *', $from)
        );
    }

    public function testDailyThreeAmRollsToTomorrow(): void
    {
        $from = gmmktime(3, 0, 30, 8, 26, 2026); // just past 03:00
        $this->assertSame(
            gmmktime(3, 0, 0, 8, 27, 2026),
            Cron::nextRunTimestamp('0 3 * * *', $from)
        );
    }

    public function testWeekdayWindowSkipsWeekend(): void
    {
        // Fri 2026-08-28 17:05 -> next match is Mon 2026-08-31 09:00
        $from = gmmktime(17, 5, 0, 8, 28, 2026);
        $this->assertSame(
            gmmktime(9, 0, 0, 8, 31, 2026),
            Cron::nextRunTimestamp('0 9-17 * * 1-5', $from)
        );
    }

    public function testMonthlyAlias(): void
    {
        $from = gmmktime(12, 0, 0, 8, 26, 2026);
        $this->assertSame(
            gmmktime(0, 0, 0, 9, 1, 2026),
            Cron::nextRunTimestamp('@monthly', $from)
        );
    }

    public function testDomAndDowRestrictedMatchEither(): void
    {
        // Noon on 1st of month OR Sundays. Sun 2026-08-30 matches via DOW.
        $from = gmmktime(13, 0, 0, 8, 27, 2026); // Thu
        $this->assertSame(
            gmmktime(12, 0, 0, 8, 30, 2026),
            Cron::nextRunTimestamp('0 12 1 * 0', $from)
        );
    }

    public function testDowSevenNormalizesToSunday(): void
    {
        $from = gmmktime(13, 0, 0, 8, 26, 2026); // Wed
        $this->assertSame(
            gmmktime(5, 5, 0, 8, 30, 2026),
            Cron::nextRunTimestamp('5 5 * * 7', $from)
        );
    }

    public static function invalidScheduleProvider(): array
    {
        return [
            [''],
            ['not a schedule'],
            ['* * * *'],          // too few fields
            ['61 * * * *'],       // minute out of range
            ['* 24 * * *'],       // hour out of range
            ['*/0 * * * *'],      // zero step
            ['* * 1-40 * *'],     // day-of-month out of range
            ['@reboot'],          // unresolvable alias
            ['a-b * * * *'],      // non-numeric range
        ];
    }

    #[DataProvider('invalidScheduleProvider')]
    public function testInvalidSchedulesReturnNull(string $schedule): void
    {
        $this->assertNull(Cron::nextRunTimestamp($schedule));
    }

    public function testParseFieldListsAndSteps(): void
    {
        $this->assertSame([0, 15, 30, 45], Cron::parseField('*/15', 0, 59));
        $this->assertSame([1, 2, 3], Cron::parseField('1,2,3', 0, 59));
        $this->assertSame([10, 20, 30, 40, 50], Cron::parseField('10-50/10', 0, 59));
        $this->assertSame([5, 25, 45], Cron::parseField('5/20', 0, 59));
        $this->assertSame([7], Cron::parseField('7', 1, 31));
    }

    public function testParseFieldRejectsInvalid(): void
    {
        $this->assertNull(Cron::parseField('', 0, 59));
        $this->assertNull(Cron::parseField('60', 0, 59));
        $this->assertNull(Cron::parseField('5-1', 0, 59));
        $this->assertNull(Cron::parseField('x', 0, 59));
    }

    public function testNextRunStringFormat(): void
    {
        $from = gmmktime(6, 37, 0, 8, 26, 2026);
        $this->assertSame('2026-08-26 07:00:00', Cron::nextRunString('@hourly', $from));
    }
}
