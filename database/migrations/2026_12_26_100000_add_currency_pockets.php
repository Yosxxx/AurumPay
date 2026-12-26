<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pockets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('currency', 3);
            $table->decimal('balance', 18, 2)->default(0);
            $table->timestamps();
            $table->unique(['user_id', 'currency']);
        });

        Schema::create('conversions', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('from_currency', 3);
            $table->string('to_currency', 3);
            $table->decimal('from_amount', 18, 2);
            $table->decimal('to_amount', 18, 2);
            $table->decimal('rate', 26, 14);
            $table->date('rate_date');
            $table->timestamps();
        });

        Schema::create('exchange_rates', function (Blueprint $table) {
            $table->id();
            $table->string('currency', 3)->unique();
            $table->decimal('per_dollar', 24, 10);
            $table->date('published_on');
            $table->timestamp('fetched_at');
        });

        // Everything so far was in dollars. The default is only for those old rows and goes away again,
        // so a new row can never become dollars by accident.
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('currency', 3)->default('USD');
            $table->foreignId('conversion_id')->nullable()->constrained()->restrictOnDelete();
        });
        Schema::table('transfers', fn (Blueprint $table) => $table->string('currency', 3)->default('USD'));
        Schema::table('transactions', fn (Blueprint $table) => $table->string('currency', 3)->default(null)->change());
        Schema::table('transfers', fn (Blueprint $table) => $table->string('currency', 3)->default(null)->change());

        // Rupiah is the main pocket now. Old money stays what it was: dollars, in a pocket of its own.
        DB::table('users')->orderBy('id')->each(function (object $user) {
            $this->addPocket($user, 'IDR', 0);

            if ($user->balance > 0 || DB::table('transactions')->where('user_id', $user->id)->exists()) {
                $this->addPocket($user, 'USD', $user->balance);
            }
        });

        $this->allowAnyBalance('users');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('balance'));
        $this->refuseNegativeBalances('pockets');
    }

    public function down(): void
    {
        if (DB::table('pockets')->where('currency', '!=', 'USD')->where('balance', '>', 0)->exists()) {
            throw new RuntimeException('Some pockets hold other currencies, and that money would be lost.');
        }

        Schema::table('users', fn (Blueprint $table) => $table->decimal('balance', 15, 2)->default(0));

        DB::table('pockets')->where('currency', 'USD')->orderBy('id')->each(function (object $pocket) {
            DB::table('users')->where('id', $pocket->user_id)->update(['balance' => $pocket->balance]);
        });

        $this->allowAnyBalance('pockets');
        $this->refuseNegativeBalances('users');

        Schema::table('transfers', fn (Blueprint $table) => $table->dropColumn('currency'));
        Schema::table('transactions', fn (Blueprint $table) => $table->dropForeign(['conversion_id']));
        Schema::table('transactions', fn (Blueprint $table) => $table->dropColumn(['conversion_id', 'currency']));
        Schema::dropIfExists('exchange_rates');
        Schema::dropIfExists('conversions');
        Schema::dropIfExists('pockets');
    }

    private function addPocket(object $user, string $currency, string|int|float $balance): void
    {
        DB::table('pockets')->insert([
            'user_id' => $user->id,
            'currency' => $currency,
            'balance' => $balance,
            'created_at' => $user->created_at,
            'updated_at' => $user->updated_at,
        ]);
    }

    private function refuseNegativeBalances(string $table): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE $table ADD CONSTRAINT {$table}_balance_not_negative CHECK (balance >= 0)");

            return;
        }

        // SQLite tables made by Laravel cannot get a CHECK later, so two triggers do the same.
        // A later migration that rebuilds this table has to create them again.
        foreach (['insert' => 'INSERT', 'update' => 'UPDATE OF balance'] as $name => $event) {
            DB::unprepared(<<<SQL
                CREATE TRIGGER {$table}_balance_$name BEFORE $event ON $table WHEN NEW.balance < 0
                BEGIN SELECT RAISE(ABORT, 'The balance cannot be negative'); END
                SQL);
        }
    }

    private function allowAnyBalance(string $table): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE $table DROP CONSTRAINT {$table}_balance_not_negative");

            return;
        }

        DB::unprepared("DROP TRIGGER IF EXISTS {$table}_balance_insert");
        DB::unprepared("DROP TRIGGER IF EXISTS {$table}_balance_update");
    }
};
