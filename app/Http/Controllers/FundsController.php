<?php

namespace App\Http\Controllers;

use App\Services\PinService;
use App\Services\WalletService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Adding demo money and taking it out.
 */
class FundsController extends Controller
{
    public function __construct(private WalletService $wallet) {}

    public function add(Request $request): View
    {
        return view('pages.money.funds', ['type' => 'deposit', 'currency' => $this->queryPocket($request)]);
    }

    public function withdraw(Request $request): View
    {
        return view('pages.money.funds', ['type' => 'withdraw', 'currency' => $this->queryPocket($request)]);
    }

    public function store(Request $request, PinService $pin): RedirectResponse
    {
        $currency = $this->formPocket($request);
        $data = $request->validate([
            'type' => ['required', 'in:deposit,withdraw'],
            'amount' => $currency->amountRules(),
            'pin' => ['exclude_unless:type,withdraw', 'required', 'digits:6'],
            'idempotency_key' => ['required', 'uuid'],
        ]);

        if ($data['type'] === 'deposit') {
            $message = 'Money added.';
            $done = $this->wallet->deposit($request->user(), $currency, $data['amount'], $data['idempotency_key']);
        } else {
            $message = 'Money withdrawn.';
            $pin->confirm($request->user(), $data['pin']);
            $done = $this->wallet->withdraw($request->user(), $currency, $data['amount'], $data['idempotency_key']);
        }

        return redirect()->route('dashboard.overview', ['pocket' => $currency->value])
            ->with('success', $done->wasRecentlyCreated ? $message : self::REPEATED);
    }
}
