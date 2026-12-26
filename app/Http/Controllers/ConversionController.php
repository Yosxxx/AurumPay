<?php

namespace App\Http\Controllers;

use App\Enums\Currency;
use App\Models\User;
use App\Services\ExchangeRates;
use App\Services\PinService;
use App\Services\WalletService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ConversionController extends Controller
{
    public function create(Request $request, ExchangeRates $rates): View
    {
        $from = $this->queryPocket($request);

        return view('pages.money.convert', [
            'from' => $from,
            'to' => $this->likelyTarget($request->user(), $from),
            'rates' => $rates->available() ? $this->allRates($rates) : null,
            'publishedOn' => $rates->publishedOn(),
        ]);
    }

    public function store(
        Request $request,
        ExchangeRates $rates,
        PinService $pin,
        WalletService $wallet,
    ): RedirectResponse {
        $from = $this->formPocket($request, 'from');

        $data = $request->validate([
            'to' => ['required', 'string', 'different:from', Rule::enum(Currency::class)],
            'amount' => $from->amountRules(),
            'rate' => ['required', 'string', 'regex:/^\d{1,9}\.\d{14}$/'],
            'pin' => ['required', 'digits:6'],
            'idempotency_key' => ['required', 'uuid'],
        ]);

        $to = Currency::from($data['to']);
        $rate = $this->confirmRate($rates, $from, $to, $data['rate'], $data['amount']);
        $pin->confirm($request->user(), $data['pin']);

        $paid = $wallet->convert(
            user: $request->user(),
            from: $from,
            to: $to,
            amount: $data['amount'],
            rate: $rate,
            rateDate: $rates->publishedOn()->toDateString(),
            key: $data['idempotency_key'],
        );

        return redirect()
            ->route('activity.show', $paid)
            ->with('success', $paid->wasRecentlyCreated ? null : self::REPEATED);
    }

    /**
     * Another open pocket is the most likely choice, and any other currency when there is none.
     */
    private function likelyTarget(User $user, Currency $from): Currency
    {
        $others = collect(Currency::cases())->reject(fn (Currency $currency) => $currency === $from);
        $open = $others->first(fn (Currency $currency) => $user->pocket($currency) !== null);

        return $open ?? $others->first();
    }

    /**
     * The user agreed to the amount on the screen, so a rate that changed since then needs a new look.
     */
    private function confirmRate(
        ExchangeRates $rates,
        Currency $from,
        Currency $to,
        string $shownRate,
        string $amount,
    ): string {
        // The page explains by itself that there are no rates.
        if (! $rates->available()) {
            throw ValidationException::withMessages(['rate' => 'No exchange rate right now.']);
        }

        $rate = $rates->rate($from, $to);

        if ($rate !== $shownRate) {
            $now = $to->format(bcmul($amount, $rate, $to->decimals()));
            $before = $to->format(bcmul($amount, $shownRate, $to->decimals()));

            throw ValidationException::withMessages(['rate' => "You get $now now, not $before."]);
        }

        return $rate;
    }

    /**
     * Every pair the page can show, so the amounts change while you type.
     *
     * @return array<string, array<string, string>>
     */
    private function allRates(ExchangeRates $rates): array
    {
        $table = [];

        foreach (Currency::cases() as $from) {
            foreach (Currency::cases() as $to) {
                if ($from !== $to) {
                    $table[$from->value][$to->value] = $rates->rate($from, $to);
                }
            }
        }

        return $table;
    }
}
