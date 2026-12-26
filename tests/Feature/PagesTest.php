<?php

namespace Tests\Feature;

use App\Enums\Currency;
use App\Models\Recipient;
use App\Models\User;
use App\Services\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    public static function pages(): array
    {
        return array_map(fn (string $page) => [$page], [
            '/dashboard',
            '/dashboard?pocket=USD',
            '/dashboard?pocket=GBP',
            '/dashboard/more',
            '/dashboard/add',
            '/dashboard/withdraw?pocket=EUR',
            '/dashboard/transfer',
            '/dashboard/qrscan',
            '/dashboard/convert',
            '/dashboard/convert?pocket=USD',
            '/dashboard/activity',
            '/dashboard/activity/1',
            '/dashboard/pockets',
            '/dashboard/pockets/open',
            '/dashboard/card',
            '/dashboard/card/style',
            '/dashboard/recipients',
            '/dashboard/recipients/new',
            '/dashboard/appearance',
            '/dashboard/profile',
            '/dashboard/profile/delete',
            // Someone can type an array where a page expects a word.
            '/dashboard?pocket[]=x',
            '/dashboard/transfer?account_number[]=x',
            '/dashboard/activity?search[]=x&direction[]=x',
            '/dashboard/recipients?search[]=x',
        ]);
    }

    #[DataProvider('pages')]
    public function test_every_page_opens_only_after_login(string $page): void
    {
        $this->withoutVite();
        $this->get($page)->assertRedirect(route('login'));

        $this->actingAs($this->userWithPayments())->get($page)->assertOk();
    }

    public function test_the_first_page_is_public_until_you_log_in(): void
    {
        $this->withoutVite();
        $this->get('/')->assertOk()->assertSee('Create an account');
        $this->actingAs(User::factory()->create())->get('/')->assertRedirect(route('dashboard.overview'));
    }

    public function test_an_unknown_address_shows_the_not_found_page(): void
    {
        $this->withoutVite();
        $this->get('/nothing-here')->assertNotFound()->assertSee('Go to the first page');
        $this->actingAs(User::factory()->create())->get('/nothing-here')->assertNotFound()->assertSee('Go to Home');
        $this->get('/offline')->assertOk()->assertSee('Check your internet');
    }

    public function test_an_error_opens_the_form_it_came_from(): void
    {
        $this->withoutVite()->actingAs(User::factory()->create());

        $page = $this->from('/dashboard')->followingRedirects()->post(route('funds.update'), [
            'type' => 'withdraw', 'currency' => 'IDR', 'amount' => '5000', 'pin' => '000000', 'idempotency_key' => (string) Str::uuid(),
        ]);
        $page->assertSee('Wrong PIN. No money moved. 4 tries left.');
        $this->assertSame(1, substr_count($page->getContent(), 'data-open-now'));
        $this->assertMatchesRegularExpression('/<dialog id="withdraw"[^>]*data-open-now/', $page->getContent());
    }

    private function userWithPayments(): User
    {
        $user = User::factory()->withBalance('250.00', Currency::EUR)->create();
        $friend = User::factory()->create();
        $wallet = app(WalletService::class);

        $wallet->deposit($user, Currency::IDR, '1000000', Str::uuid());
        $wallet->deposit($user, Currency::USD, '100.00', Str::uuid());
        $wallet->transfer($user, $friend, Currency::IDR, '50000', Str::uuid(), 'Lunch');
        Recipient::create([
            'user_id' => $user->id,
            'recipient_account_number' => $friend->account_number,
            'recipient_name' => $friend->name,
        ]);

        return $user;
    }
}
