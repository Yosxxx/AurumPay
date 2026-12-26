<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class PinService
{
    private const MAX_ATTEMPTS = 5;

    private const LOCKED_SECONDS = 15 * 60;

    public function confirm(User $user, string $pin): void
    {
        $key = "pin:{$user->id}";

        // Counted before the check, so many guesses sent at once cannot slip past the limit.
        $attempt = RateLimiter::hit($key, self::LOCKED_SECONDS);
        $isRight = $attempt <= self::MAX_ATTEMPTS && Hash::check($pin, $user->pin);

        if ($isRight) {
            RateLimiter::clear($key);

            return;
        }

        if ($attempt >= self::MAX_ATTEMPTS) {
            $minutes = max(1, (int) ceil(RateLimiter::availableIn($key) / 60));

            throw ValidationException::withMessages([
                'pin_locked' => "PIN locked for $minutes ".($minutes === 1 ? 'minute' : 'minutes'),
            ]);
        }

        $left = self::MAX_ATTEMPTS - $attempt;

        throw ValidationException::withMessages([
            'pin' => "Wrong PIN. No money moved. $left ".($left === 1 ? 'try' : 'tries').' left.',
        ]);
    }
}
