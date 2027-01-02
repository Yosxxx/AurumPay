<?php

namespace Tests\Feature;

use App\Enums\CardStyle;
use App\Enums\Currency;
use App\Models\Recipient;
use App\Models\Transaction;
use App\Models\User;
use App\Services\AccountDeleter;
use App\Services\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    private const SIGNUP = [
        'first_name' => 'Ada',
        'last_name' => 'Lovelace',
        'email' => 'ada@example.com',
        'password' => 'long-enough',
        'password_confirmation' => 'long-enough',
        'pin' => '654321',
        'pin_confirmation' => '654321',
    ];

    public function test_signing_up_opens_an_empty_account(): void
    {
        $this->post(route('signup.post'), [...self::SIGNUP, 'balance' => '999', 'account_number' => '1'])
            ->assertRedirect(route('card.ready'));

        $user = User::sole();
        $this->assertAuthenticatedAs($user);
        $this->assertSame('0.00', $user->pockets()->sole()->balance);
        $this->assertSame(Currency::IDR, $user->pockets()->sole()->currency);
        $this->assertMatchesRegularExpression('/^\d{10}$/', $user->account_number);
        $this->assertTrue(Hash::check('654321', $user->pin));
        $this->assertArrayNotHasKey('pin', $user->toArray());
    }

    public function test_login_works_and_is_limited(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 5) as $_) {
            $this->post(route('login.post'), ['email' => $user->email, 'password' => 'wrong'])
                ->assertSessionHasErrors('email');
        }

        $right = ['email' => $user->email, 'password' => 'password'];
        $this->post(route('login.post'), $right)->assertSessionHasErrors('locked');
        $this->assertGuest();

        $this->travel(61)->seconds();
        $this->post(route('login.post'), $right)->assertRedirect(route('dashboard.overview'));
        $this->assertAuthenticatedAs($user);
    }

    private function profile(User $user, array $changes): array
    {
        return ['first_name' => 'New', 'last_name' => 'Name', 'email' => $user->email, ...$changes];
    }

    public function test_the_name_can_change_without_the_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('profile.update'), $this->profile($user, []))->assertSessionHasNoErrors();
        $this->assertSame('New Name', $user->fresh()->name);
    }

    public function test_the_email_must_be_free_and_needs_the_current_password(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($user);

        $this->post(route('profile.update'), $this->profile($user, ['email' => $other->email, 'current_password' => 'password']))
            ->assertSessionHasErrors('email');
        $this->post(route('profile.update'), $this->profile($user, ['email' => 'free@example.com']))
            ->assertSessionHasErrors('current_password');
        $this->post(route('profile.update'), $this->profile($user, ['email' => 'free@example.com', 'current_password' => 'password']))
            ->assertSessionHasNoErrors();

        $this->assertSame('free@example.com', $user->fresh()->email);
    }

    public function test_a_new_password_needs_the_current_one(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $new = ['password' => 'new-password', 'password_confirmation' => 'new-password'];

        $this->post(route('profile.update'), $this->profile($user, [...$new, 'current_password' => 'wrong']))
            ->assertSessionHasErrors('current_password');
        $this->assertTrue(Hash::check('password', $user->fresh()->password));

        $this->post(route('profile.update'), $this->profile($user, [...$new, 'current_password' => 'password']))
            ->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
    }

    public function test_a_new_card_is_shown_once_and_its_style_is_saved(): void
    {
        $this->withoutVite();
        $this->post(route('signup.post'), self::SIGNUP);

        $this->get(route('card.ready'))->assertOk()->assertSee('Your card is ready');
        $this->post(route('card.update'), ['card_style' => 'purple'])->assertSessionHasErrors('card_style');
        $this->post(route('card.update'), ['card_style' => 'gold'])->assertRedirect(route('dashboard.overview'));

        $this->assertSame(CardStyle::Gold, User::sole()->card_style);
        $this->get(route('card.ready'))->assertRedirect(route('dashboard.overview'));
        $this->post(route('card.update'), ['card_style' => 'white'])->assertRedirect(route('dashboard.card'));
    }

    public function test_the_look_is_remembered_on_this_device(): void
    {
        $this->withoutVite()->actingAs(User::factory()->create());
        $this->get(route('appearance.view'))->assertSee('data-theme="dark"', false);
        $this->withCookie('theme', 'auto')->get(route('appearance.view'))->assertSee('data-theme="auto"', false);

        $this->post(route('appearance.update'), ['theme' => 'pink', 'menu' => 'floating'])->assertSessionHasErrors('theme');
        $this->post(route('appearance.update'), ['theme' => 'light', 'menu' => 'docked', 'hide_menu' => '1'])
            ->assertCookie('theme', 'light')->assertCookie('menu', 'docked')->assertCookie('hide_menu', '1');

        $this->withCookies(['theme' => 'light', 'menu' => 'nonsense'])->get(route('appearance.view'))
            ->assertSee('data-theme="light"', false)->assertOk();
    }

    public function test_deleting_an_account_needs_the_password(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post(route('account.destroy'), ['password' => 'wrong'])->assertSessionHasErrorsIn('deletion', 'password');
        $this->post(route('account.destroy'))->assertSessionHasErrorsIn('deletion', 'password');

        $this->assertNotSoftDeleted($user);
        $this->assertAuthenticatedAs($user);
    }

    public function test_a_deleted_account_leaves_only_the_other_side_of_its_payments(): void
    {
        $this->withoutVite();
        $wallet = app(WalletService::class);
        $user = User::factory()->withBalance('100000')->create(['name' => 'Ada Lovelace', 'email' => 'ada@example.com']);
        $friend = User::factory()->withBalance('100000')->create();
        $wallet->transfer($user, $friend, Currency::IDR, '40000', Str::uuid(), 'Lunch');
        $wallet->transfer($friend, $user, Currency::IDR, '10000', Str::uuid());
        foreach ([[$user, $friend], [$friend, $user]] as [$owner, $saved]) {
            Recipient::create(['user_id' => $owner->id, 'recipient_account_number' => $saved->account_number, 'recipient_name' => $saved->name]);
        }

        $this->actingAs($user)->post(route('account.destroy'), ['password' => 'password'])->assertRedirect(route('home'));
        $this->assertGuest();

        // Nothing about Ada is left in any table.
        foreach (['users', 'transactions', 'transfers', 'recipients', 'pockets'] as $table) {
            $this->assertStringNotContainsString('Ada', DB::table($table)->get()->toJson(), $table);
            $this->assertStringNotContainsString('ada@example.com', DB::table($table)->get()->toJson(), $table);
        }
        $this->assertDatabaseCount('recipients', 0);
        $this->assertDatabaseMissing('pockets', ['user_id' => $user->id]);
        $this->assertDatabaseMissing('transactions', ['user_id' => $user->id]);

        // The friend keeps the money and both payments.
        $this->assertSame('130000.00', $friend->fresh()->pocket(Currency::IDR)->balance);
        $received = Transaction::firstWhere(['user_id' => $friend->id, 'amount' => '40000']);
        $this->actingAs($friend->fresh())->get(route('activity.index'))->assertOk()->assertSee('Deleted account')->assertSee('Lunch');
        $this->get(route('activity.show', $received))->assertOk()->assertSee('from a deleted account')->assertDontSee('Send back');

        // Nobody can pay the old number, and the email is free again.
        $this->postJson(route('recipients.verify'), ['account_number' => $user->account_number])->assertUnprocessable();
        $this->post(route('logout'));
        $this->post(route('login.post'), ['email' => 'ada@example.com', 'password' => 'password'])->assertSessionHasErrors('email');
        $this->post(route('signup.post'), self::SIGNUP)->assertRedirect(route('card.ready'));
    }

    public function test_money_cannot_reach_an_account_that_was_just_deleted(): void
    {
        $sender = User::factory()->withBalance('100000')->create();
        $loadedBefore = User::factory()->create();
        app(AccountDeleter::class)->delete($loadedBefore);

        try {
            app(WalletService::class)->transfer($sender, $loadedBefore, Currency::IDR, '5000', Str::uuid());
            $this->fail('The transfer should have been refused.');
        } catch (ValidationException) {
            $this->assertSame('100000.00', $sender->fresh()->pocket(Currency::IDR)->balance);
        }
    }
}
