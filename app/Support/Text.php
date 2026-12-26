<?php

namespace App\Support;

use Illuminate\Support\Str;

class Text
{
    /**
     * Budi Santoso becomes BS.
     */
    public static function initials(string $name): string
    {
        return Str::of($name)
            ->squish()
            ->explode(' ')
            ->take(2)
            ->map(fn (string $word) => Str::upper(Str::substr($word, 0, 1)))
            ->join('');
    }
}
