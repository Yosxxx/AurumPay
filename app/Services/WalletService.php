<?php

namespace App\Services;

use App\Enums\Currency;
use App\Models\Conversion;
use App\Models\Pocket;
use App\Models\Transaction;
use App\Models\Transfer;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * The only place that changes a balance.
 *
 * Every change locks the users first and reads their pockets after that,
 * so two requests at the same time can never spend the same money.
 *
 * Each form sends its own key. The same key twice means the form was sent twice:
 * the second time nothing moves and the method returns the first transaction.
 * wasRecentlyCreated on the result tells the two apart.
 */
class WalletService
{
    public function deposit(User $user, Currency $currency, string $amount, string $key): Transaction
    {
        return $this->once($user, $key, function () use ($user, $currency, $amount, $key) {
            return $this->move($this->pocket($user, $currency), $amount, [
                'type' => 'deposit',
                'description' => 'Deposit',
                'idempotency_key' => $key,
            ]);
        });
    }

    public function withdraw(User $user, Currency $currency, string $amount, string $key): Transaction
    {
        return $this->once($user, $key, function () use ($user, $currency, $amount, $key) {
            return $this->move($this->pocket($user, $currency), "-$amount", [
                'type' => 'withdraw',
                'description' => 'Withdraw',
                'idempotency_key' => $key,
            ]);
        });
    }

    /**
     * The money stays in its own currency. The other person gets a pocket for it when they have none.
     */
    public function transfer(
        User $sender,
        User $recipient,
        Currency $currency,
        string $amount,
        string $key,
        ?string $notes = null,
    ): Transaction {
        return $this->once($sender, $key, function () use ($sender, $recipient, $currency, $amount, $key, $notes) {
            $from = $this->pocket($sender, $currency);
            $to = $this->pocket($recipient, $currency);
            $this->requireFunds($from, $amount);

            $transfer = Transfer::create([
                'sender_id' => $sender->id,
                'recipient_id' => $recipient->id,
                'currency' => $currency,
                'amount' => $amount,
                'notes' => $notes,
            ]);
            $shared = ['transfer_id' => $transfer->id, 'type' => 'transfer', 'notes' => $notes];

            $sent = $this->move($from, "-$amount", [
                ...$shared,
                'description' => "Transfer to {$recipient->name}",
                'idempotency_key' => $key,
            ]);
            $this->move($to, $amount, [...$shared, 'description' => "Transfer from {$sender->name}"]);

            return $sent;
        }, $recipient);
    }

    public function convert(
        User $user,
        Currency $from,
        Currency $to,
        string $amount,
        string $rate,
        string $rateDate,
        string $key,
    ): Transaction {
        return $this->once($user, $key, function () use ($user, $from, $to, $amount, $rate, $rateDate, $key) {
            $source = $this->pocket($user, $from);
            $target = $this->pocket($user, $to);
            $this->requireFunds($source, $amount);

            // bcmul cuts off what is left after the last cent, so a conversion never creates money.
            $converted = bcmul($amount, $rate, $to->decimals());

            if (bccomp($converted, '0', 2) <= 0) {
                throw ValidationException::withMessages([
                    'amount' => "That is too little to convert into {$to->plural()}.",
                ]);
            }

            $conversion = Conversion::create([
                'user_id' => $user->id,
                'from_currency' => $from,
                'to_currency' => $to,
                'from_amount' => $amount,
                'to_amount' => $converted,
                'rate' => $rate,
                'rate_date' => $rateDate,
            ]);
            $shared = [
                'conversion_id' => $conversion->id,
                'type' => 'conversion',
                'description' => "{$from->value} → {$to->value}",
            ];

            $paid = $this->move($source, "-$amount", [...$shared, 'idempotency_key' => $key]);
            $this->move($target, $converted, $shared);

            return $paid;
        });
    }

    /**
     * Locks everyone involved, then runs $change unless this form was already sent.
     * Always locks in the same order, so two opposite transfers cannot wait for each other forever.
     */
    private function once(User $user, string $key, callable $change, ?User $other = null): Transaction
    {
        return DB::transaction(function () use ($user, $key, $change, $other) {
            $involved = array_filter([$user->id, $other?->id]);
            $locked = User::whereKey($involved)->orderBy('id')->lockForUpdate()->get();

            // Someone deleted their account a moment ago.
            if ($locked->count() < count($involved)) {
                throw ValidationException::withMessages(['account_number' => 'This account no longer exists.']);
            }

            return Transaction::where('user_id', $user->id)->where('idempotency_key', $key)->first() ?? $change();
        });
    }

    private function pocket(User $user, Currency $currency): Pocket
    {
        return Pocket::firstOrCreate(['user_id' => $user->id, 'currency' => $currency]);
    }

    private function requireFunds(Pocket $pocket, string $amount): void
    {
        if (bccomp($pocket->balance, $amount, 2) < 0) {
            $missing = $pocket->currency->format(bcsub($amount, $pocket->balance, 2));

            throw ValidationException::withMessages(['amount' => "Not enough money. You need $missing more."]);
        }
    }

    /**
     * Changes a balance and writes the line that explains it.
     *
     * @param  array<string, mixed>  $details
     */
    private function move(Pocket $pocket, string $amount, array $details): Transaction
    {
        if (str_starts_with($amount, '-')) {
            $this->requireFunds($pocket, substr($amount, 1));
        }

        $pocket->forceFill(['balance' => bcadd($pocket->balance, $amount, 2)])->save();

        return Transaction::create([
            ...$details,
            'user_id' => $pocket->user_id,
            'currency' => $pocket->currency,
            'amount' => $amount,
            'balance_after' => $pocket->balance,
        ]);
    }
}
