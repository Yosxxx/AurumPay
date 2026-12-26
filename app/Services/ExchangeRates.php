<?php

namespace App\Services;

use App\Enums\Currency;
use App\Models\ExchangeRate;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

/**
 * Real rates of the European Central Bank, through frankfurter.dev (free, no key).
 *
 * The bank publishes once per working day. The app keeps the last rates in its own database,
 * so converting still works when the service is down.
 */
class ExchangeRates
{
    private const FRESH_MINUTES = 60;

    private const RETRY_MINUTES = 5;

    private const TIMEOUT_SECONDS = 4;

    // Long enough for a weekend with holidays around it.
    private const USABLE_DAYS = 7;

    /** @var array<string, string>|null */
    private ?array $perDollar = null;

    private ?Carbon $publishedOn = null;

    public function available(): bool
    {
        $this->load();

        return $this->perDollar !== [];
    }

    /**
     * How much of $to one unit of $from buys.
     */
    public function rate(Currency $from, Currency $to): string
    {
        $this->load();

        if ($this->perDollar === []) {
            throw new RuntimeException('There are no recent exchange rates.');
        }

        return bcdiv($this->perDollar[$to->value], $this->perDollar[$from->value], 14);
    }

    public function publishedOn(): ?Carbon
    {
        $this->load();

        return $this->publishedOn;
    }

    private function load(): void
    {
        if ($this->perDollar !== null) {
            return;
        }

        if ($this->isStale()) {
            $this->fetch();
        }

        $rates = ExchangeRate::where('published_on', '>=', today()->subDays(self::USABLE_DAYS))->get();
        $isComplete = $rates->count() === count(Currency::cases());

        $this->perDollar = $isComplete
            ? $rates->mapWithKeys(fn (ExchangeRate $rate) => [$rate->currency->value => $rate->per_dollar])->all()
            : [];
        $this->publishedOn = $isComplete ? $rates->min('published_on') : null;
    }

    private function isStale(): bool
    {
        if (Cache::has('exchange-rates:failed')) {
            return false;
        }

        $isRecent = ExchangeRate::where('fetched_at', '>', now()->subMinutes(self::FRESH_MINUTES))->count();

        return $isRecent < count(Currency::cases());
    }

    private function fetch(): void
    {
        try {
            $rows = $this->toRows($this->askService());
            ExchangeRate::upsert($rows, ['currency'], ['per_dollar', 'published_on', 'fetched_at']);
        } catch (Throwable $error) {
            // The saved rates are used instead. Waiting a little keeps every page from asking again.
            Log::warning('Could not get exchange rates.', ['error' => $error->getMessage()]);
            Cache::put('exchange-rates:failed', true, now()->addMinutes(self::RETRY_MINUTES));
        }
    }

    /**
     * @return array{date: string, rates: array<string, float>}
     */
    private function askService(): array
    {
        $symbols = array_map(fn (Currency $currency) => $currency->value, $this->allButDollar());

        return Http::withOptions($this->certificateOptions())
            ->timeout(self::TIMEOUT_SECONDS)
            ->acceptJson()
            ->get(config('services.exchange_rates.url'), [
                'base' => Currency::USD->value,
                'symbols' => implode(',', $symbols),
            ])
            ->throw()
            ->json();
    }

    /**
     * PHP on Windows comes without a list of trusted certificates, so there it uses the one of Windows.
     *
     * @return array<string, mixed>
     */
    private function certificateOptions(): array
    {
        return PHP_OS_FAMILY === 'Windows'
            ? ['curl' => [CURLOPT_SSL_OPTIONS => CURLSSLOPT_NATIVE_CA]]
            : [];
    }

    /**
     * @return list<Currency>
     */
    private function allButDollar(): array
    {
        return array_values(array_filter(
            Currency::cases(),
            fn (Currency $currency) => $currency !== Currency::USD,
        ));
    }

    /**
     * @param  array{date: string, rates: array<string, float>}  $answer
     * @return list<array<string, mixed>>
     */
    private function toRows(array $answer): array
    {
        // One dollar is one dollar, so the service leaves it out.
        $rows = [$this->row(Currency::USD, 1, $answer['date'])];

        foreach ($this->allButDollar() as $currency) {
            $rows[] = $this->row($currency, $answer['rates'][$currency->value], $answer['date']);
        }

        return $rows;
    }

    /**
     * @return array<string, mixed>
     */
    private function row(Currency $currency, mixed $perDollar, string $date): array
    {
        if (! is_numeric($perDollar) || $perDollar <= 0) {
            throw new RuntimeException("The rate for {$currency->value} is not a number above zero.");
        }

        return [
            'currency' => $currency->value,
            'per_dollar' => number_format((float) $perDollar, 10, '.', ''),
            'published_on' => Carbon::createFromFormat('Y-m-d', $date)->startOfDay(),
            'fetched_at' => now(),
        ];
    }
}
