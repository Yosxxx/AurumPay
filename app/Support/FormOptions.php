<?php

namespace App\Support;

use App\Enums\Currency;
use App\Models\Pocket;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Js;

/**
 * What the scripts behind the money forms start with, as the value of an x-data attribute.
 */
class FormOptions
{
    /**
     * Two forms can share one page, so old input only goes back into the form it came from.
     */
    public static function funds(User $user, string $type, Currency $currency): string
    {
        $isOld = old('type') === $type;

        return 'fundsForm('.Js::from([
            'type' => $type,
            'pockets' => self::pockets($user),
            'currency' => $isOld ? self::oldPocket($user, 'currency', $currency) : $currency->value,
            'amount' => $isOld ? self::oldText('amount') : '',
        ]).')';
    }

    /**
     * Every open pocket: how to write its currency, and what is in it.
     *
     * @return Collection<string, array<string, mixed>>
     */
    public static function pockets(User $user): Collection
    {
        return $user->sortedPockets()->mapWithKeys(fn (Pocket $pocket) => [
            $pocket->currency->value => [
                ...$pocket->currency->forScript(),
                'balance' => $pocket->balance,
                'quick' => $pocket->currency->quickAmounts(),
            ],
        ]);
    }

    /**
     * The pocket that was chosen before an error, when it is a real one.
     */
    public static function oldPocket(User $user, string $field, Currency $default): string
    {
        $currency = Currency::tryFrom(self::oldText($field));

        return $currency && $user->pocket($currency) ? $currency->value : $default->value;
    }

    public static function oldText(string $field, string $default = ''): string
    {
        $value = old($field, $default);

        return is_string($value) ? $value : $default;
    }
}
