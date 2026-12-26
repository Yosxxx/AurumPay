<?php

namespace App\Enums;

/**
 * Every currency a pocket can hold, in the order the app shows them.
 * The European Central Bank publishes a rate for each of them.
 */
enum Currency: string
{
    case IDR = 'IDR';
    case USD = 'USD';
    case EUR = 'EUR';
    case JPY = 'JPY';
    case GBP = 'GBP';
    case SGD = 'SGD';

    /** Everyone starts with this pocket, and totals are counted in it. */
    public const BASE = self::IDR;

    public function label(): string
    {
        return match ($this) {
            self::IDR => 'Indonesian rupiah',
            self::USD => 'US dollar',
            self::EUR => 'Euro',
            self::JPY => 'Japanese yen',
            self::GBP => 'British pound',
            self::SGD => 'Singapore dollar',
        };
    }

    /**
     * For inside a sentence: "added to your dollar pocket".
     */
    public function word(): string
    {
        return match ($this) {
            self::IDR => 'rupiah',
            self::USD => 'dollar',
            self::EUR => 'euro',
            self::JPY => 'yen',
            self::GBP => 'pound',
            self::SGD => 'Singapore dollar',
        };
    }

    /**
     * For an amount: "Amount in dollars".
     */
    public function plural(): string
    {
        return $this->word().($this === self::IDR || $this === self::JPY ? '' : 's');
    }

    public function symbol(): string
    {
        return match ($this) {
            self::IDR => 'Rp',
            self::USD => '$',
            self::EUR => '€',
            self::JPY => '¥',
            self::GBP => '£',
            self::SGD => 'S$',
        };
    }

    /**
     * Yen have no cents, and nobody pays with rupiah cents any more.
     */
    public function decimals(): int
    {
        return match ($this) {
            self::JPY, self::IDR => 0,
            default => 2,
        };
    }

    /**
     * The most for one payment, roughly a million dollars.
     */
    public function limit(): int
    {
        return match ($this) {
            self::JPY => 100_000_000,
            self::IDR => 10_000_000_000,
            default => 1_000_000,
        };
    }

    /**
     * The amounts to pick from when adding demo money.
     *
     * @return list<int>
     */
    public function quickAmounts(): array
    {
        return match ($this) {
            self::IDR => [100_000, 500_000, 1_000_000],
            self::JPY => [1_000, 5_000, 10_000],
            default => [10, 50, 100],
        };
    }

    /**
     * @return list<string>
     */
    public function amountRules(): array
    {
        $pattern = $this->decimals() === 0 ? '/^\d+$/' : '/^\d+(\.\d{1,2})?$/';

        return ['required', 'numeric', "regex:$pattern", 'min:1', 'max:'.$this->limit()];
    }

    /**
     * Without a sign: €1,234.50
     */
    public function format(string|float $amount): string
    {
        return $this->symbol().$this->number($amount);
    }

    /**
     * With a real minus sign, or a plus: −€12.50
     */
    public function signed(string|float $amount): string
    {
        return ($amount < 0 ? '−' : '+').$this->format($amount);
    }

    public function number(string|float $amount): string
    {
        return number_format(abs((float) $amount), $this->decimals());
    }

    /**
     * What the scripts on the page need to write amounts in this currency.
     *
     * @return array<string, mixed>
     */
    public function forScript(): array
    {
        return [
            'code' => $this->value,
            'label' => $this->label(),
            'plural' => $this->plural(),
            'symbol' => $this->symbol(),
            'decimals' => $this->decimals(),
        ];
    }
}
