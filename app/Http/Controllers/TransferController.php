<?php

namespace App\Http\Controllers;

use App\Models\Recipient;
use App\Services\AccountFinder;
use App\Services\PinService;
use App\Services\WalletService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Sending money to someone else.
 */
class TransferController extends Controller
{
    public function create(Request $request): View
    {
        $people = Recipient::where('user_id', $request->user()->id)
            ->orderBy('recipient_name')
            ->get();

        return view('pages.money.send', [
            'people' => $people,
            'account' => $this->queryText($request, 'account_number'),
            'currency' => $this->queryPocket($request),
        ]);
    }

    public function store(
        Request $request,
        PinService $pin,
        AccountFinder $accounts,
        WalletService $wallet,
    ): RedirectResponse {
        $sender = $request->user();
        $currency = $this->formPocket($request);

        $data = $request->validate([
            'account_number' => ['required', 'digits:10'],
            'amount' => $currency->amountRules(),
            'notes' => ['nullable', 'string', 'max:255'],
            'pin' => ['required', 'digits:6'],
            'idempotency_key' => ['required', 'uuid'],
        ]);

        // Before the account lookup, so account numbers cannot be tested without the PIN.
        $pin->confirm($sender, $data['pin']);
        $recipient = $accounts->findOther($sender, $data['account_number']);

        $sent = $wallet->transfer(
            sender: $sender,
            recipient: $recipient,
            currency: $currency,
            amount: $data['amount'],
            key: $data['idempotency_key'],
            notes: $data['notes'] ?? null,
        );

        return redirect()
            ->route('activity.show', $sent)
            ->with('success', $sent->wasRecentlyCreated ? null : self::REPEATED);
    }
}
