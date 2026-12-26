<?php

namespace Database\Factories;

use App\Enums\Currency;
use App\Models\Pocket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    protected static ?string $pin;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'pin' => static::$pin ??= Hash::make('123456'),
            'remember_token' => Str::random(10),
        ];
    }

    public function withBalance(string $balance, Currency $currency = Currency::BASE): static
    {
        return $this->afterCreating(function (User $user) use ($balance, $currency) {
            Pocket::firstOrCreate(['user_id' => $user->id, 'currency' => $currency])
                ->forceFill(['balance' => $balance])
                ->save();
        });
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
