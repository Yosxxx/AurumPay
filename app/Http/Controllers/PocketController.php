<?php

namespace App\Http\Controllers;

use App\Enums\Currency;
use App\Models\Pocket;
use App\Models\User;
use App\Services\ExchangeRates;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PocketController extends Controller
{
    public function index(Request $request, ExchangeRates $rates): View
    {
        $pockets = $request->user()->sortedPockets();

        return view('pages.pockets.index', [
            'pockets' => $pockets,
            'closed' => $this->closed($request->user()),
            'total' => $rates->available() ? $this->total($pockets, $rates) : null,
        ]);
    }

    public function create(Request $request): View
    {
        return view('pages.pockets.open', ['closed' => $this->closed($request->user())]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['currency' => ['required', 'string', Rule::enum(Currency::class)]]);
        $currency = Currency::from($data['currency']);

        Pocket::firstOrCreate(['user_id' => $request->user()->id, 'currency' => $currency]);

        return redirect()->route('dashboard.overview', ['pocket' => $currency->value])
            ->with('success', "{$currency->label()} pocket opened.");
    }

    /**
     * The currencies without a pocket.
     *
     * @return Collection<int, Currency>
     */
    private function closed(User $user): Collection
    {
        return collect(Currency::cases())->reject(fn (Currency $currency) => $user->pocket($currency));
    }

    /**
     * Everything together in the main currency, at today's rates.
     *
     * @param  Collection<int, Pocket>  $pockets
     */
    private function total(Collection $pockets, ExchangeRates $rates): string
    {
        return $pockets->reduce(
            fn (string $sum, Pocket $pocket) => bcadd(
                $sum,
                bcmul($pocket->balance, $rates->rate($pocket->currency, Currency::BASE), 6),
                6,
            ),
            '0',
        );
    }
}
