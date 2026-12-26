<?php

namespace Tests\Feature;

use App\Enums\Currency;
use App\Models\Pocket;
use App\Models\Transaction;
use App\Models\Transfer;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class WalletTest extends TestCase
{
    use RefreshDatabase;

    private User $sender;

    private User $recipient;

    protected function setUp(): void
    {
        parent::setUp();

        $this->sender = User::factory()->withBalance('100.00', Currency::USD)->create();
        $this->recipient = User::factory()->create();
        $this->actingAs($this->sender);
    }

    private function transfer(array $changes = []): TestResponse
    {
        return $this->post(route('transfer.post'), [
            'account_number' => $this->recipient->account_number,
            'currency' => 'USD',
            'amount' => '30.10',
            'notes' => 'Dinner',
            'pin' => '123456',
            'idempotency_key' => (string) Str::uuid(),
            ...$changes,
        ]);
    }

    private function funds(array $data): TestResponse
    {
        return $this->post(route('funds.update'), ['currency' => 'USD', 'idempotency_key' => (string) Str::uuid(), ...$data]);
    }

    private function assertBalances(string $sender, string $recipient): void
    {
        $this->assertSame($sender, $this->sender->fresh()->pocket(Currency::USD)->balance);
        $this->assertSame($recipient, $this->recipient->fresh()->pocket(Currency::USD)?->balance ?? '0.00');
    }

    public function test_a_transfer_moves_the_money_and_records_both_sides(): void
    {
        $this->transfer()->assertSessionHasNoErrors();

        $this->assertBalances('69.90', '30.10');
        $this->assertSame('-30.10', Transaction::firstWhere('user_id', $this->sender->id)->amount);
        $this->assertSame('30.10', Transaction::firstWhere('user_id', $this->recipient->id)->amount);
    }

    public function test_the_whole_balance_can_be_sent_but_not_one_cent_more(): void
    {
        $this->transfer(['amount' => '100.01'])->assertSessionHasErrors('amount');
        $this->assertBalances('100.00', '0.00');
        $this->assertDatabaseCount('transactions', 0);

        $this->transfer(['amount' => '100.00'])->assertSessionHasNoErrors();
        $this->assertBalances('0.00', '100.00');
    }

    public function test_an_old_balance_in_memory_cannot_be_spent_twice(): void
    {
        // Another request empties the account after this one has loaded the user.
        $this->assertSame('100.00', $this->sender->pocket(Currency::USD)->balance);
        Pocket::where('user_id', $this->sender->id)->update(['balance' => '10.00']);

        $this->transfer()->assertSessionHasErrors('amount');
        $this->assertBalances('10.00', '0.00');
    }

    public function test_a_transfer_needs_the_right_pin(): void
    {
        $this->transfer(['pin' => '000000'])->assertSessionHasErrors('pin');
        $this->transfer(['pin' => ''])->assertSessionHasErrors('pin');

        $this->assertBalances('100.00', '0.00');
    }

    public function test_five_wrong_pins_lock_the_pin(): void
    {
        $this->transfer(['pin' => '000000'])->assertSessionHasErrors(['pin' => 'Wrong PIN. No money moved. 4 tries left.']);
        $this->travel(1)->seconds();

        foreach (range(1, 3) as $_) {
            $this->transfer(['pin' => '000000'])->assertSessionHasErrors('pin');
        }

        // The fifth wrong try locks at once, and says so.
        $this->transfer(['pin' => '000000'])->assertSessionHasErrors('pin_locked');

        $this->transfer()->assertSessionHasErrors(['pin_locked' => 'PIN locked for 15 minutes']);
        $this->assertBalances('100.00', '0.00');

        $this->travel(16)->minutes();
        $this->transfer()->assertSessionHasNoErrors();
    }

    public function test_money_cannot_be_sent_to_yourself_or_to_nobody(): void
    {
        $this->transfer(['account_number' => $this->sender->account_number])->assertSessionHasErrors('account_number');
        $this->transfer(['account_number' => '0000000000'])->assertSessionHasErrors('account_number');

        $this->assertBalances('100.00', '0.00');
    }

    #[DataProvider('badAmounts')]
    public function test_a_bad_amount_is_refused(string $amount): void
    {
        $this->transfer(['amount' => $amount])->assertSessionHasErrors('amount');
        $this->assertBalances('100.00', '0.00');
    }

    public static function badAmounts(): array
    {
        return [['-5'], ['+5'], ['0'], ['0.99'], ['1e1'], ['5.001'], ['abc'], ['']];
    }

    public function test_a_deposit_needs_no_pin_but_a_withdrawal_does(): void
    {
        $this->funds(['type' => 'deposit', 'amount' => '0.1'])->assertSessionHasErrors('amount');
        $this->funds(['type' => 'deposit', 'amount' => '50.25'])->assertSessionHasNoErrors();
        $this->assertBalances('150.25', '0.00');

        $withdrawal = ['type' => 'withdraw', 'amount' => '50.25'];
        $this->funds($withdrawal)->assertSessionHasErrors('pin');
        $this->funds([...$withdrawal, 'pin' => '000000'])->assertSessionHasErrors('pin');
        $this->assertBalances('150.25', '0.00');

        $this->funds([...$withdrawal, 'pin' => '123456'])->assertSessionHasNoErrors();
        $this->assertBalances('100.00', '0.00');
    }

    public function test_a_withdrawal_cannot_overdraw(): void
    {
        $this->funds(['type' => 'withdraw', 'amount' => '100.01', 'pin' => '123456'])
            ->assertSessionHasErrors('amount');
        $this->assertBalances('100.00', '0.00');
    }

    public function test_both_sides_share_one_transfer_and_show_the_balance_after_it(): void
    {
        $this->transfer();

        $transfer = Transfer::sole();
        $this->assertTrue($transfer->sender->is($this->sender));
        $this->assertTrue($transfer->recipient->is($this->recipient));
        $this->assertSame('30.10', $transfer->amount);
        $this->assertSame('Dinner', $transfer->notes);

        $rows = Transaction::where('transfer_id', $transfer->id)->orderBy('id')->get();
        $this->assertSame(['69.90', '30.10'], $rows->pluck('balance_after')->all());
        $this->assertSame($this->recipient->account_number, $rows[0]->counterparty()->account_number);
        $this->assertSame($this->sender->account_number, $rows[1]->counterparty()->account_number);
    }

    public function test_the_same_form_sent_twice_moves_money_once(): void
    {
        $key = ['idempotency_key' => (string) Str::uuid()];

        $this->transfer($key)->assertSessionMissing('success');
        $this->transfer($key)->assertSessionHas('success', 'This form was already sent once, so no money moved a second time.');
        $this->assertBalances('69.90', '30.10');

        $deposit = ['type' => 'deposit', 'amount' => '5', 'idempotency_key' => (string) Str::uuid()];
        $this->funds($deposit);
        $this->funds($deposit);
        $this->assertBalances('74.90', '30.10');
        $this->assertDatabaseCount('transactions', 3);
    }

    public function test_a_refused_transfer_can_be_sent_again_with_the_same_key(): void
    {
        $key = ['idempotency_key' => (string) Str::uuid()];

        $this->transfer([...$key, 'amount' => '500'])->assertSessionHasErrors('amount');
        $this->transfer($key)->assertSessionHasNoErrors();
        $this->assertBalances('69.90', '30.10');
    }

    public function test_a_form_without_a_key_is_refused(): void
    {
        $this->transfer(['idempotency_key' => ''])->assertSessionHasErrors('idempotency_key');
        $this->assertBalances('100.00', '0.00');
    }

    public function test_the_database_refuses_a_negative_balance(): void
    {
        $this->expectException(QueryException::class);
        DB::table('pockets')->where('user_id', $this->sender->id)->update(['balance' => -1]);
    }

    public function test_the_database_keeps_a_user_who_has_a_history(): void
    {
        $this->transfer();

        $this->expectException(QueryException::class);
        $this->recipient->forceDelete();
    }
}
