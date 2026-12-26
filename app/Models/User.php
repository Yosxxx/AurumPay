<?php

namespace App\Models;

use App\Enums\CardStyle;
use App\Enums\Currency;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    // account_number is left out on purpose: no request may set it.
    protected $fillable = [
        'name',
        'email',
        'password',
        'pin',
    ];

    protected $hidden = [
        'password',
        'pin',
        'remember_token',
    ];

    protected $attributes = ['card_style' => 'black'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'pin' => 'hashed',
            'card_style' => CardStyle::class,
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            $user->account_number ??= self::newAccountNumber();
        });

        static::created(function (User $user) {
            $user->pockets()->create(['currency' => Currency::BASE]);
        });
    }

    /**
     * In the order the app shows currencies, so rupiah always comes first.
     *
     * @return Collection<int, Pocket>
     */
    public function sortedPockets(): Collection
    {
        $order = Currency::cases();

        return $this->pockets
            ->sortBy(fn (Pocket $pocket) => array_search($pocket->currency, $order, true))
            ->values();
    }

    public function pockets(): HasMany
    {
        return $this->hasMany(Pocket::class);
    }

    public function pocket(Currency $currency): ?Pocket
    {
        return $this->pockets->firstWhere('currency', $currency);
    }

    public static function newAccountNumber(): string
    {
        do {
            $number = (string) random_int(1000000000, 9999999999);
        } while (self::withTrashed()->where('account_number', $number)->exists());

        return $number;
    }
}
