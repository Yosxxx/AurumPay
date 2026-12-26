<?php

namespace App\Http\Controllers;

use App\Services\AccountDeleter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeleteAccountController extends Controller
{
    public function __invoke(Request $request, AccountDeleter $deleter): RedirectResponse
    {
        // An own list of errors, because "Your account" has a password field too.
        $request->validateWithBag('deletion', [
            'password' => ['required', 'string', 'current_password'],
        ], ['password.current_password' => 'That password isn’t right. Nothing was deleted.']);

        $user = $request->user();

        Auth::guard('web')->logout();
        $deleter->delete($user);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Your account is deleted.');
    }
}
