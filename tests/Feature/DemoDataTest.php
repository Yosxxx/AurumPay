<?php

namespace Tests\Feature;

use App\Models\Pocket;
use App\Models\Transaction;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_line_of_the_demo_data_follows_from_the_one_before_it(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->assertGreaterThan(100, Transaction::count());

        foreach (Pocket::all() as $pocket) {
            $balance = '0.00';
            $time = null;

            $lines = Transaction::where('user_id', $pocket->user_id)
                ->where('currency', $pocket->currency)
                ->orderBy('id')
                ->get();

            foreach ($lines as $line) {
                $balance = bcadd($balance, $line->amount, 2);
                $this->assertSame($balance, $line->balance_after);
                $this->assertTrue($time === null || $line->created_at >= $time, 'A line is older than the one before it.');
                $time = $line->created_at;
            }

            $this->assertSame($balance, $pocket->balance);
        }
    }
}
