<?php

namespace App\Support;

use App\Enums\Currency;

class Money
{
    /**
     * Groups an account number so people can read it aloud: 8825 887 483.
     */
    public static function account(string $number): string
    {
        return trim(substr($number, 0, 4).' '.substr($number, 4, 3).' '.substr($number, 7));
    }

    /**
     * 1 USD = Rp18,429. Always from the stronger currency, because 1 IDR = $0.0001 says nothing.
     */
    public static function rate(string $rate, Currency $from, Currency $to): string
    {
        if ((float) $rate < 1) {
            return self::rate(bcdiv('1', $rate, 14), $to, $from);
        }

        $number = number_format((float) $rate, (float) $rate >= 100 ? 2 : 4);

        return "1 {$from->value} = {$to->symbol()}".preg_replace('/\.00$/', '', $number);
    }
}
