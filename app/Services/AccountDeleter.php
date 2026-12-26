<?php

namespace App\Services;

use App\Models\Conversion;
use App\Models\Pocket;
use App\Models\Recipient;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Deletes an account and everything that is only about its owner.
 *
 * A payment also belongs to the other person, so their side of it stays. That needs a row to point at,
 * so the user row stays too, but without a name, an email or a way to log in.
 */
class AccountDeleter
{
    private const NAME = 'Deleted account';

    public function delete(User $user): void
    {
        DB::transaction(function () use ($user) {
            // WalletService locks the same row, so no payment can arrive halfway through.
            $user = User::whereKey($user->id)->lockForUpdate()->firstOrFail();

            $this->removeNameFromOtherHistories($user);
            $this->deleteOwnData($user);
            $this->makeAnonymous($user);

            $user->delete();
        });
    }

    private function deleteOwnData(User $user): void
    {
        Transaction::where('user_id', $user->id)->delete();
        Conversion::where('user_id', $user->id)->delete();
        Pocket::where('user_id', $user->id)->delete();
        Recipient::where('user_id', $user->id)->delete();

        // Nobody can pay them any more, so they also leave the lists of others.
        Recipient::where('recipient_account_number', $user->account_number)->delete();

        DB::table('password_reset_tokens')->where('email', $user->email)->delete();
        DB::table('sessions')->where('user_id', $user->id)->delete();
    }

    private function makeAnonymous(User $user): void
    {
        $user->forceFill([
            'name' => self::NAME,
            // Frees the real address, so it can be used for a new account.
            'email' => "deleted-{$user->id}@aurumpay.invalid",
            'password' => Str::random(40),
            'pin' => Str::random(40),
            'remember_token' => null,
            'email_verified_at' => null,
        ])->save();
    }

    /**
     * The history of the other person repeats the name in the text of each line.
     */
    private function removeNameFromOtherHistories(User $user): void
    {
        $this->renameOtherSide($user, 'sender_id', 'Transfer from '.self::NAME);
        $this->renameOtherSide($user, 'recipient_id', 'Transfer to '.self::NAME);
    }

    private function renameOtherSide(User $user, string $role, string $description): void
    {
        Transaction::where('user_id', '!=', $user->id)
            ->whereHas('transfer', fn ($transfer) => $transfer->where($role, $user->id))
            ->update(['description' => $description]);
    }
}
