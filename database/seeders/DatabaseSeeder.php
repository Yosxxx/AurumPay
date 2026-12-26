<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Demo data: one main account with a few months of payments, and the people around it.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PeopleSeeder::class,
            PaymentHistorySeeder::class,
        ]);
    }
}
