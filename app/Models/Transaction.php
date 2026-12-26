<?php

namespace App\Models;

use App\Enums\Currency;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One line in one user's history. A transfer has two: one for the sender and one for the recipient.
 * A conversion also has two: one in each pocket.
 */
class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'transfer_id',
        'conversion_id',
        'type',
        'currency',
        'amount',
        'balance_after',
        'description',
        'notes',
        'idempotency_key',
    ];

    protected function casts(): array
    {
        return [
            'currency' => Currency::class,
            'amount' => 'decimal:2',
            'balance_after' => 'decimal:2',
        ];
    }

    public function transfer(): BelongsTo
    {
        return $this->belongsTo(Transfer::class);
    }

    public function conversion(): BelongsTo
    {
        return $this->belongsTo(Conversion::class);
    }

    /**
     * Everything a list needs to show a line, loaded at once.
     */
    public function scopeWithDetails(Builder $query): void
    {
        $query->with(['transfer.sender', 'transfer.recipient', 'conversion']);
    }

    public function scopeMoneyIn(Builder $query): void
    {
        $query->where('amount', '>', 0);
    }

    public function scopeMoneyOut(Builder $query): void
    {
        $query->where('amount', '<', 0);
    }

    /**
     * For a list of all pockets: a conversion shows once, on the line of the money that left.
     */
    public function scopeOncePerConversion(Builder $query): void
    {
        $query->whereNot(fn (Builder $line) => $line->where('type', 'conversion')->moneyIn());
    }

    public function isOut(): bool
    {
        return $this->amount < 0;
    }

    /**
     * The name on a line: the other person, or what happened.
     */
    public function title(): string
    {
        return match ($this->type) {
            'deposit' => 'Money added',
            'withdraw' => 'Withdrawal',
            'conversion' => $this->description,
            default => $this->counterparty()->name ?? $this->description,
        };
    }

    public function detail(): string
    {
        return match ($this->type) {
            'transfer' => $this->notes ?: ($this->isOut() ? 'Sent' : 'Received'),
            'conversion' => 'Currency conversion',
            default => 'Demo money',
        };
    }

    /**
     * The person on the other side of a transfer.
     */
    public function counterparty(): ?User
    {
        return $this->isOut() ? $this->transfer?->recipient : $this->transfer?->sender;
    }
}
