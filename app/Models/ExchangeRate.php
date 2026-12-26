<?php

namespace App\Models;

use App\Enums\Currency;
use Illuminate\Database\Eloquent\Model;

/**
 * How much of a currency one US dollar buys, as last published.
 */
class ExchangeRate extends Model
{
    public $timestamps = false;

    protected $fillable = ['currency', 'per_dollar', 'published_on', 'fetched_at'];

    protected function casts(): array
    {
        return [
            'currency' => Currency::class,
            'per_dollar' => 'decimal:10',
            'published_on' => 'date',
            'fetched_at' => 'datetime',
        ];
    }
}
