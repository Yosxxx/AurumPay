<?php

namespace App\Http\Controllers;

use App\Enums\Currency;
use App\Models\Pocket;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

abstract class Controller
{
    protected const REPEATED = 'This form was already sent once, so no money moved a second time.';

    /**
     * Text from the page address. Anyone can edit an address, so a list such as ?search[]=x counts as empty.
     */
    protected function queryText(Request $request, string $name): string
    {
        $value = $request->query($name);

        return is_string($value) ? trim($value) : '';
    }

    /**
     * The pocket named in the address, or the main one when the user has no such pocket.
     */
    protected function queryPocket(Request $request, string $name = 'pocket'): Currency
    {
        $currency = Currency::tryFrom($this->queryText($request, $name));

        return $currency && $request->user()->pocket($currency) ? $currency : Currency::BASE;
    }

    /**
     * Reads the currency of a form first, because it decides which amounts are allowed.
     */
    protected function formPocket(Request $request, string $name = 'currency'): Currency
    {
        $data = $request->validate([
            $name => ['required', 'string', Rule::in($request->user()->pockets->map(fn (Pocket $pocket) => $pocket->currency->value))],
        ]);

        return Currency::from($data[$name]);
    }
}
