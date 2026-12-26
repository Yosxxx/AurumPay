<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Validation\ValidationException;

/**
 * Finds the person behind an account number, with an error the user can read when that fails.
 */
class AccountFinder
{
    public function findOther(User $user, string $accountNumber): User
    {
        $account = User::where('account_number', $accountNumber)->first();

        if ($account === null) {
            throw ValidationException::withMessages([
                'account_number' => 'No account has this number. Check the digits.',
            ]);
        }

        if ($account->is($user)) {
            throw ValidationException::withMessages([
                'account_number' => 'This is your own account.',
            ]);
        }

        return $account;
    }
}
