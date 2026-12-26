<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transfers', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('sender_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('recipient_id')->constrained('users')->restrictOnDelete();
            $table->decimal('amount', 15, 2);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->foreignId('transfer_id')->nullable()->constrained()->restrictOnDelete();
            $table->decimal('balance_after', 15, 2)->nullable();
            $table->string('idempotency_key', 36)->nullable();
        });

        $this->linkOldTransfers();
        $this->fillOldBalances();

        Schema::table('transactions', function (Blueprint $table) {
            $table->decimal('balance_after', 15, 2)->nullable(false)->change();
            $table->unique(['user_id', 'idempotency_key']);
        });

        // A user with a history can no longer be deleted. Before, the history was deleted too.
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();
        });

        $this->removeDuplicateRecipients();

        Schema::table('recipients', function (Blueprint $table) {
            $table->unique(['user_id', 'recipient_account_number']);
        });

        $this->refuseNegativeBalances();
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            DB::unprepared('DROP TRIGGER IF EXISTS users_balance_insert');
            DB::unprepared('DROP TRIGGER IF EXISTS users_balance_update');
        } else {
            DB::statement('ALTER TABLE users DROP CONSTRAINT users_balance_not_negative');
        }

        // The foreign key needs an index of its own before the shared one goes (MySQL).
        Schema::table('recipients', function (Blueprint $table) {
            $table->index('user_id');
            $table->dropUnique(['user_id', 'recipient_account_number']);
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['transfer_id']);
            $table->dropForeign(['user_id']);
            $table->dropUnique(['user_id', 'idempotency_key']);
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['transfer_id', 'balance_after', 'idempotency_key']);
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::dropIfExists('transfers');
    }

    /**
     * The old code always wrote the sender's row and then the recipient's, so a pair has ids that follow each other.
     */
    private function linkOldTransfers(): void
    {
        $sent = DB::table('transactions')->where('type', 'transfer')->where('amount', '<', 0)->orderBy('id')->get();

        foreach ($sent as $out) {
            $in = DB::table('transactions')->where('id', $out->id + 1)->where('type', 'transfer')->first();

            if (! $in || bcadd($this->money($in->amount), $this->money($out->amount), 2) !== '0.00') {
                continue;
            }

            $id = DB::table('transfers')->insertGetId([
                'reference' => 'TRF-'.Str::upper(Str::random(10)),
                'sender_id' => $out->user_id,
                'recipient_id' => $in->user_id,
                'amount' => $this->money($in->amount),
                'notes' => $out->notes,
                'created_at' => $out->created_at,
                'updated_at' => $out->updated_at,
            ]);

            DB::table('transactions')->whereIn('id', [$out->id, $in->id])->update(['transfer_id' => $id]);
        }
    }

    /**
     * Walks back from today's balance: before each row, the balance was that row's amount lower.
     */
    private function fillOldBalances(): void
    {
        foreach (DB::table('users')->orderBy('id')->get(['id', 'balance']) as $user) {
            $balance = $this->money($user->balance);
            $rows = DB::table('transactions')->where('user_id', $user->id)->orderByDesc('id')->get(['id', 'amount']);

            foreach ($rows as $row) {
                DB::table('transactions')->where('id', $row->id)->update(['balance_after' => $balance]);
                $balance = bcsub($balance, $this->money($row->amount), 2);
            }
        }
    }

    private function removeDuplicateRecipients(): void
    {
        $keep = DB::table('recipients')
            ->selectRaw('MIN(id) as id')
            ->groupBy('user_id', 'recipient_account_number')
            ->pluck('id');

        DB::table('recipients')->whereNotIn('id', $keep)->delete();
    }

    private function refuseNegativeBalances(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement('ALTER TABLE users ADD CONSTRAINT users_balance_not_negative CHECK (balance >= 0)');

            return;
        }

        // SQLite tables made by Laravel cannot get a CHECK later, so two triggers do the same.
        // A later migration that rebuilds the users table has to create them again.
        foreach (['insert' => 'INSERT', 'update' => 'UPDATE OF balance'] as $name => $event) {
            DB::unprepared(<<<SQL
                CREATE TRIGGER users_balance_$name BEFORE $event ON users WHEN NEW.balance < 0
                BEGIN SELECT RAISE(ABORT, 'The balance cannot be negative'); END
                SQL);
        }
    }

    /**
     * SQLite returns decimals as floats, and bcmath needs a plain string.
     */
    private function money(string|int|float $amount): string
    {
        return number_format((float) $amount, 2, '.', '');
    }
};
