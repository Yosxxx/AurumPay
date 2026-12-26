<?php

namespace App\Support;

use Carbon\CarbonInterface;

/**
 * Times are saved in UTC and shown in the time zone of the app.
 */
class LocalTime
{
    public static function format(CarbonInterface $time, string $format): string
    {
        return self::convert($time)->format($format);
    }

    /**
     * Today, Yesterday, 3 May, or 3 May 2025.
     */
    public static function day(CarbonInterface $time): string
    {
        $day = self::convert($time);

        return match (true) {
            $day->isToday() => 'Today',
            $day->isYesterday() => 'Yesterday',
            $day->isCurrentYear() => $day->format('j F'),
            default => $day->format('j F Y'),
        };
    }

    private static function convert(CarbonInterface $time): CarbonInterface
    {
        return $time->copy()->timezone(config('app.display_timezone'));
    }
}
