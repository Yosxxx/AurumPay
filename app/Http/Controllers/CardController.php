<?php

namespace App\Http\Controllers;

use App\Enums\CardStyle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CardController extends Controller
{
    /**
     * Shown once, right after signing up.
     */
    public function ready(Request $request): View|RedirectResponse
    {
        return $request->session()->has('new_card')
            ? view('pages.card.ready')
            : redirect()->route('dashboard.overview');
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate(['card_style' => ['required', 'string', Rule::enum(CardStyle::class)]]);

        $request->user()->forceFill($data)->save();

        if ($request->session()->pull('new_card')) {
            return redirect()->route('dashboard.overview');
        }

        return redirect()->route('dashboard.card')->with('success', 'Card style changed.');
    }
}
