<?php

namespace Tests\Feature;

use App\Models\Recipient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecipientTest extends TestCase
{
    use RefreshDatabase;

    public function test_recipients_are_checked_before_they_are_saved(): void
    {
        $user = User::factory()->create();
        $friend = User::factory()->create(['name' => 'Ayu Lestari']);
        $this->actingAs($user);

        $this->postJson(route('recipients.verify'), ['account_number' => $friend->account_number])
            ->assertOk()->assertExactJson(['name' => 'Ayu Lestari']);
        $this->postJson(route('recipients.verify'), ['account_number' => $user->account_number])->assertUnprocessable();
        $this->postJson(route('recipients.verify'), ['account_number' => '0000000000'])->assertUnprocessable();

        $save = ['account_number' => $friend->account_number, 'name' => 'Ayu  L'];
        $this->post(route('recipients.store'), $save)->assertSessionHasNoErrors();
        $this->post(route('recipients.store'), $save)->assertSessionHasErrors('account_number');
        $this->assertSame(1, Recipient::count());

        $this->withoutVite()->get(route('recipients.index'))->assertOk()->assertSee('AL');
    }

    public function test_account_checks_are_limited(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (range(1, 10) as $_) {
            $this->postJson(route('recipients.verify'), ['account_number' => '0000000000'])->assertUnprocessable();
        }

        $this->postJson(route('recipients.verify'), ['account_number' => '0000000000'])->assertTooManyRequests();
    }
}
