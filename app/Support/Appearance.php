<?php

namespace App\Support;

/**
 * How this device shows the app. Reads the cookies that AppearanceController writes.
 */
class Appearance
{
    public const THEMES = ['auto', 'dark', 'light'];

    public const MENUS = ['floating', 'docked'];

    public static function theme(): string
    {
        return self::choice('theme', self::THEMES);
    }

    public static function menu(): string
    {
        return self::choice('menu', self::MENUS);
    }

    public static function hidesMenu(): bool
    {
        return request()->cookie('hide_menu') === '1';
    }

    /**
     * @param  list<string>  $allowed  The first one is the default.
     */
    private static function choice(string $cookie, array $allowed): string
    {
        $value = request()->cookie($cookie);

        return in_array($value, $allowed, true) ? $value : $allowed[0];
    }
}
