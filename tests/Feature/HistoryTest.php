<?php

namespace Tests\Feature;

use App\Enums\Currency;
use App\Models\Transaction;
use App\Models\User;
use App\Services\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class HistoryTest extends TestCase
{
    use RefreshDatabase;

    private User $maya;

    private User $raka;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->maya = User::factory()->withBalance('500000')->create();
        $this->raka = User::factory()->withBalance('500000')->create();
    }

    public function test_a_receipt_is_only_for_its_owner(): void
    {
        $sent = $this->pay($this->maya, $this->raka, 'Dinner');

        $this->actingAs($this->maya)->get(route('activity.show', $sent))
            ->assertOk()->assertSee($sent->transfer->reference);
        $this->actingAs($this->raka)->get(route('activity.show', $sent))
            ->assertNotFound();
    }

    public function test_the_history_can_show_one_direction(): void
    {
        $this->pay($this->maya, $this->raka, 'Dinner');
        $this->pay($this->raka, $this->maya, 'Taxi');

        $this->actingAs($this->maya)->get('/dashboard/activity?direction=out')
            ->assertSee('Dinner')->assertDontSee('Taxi');
        $this->get('/dashboard/activity?direction=in')
            ->assertSee('Taxi')->assertDontSee('Dinner');
    }

    public function test_the_search_only_finds_your_own_matches(): void
    {
        $citra = User::factory()->create();
        $this->pay($this->maya, $this->raka, 'Taxi to the station');
        $this->pay($this->maya, $this->raka, 'Dinner');
        $this->pay($this->raka, $citra, 'Taxi to the airport');

        $this->actingAs($this->maya)->get('/dashboard/activity?search=taxi')
            ->assertSee('Taxi to the station')
            ->assertDontSee('Dinner')
            ->assertDontSee('Taxi to the airport');
    }

    private function pay(User $from, User $to, string $note): Transaction
    {
        return app(WalletService::class)->transfer($from, $to, Currency::IDR, '25000', Str::uuid(), $note);
    }
}
