<?php

namespace App\Http\Controllers;

use App\Models\Recipient;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The list of all payments, and the receipt of one.
 */
class HistoryController extends Controller
{
    private const PER_PAGE = 15;

    public function index(Request $request): View
    {
        $search = $this->queryText($request, 'search');
        $direction = $this->queryText($request, 'direction');

        // The tabs count what the search found, so "In 0" explains an empty list.
        $found = Transaction::where('user_id', $request->user()->id)
            ->oncePerConversion()
            ->when($search !== '', fn ($query) => $query->whereAny(
                ['description', 'notes', 'type'], 'like', "%$search%"
            ));

        $transactions = (clone $found)
            ->withDetails()
            ->when($direction === 'in', fn ($query) => $query->moneyIn())
            ->when($direction === 'out', fn ($query) => $query->moneyOut())
            ->latest('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('pages.money.history', [
            'counts' => [
                '' => (clone $found)->count(),
                'in' => (clone $found)->moneyIn()->count(),
                'out' => (clone $found)->moneyOut()->count(),
            ],
            'transactions' => $transactions,
            'search' => $search,
            'direction' => $direction,
        ]);
    }

    public function show(Request $request, Transaction $transaction): View
    {
        // 404 and not 403, so nobody learns which ids exist.
        abort_unless($transaction->user_id === $request->user()->id, 404);

        if ($transaction->conversion) {
            return $this->conversionReceipt($transaction);
        }

        $other = $transaction->counterparty();

        return view('pages.money.receipt', [
            'tx' => $transaction,
            'other' => $other,
            'isSaved' => $other !== null && $this->hasSaved($request->user(), $other),
        ]);
    }

    /**
     * A conversion has two lines, and its receipt shows both.
     */
    private function conversionReceipt(Transaction $transaction): View
    {
        $lines = Transaction::where('conversion_id', $transaction->conversion_id);

        return view('pages.money.converted', [
            'conversion' => $transaction->conversion,
            'paid' => (clone $lines)->moneyOut()->sole(),
            'received' => (clone $lines)->moneyIn()->sole(),
        ]);
    }

    private function hasSaved(User $user, User $other): bool
    {
        return Recipient::where('user_id', $user->id)
            ->where('recipient_account_number', $other->account_number)
            ->exists();
    }
}
