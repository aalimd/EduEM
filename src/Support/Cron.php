<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Support;

/**
 * Minimal standard 5-field cron expression parser.
 * Supports: *, stepped star, ranges, stepped ranges, comma lists,
 * and common @aliases (@hourly, @daily, @midnight, @weekly,
 * @monthly, @yearly, @annually). @reboot is intentionally unresolvable.
 */
final class Cron
{
    /** @var array<string, string> */
    private const ALIASES = [
        '@hourly' => '0 * * * *',
        '@daily' => '0 0 * * *',
        '@midnight' => '0 0 * * *',
        '@weekly' => '0 0 * * 0',
        '@monthly' => '0 0 1 * *',
        '@yearly' => '0 0 1 1 *',
        '@annually' => '0 0 1 1 *',
    ];

    /**
     * Next run timestamp at or after $from (defaults to now), or null when
     * the schedule is invalid/unresolvable. Scans forward at most one year.
     */
    public static function nextRunTimestamp(string $schedule, ?int $from = null): ?int
    {
        $schedule = strtolower(trim($schedule));

        if (isset(self::ALIASES[$schedule])) {
            $schedule = self::ALIASES[$schedule];
        }
        if ($schedule === '' || str_starts_with($schedule, '@')) {
            return null;
        }

        $fields = preg_split('/\s+/', $schedule);
        if ($fields === false || count($fields) !== 5) {
            return null;
        }

        $minutes = self::parseField($fields[0], 0, 59);
        $hours = self::parseField($fields[1], 0, 23);
        $daysOfMonth = self::parseField($fields[2], 1, 31);
        $months = self::parseField($fields[3], 1, 12);
        $daysOfWeek = self::parseField($fields[4], 0, 7);

        if ($minutes === null || $hours === null || $daysOfMonth === null || $months === null || $daysOfWeek === null) {
            return null;
        }

        // Normalize 7 to 0 (both mean Sunday)
        if (in_array(7, $daysOfWeek, true)) {
            $daysOfWeek[] = 0;
            $daysOfWeek = array_values(array_unique($daysOfWeek));
            sort($daysOfWeek);
        }

        // Cron semantics: if both DOM and DOW are restricted, match either.
        $domRestricted = $fields[2] !== '*';
        $dowRestricted = $fields[4] !== '*';

        $base = $from ?? time();
        $ts = ($base + 60) - (($base + 60) % 60);
        $limit = strtotime('+1 year', $base);

        while ($ts <= $limit) {
            $info = getdate($ts);

            if (!in_array((int) $info['mon'], $months, true)) {
                $firstOfNextMonth = mktime(0, 0, 0, (int) $info['mon'] + 1, 1, (int) $info['year']);
                if ($firstOfNextMonth === false || $firstOfNextMonth <= $ts) {
                    return null; // clock skew / overflow guard
                }
                $ts = $firstOfNextMonth;
                continue;
            }

            $domMatch = in_array((int) $info['mday'], $daysOfMonth, true);
            $dowMatch = in_array((int) $info['wday'], $daysOfWeek, true);
            if ($domRestricted && $dowRestricted) {
                $dayMatches = $domMatch || $dowMatch;
            } else {
                $dayMatches = $domMatch && $dowMatch;
            }

            if (!$dayMatches) {
                $nextDay = mktime(0, 0, 0, (int) $info['mon'], (int) $info['mday'] + 1, (int) $info['year']);
                if ($nextDay === false || $nextDay <= $ts) {
                    return null;
                }
                $ts = $nextDay;
                continue;
            }

            if (!in_array((int) $info['hours'], $hours, true)) {
                $topOfNextHour = $ts - ((int) $info['minutes'] * 60) + 3600;
                if ($topOfNextHour <= $ts) {
                    return null;
                }
                $ts = $topOfNextHour;
                continue;
            }

            if (in_array((int) $info['minutes'], $minutes, true)) {
                return $ts;
            }

            $ts += 60;
        }

        return null;
    }

    /**
     * Human-readable next run (server timezone), or null when unusable.
     */
    public static function nextRunString(string $schedule, ?int $from = null): ?string
    {
        $next = self::nextRunTimestamp($schedule, $from);
        return $next === null ? null : date('Y-m-d H:i:s', $next);
    }

    /**
     * Parse one cron field into the sorted list of matching integers.
     *
     * @return list<int>|null null on invalid expression
     */
    public static function parseField(string $field, int $min, int $max): ?array
    {
        $values = [];
        foreach (explode(',', trim($field)) as $part) {
            $part = trim($part);
            if ($part === '') {
                return null;
            }

            $step = 1;
            if (str_contains($part, '/')) {
                [$range, $stepRaw] = explode('/', $part, 2);
                if (!preg_match('/^\d+$/', $stepRaw) || (int) $stepRaw < 1) {
                    return null;
                }
                $step = (int) $stepRaw;
            } else {
                $range = $part;
            }

            if ($range === '*' || $range === '') {
                $start = $min;
                $end = $max;
            } elseif (str_contains($range, '-')) {
                [$startRaw, $endRaw] = explode('-', $range, 2);
                if (!preg_match('/^\d+$/', $startRaw) || !preg_match('/^\d+$/', $endRaw)) {
                    return null;
                }
                $start = (int) $startRaw;
                $end = (int) $endRaw;
            } else {
                if (!preg_match('/^\d+$/', $range)) {
                    return null;
                }
                // Single value; a step with a single value steps upward like cron.
                $start = (int) $range;
                $end = $step > 1 ? $max : $start;
            }

            if ($start < $min || $end > $max || $start > $end) {
                return null;
            }

            for ($v = $start; $v <= $end; $v += $step) {
                $values[$v] = true;
            }
        }

        if ($values === []) {
            return null;
        }

        ksort($values);
        return array_keys($values);
    }
}
