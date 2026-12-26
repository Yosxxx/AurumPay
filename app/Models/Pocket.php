<?php

namespace App\Models;

use App\Enums\Currency;
use Illuminate\Database\Eloquent\Model;

/**
 * The money a user has in one currency. Only WalletService changes a balance.
 */
class Pocket extends Model
{
    protected $fillable = ['user_id', 'currency'];

    protected $attributes = ['balance' => '0.00'];

    protected function casts(): array
    {
        return [
            'currency' => Currency::class,
            'balance' => 'decimal:2',
        ];
    }

    public function formatted(): string
    {
        return $this->currency->format($this->balance);
    }
}
