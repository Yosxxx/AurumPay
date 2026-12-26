<?php

namespace Tests\Feature;

use App\Enums\Currency;
use App\Models\Conversion;
use App\Models\ExchangeRate;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class ConversionTest extends TestCase
{
    use RefreshDatabase;

    // 0.935 euro for a dollar
    private const DOLLAR_TO_EURO = '0.93500000000000';

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->user = User::factory()->withBalance('100.00', Currency::USD)->create();
        $this->actingAs($this->user);
    }

    private function fakeRates(float $euro = 0.935): void
    {
        Http::fake(['api.frankfurter.dev/*' => Http::response([
            'base' => 'USD',
            'date' => today()->toDateString(),
            'rates' => ['EUR' => $euro, 'GBP' => 0.79, 'JPY' => 161.95, 'SGD' => 1.31, 'IDR' => 18429],
        ])]);
    }

    private function convert(array $changes = []): TestResponse
    {
        // Each request in real life starts with an empty service.
        $this->app->forgetScopedInstances();

        return $this->post(route('convert.post'), [
            'from' => 'USD',
            'to' => 'EUR',
            'amount' => '10.01',
            'rate' => self::DOLLAR_TO_EURO,
            'pin' => '123456',
            'idempotency_key' => (string) Str::uuid(),
            ...$changes,
        ]);
    }

    private function balance(Currency $currency): ?string
    {
        return $this->user->fresh()->pocket($currency)?->balance;
    }

    public function test_a_conversion_uses_the_real_rate_and_rounds_down(): void
    {
        $this->fakeRates();
        $this->convert()->assertSessionHasNoErrors();

        // 10.01 x 0.935 = 9.35935
        $this->assertSame('89.99', $this->balance(Currency::USD));
        $this->assertSame('9.35', $this->balance(Currency::EUR));

        $lines = Transaction::where('conversion_id', Conversion::sole()->id)->orderBy('id')->get();
        $this->assertSame(['-10.01', '9.35'], $lines->pluck('amount')->all());
        $this->assertSame(['89.99', '9.35'], $lines->pluck('balance_after')->all());

        Http::assertSent(fn (Request $request) => $request['base'] === 'USD');
        $this->get(route('activity.show', $lines[0]))->assertOk()->assertSee('1 EUR = $1.0695')->assertSee('added to your euro pocket');
    }

    public function test_rupiah_have_no_cents(): void
    {
        $this->fakeRates();
        $this->convert(['to' => 'IDR', 'amount' => '1.99', 'rate' => '18429.00000000000000'])->assertSessionHasNoErrors();
        $this->assertSame('36673.00', $this->balance(Currency::IDR));

        $rate = bcdiv('1', '18429', 14);
        $this->convert(['from' => 'IDR', 'to' => 'USD', 'amount' => '10.5', 'rate' => $rate])->assertSessionHasErrors('amount');
        $this->convert(['from' => 'IDR', 'to' => 'USD', 'amount' => '1', 'rate' => $rate])->assertSessionHasErrors('amount');
        $this->assertSame('36673.00', $this->balance(Currency::IDR));
    }

    public function test_a_conversion_needs_funds_a_pin_and_two_currencies(): void
    {
        $this->fakeRates();

        $this->convert(['amount' => '100.01'])->assertSessionHasErrors('amount');
        $this->convert(['pin' => '000000'])->assertSessionHasErrors('pin');
        $this->convert(['to' => 'USD'])->assertSessionHasErrors('to');
        $this->convert(['from' => 'EUR'])->assertSessionHasErrors('from');
        $this->convert(['to' => 'XXX'])->assertSessionHasErrors('to');

        $this->assertSame('100.00', $this->balance(Currency::USD));
        $this->assertDatabaseCount('conversions', 0);
    }

    public function test_the_rate_on_the_screen_must_still_be_the_real_one(): void
    {
        $this->fakeRates(0.94);

        // 10.01 x 0.94 = 9.40, and the page said 9.35
        $this->convert()->assertSessionHasErrors(['rate' => 'You get €9.40 now, not €9.35.']);
        $this->convert(['rate' => '9.00000000000000'])->assertSessionHasErrors('rate');
        $this->assertSame('100.00', $this->balance(Currency::USD));
    }

    public function test_the_same_form_converts_once(): void
    {
        $this->fakeRates();
        $key = ['idempotency_key' => (string) Str::uuid()];

        $this->convert($key);
        $this->convert($key)->assertSessionHasNoErrors();

        $this->assertSame('89.99', $this->balance(Currency::USD));
        $this->assertDatabaseCount('conversions', 1);
    }

    public function test_the_rates_are_fetched_once_an_hour(): void
    {
        $this->fakeRates();

        foreach (range(1, 3) as $_) {
            $this->app->forgetScopedInstances();
            $this->get(route('convert.view'))->assertOk();
        }
        Http::assertSentCount(1);

        $this->travel(61)->minutes();
        $this->app->forgetScopedInstances();
        $this->get(route('convert.view'));
        Http::assertSentCount(2);
    }

    public function test_saved_rates_are_used_when_the_service_is_down(): void
    {
        $this->fakeRates();
        $this->get(route('convert.view'))->assertOk();

        $this->travel(2)->days();
        Http::swap(new Factory);
        Http::fake(['*' => Http::response('down', 503)]);

        $this->convert()->assertSessionHasNoErrors();
        $this->convert()->assertSessionHasNoErrors();
        // It does not ask again on every page.
        Http::assertSentCount(1);
    }

    public function test_nothing_converts_without_recent_rates(): void
    {
        $this->fakeRates();
        $this->get(route('convert.view'))->assertOk();
        ExchangeRate::query()->update(['published_on' => today()->subDays(8)]);
        Cache::put('exchange-rates:failed', true, 300);

        $this->convert()->assertSessionHasErrors('rate');
        $this->app->forgetScopedInstances();
        $this->get(route('convert.view'))->assertOk()->assertSee('No exchange rate right now');
        $this->get(route('pockets.index'))->assertOk()->assertSee('No total right now');
    }

    public function test_an_answer_with_a_wrong_rate_is_not_saved(): void
    {
        $this->fakeRates(0);

        $this->get(route('convert.view'))->assertOk();
        $this->assertDatabaseCount('exchange_rates', 0);
    }

    public function test_a_pocket_can_be_opened_once(): void
    {
        $this->post(route('pockets.store'), ['currency' => 'EUR'])->assertSessionHasNoErrors();
        $this->post(route('pockets.store'), ['currency' => 'EUR'])->assertSessionHasNoErrors();
        $this->post(route('pockets.store'), ['currency' => 'BTC'])->assertSessionHasErrors('currency');

        // Rupiah and dollars were there already.
        $this->assertSame(3, $this->user->pockets()->count());
    }

    public function test_a_transfer_stays_in_its_currency_and_opens_a_pocket_for_the_other_person(): void
    {
        $friend = User::factory()->create();
        $sender = User::factory()->withBalance('50.00', Currency::EUR)->create();

        $this->actingAs($sender)->post(route('transfer.post'), [
            'account_number' => $friend->account_number,
            'currency' => 'EUR',
            'amount' => '20',
            'pin' => '123456',
            'idempotency_key' => (string) Str::uuid(),
        ])->assertSessionHasNoErrors();

        $this->assertSame('30.00', $sender->fresh()->pocket(Currency::EUR)->balance);
        $this->assertSame('20.00', $friend->fresh()->pocket(Currency::EUR)->balance);
        $this->assertSame('0.00', $friend->fresh()->pocket(Currency::BASE)->balance);
    }

    public function test_the_total_is_in_rupiah(): void
    {
        $this->fakeRates();
        $this->user->pocket(Currency::BASE)->forceFill(['balance' => '500000'])->save();

        // 100 dollars x 18,429, and 500,000
        $this->get(route('pockets.index'))->assertOk()->assertSee('Rp2,342,900');
    }

    public function test_a_conversion_is_one_line_in_the_history(): void
    {
        $this->fakeRates();
        $this->convert();

        $lines = $this->get(route('activity.index'))->assertOk()->viewData('transactions');
        $this->assertSame(['-10.01'], collect($lines->items())->pluck('amount')->all());

        // Inside the euro pocket the same conversion is money that came in.
        $this->actingAs($this->user->fresh())->get(route('dashboard.overview', ['pocket' => 'EUR']))->assertOk()->assertSee('+€9.35');
    }
}
