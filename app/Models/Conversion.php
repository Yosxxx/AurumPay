<?php

namespace App\Models;

use App\Enums\Currency;
use App\Support\Money;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Conversion extends Model
{
    protected $fillable = [
        'user_id',
        'from_currency',
        'to_currency',
        'from_amount',
        'to_amount',
        'rate',
        'rate_date',
    ];

    protected function casts(): array
    {
        return [
            'from_currency' => Currency::class,
            'to_currency' => Currency::class,
            'from_amount' => 'decimal:2',
            'to_amount' => 'decimal:2',
            'rate' => 'decimal:14',
            'rate_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Conversion $conversion) {
            $conversion->reference ??= 'CNV-'.Str::upper(Str::random(10));
        });
    }

    public function rateText(): string
    {
        return Money::rate($this->rate, $this->from_currency, $this->to_currency);
    }
}
