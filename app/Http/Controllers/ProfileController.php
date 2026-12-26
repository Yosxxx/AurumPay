<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        // The email and the password open the account, so changing either needs the current password.
        $changesLogin = $request->filled('password') || $request->input('email') !== $user->email;

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'password' => ['nullable', 'string', 'confirmed', 'min:8'],
            'current_password' => $changesLogin ? ['required', 'current_password'] : ['nullable'],
        ]);

        $user->name = $data['first_name'].' '.$data['last_name'];
        $user->email = $data['email'];

        if ($request->filled('password')) {
            $user->password = $data['password'];
        }

        $user->save();

        return back()->with('success', 'Changes saved.');
    }
}
