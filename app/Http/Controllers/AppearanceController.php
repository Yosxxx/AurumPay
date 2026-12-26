<?php

namespace App\Http\Controllers;

use App\Support\Appearance;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Validation\Rule;

/**
 * Colours and menu belong to a device, not to a person, so they live in cookies.
 * The server reads them, so a page never flashes in the wrong colours first.
 */
class AppearanceController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'theme' => ['required', Rule::in(Appearance::THEMES)],
            'menu' => ['required', Rule::in(Appearance::MENUS)],
            'hide_menu' => ['boolean'],
        ]);

        Cookie::queue(Cookie::forever('theme', $data['theme']));
        Cookie::queue(Cookie::forever('menu', $data['menu']));
        Cookie::queue(Cookie::forever('hide_menu', $request->boolean('hide_menu') ? '1' : '0'));

        return redirect()->route('appearance.view');
    }
}
