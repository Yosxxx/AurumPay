<?php

namespace Database\Seeders;

use App\Enums\Currency;
use App\Models\User;
use App\Services\WalletService;
use Closure;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Four months in the life of the main account. Every payment goes through WalletService,
 * so the demo data follows the same rules as real use.
 */
class PaymentHistorySeeder extends Seeder
{
    public const DAYS = 118;

    /** The same numbers in every run, so the demo account always looks the same. */
    private const SEED = 26;

    /** Note, and the lowest and highest amount in rupiah. */
    private const SPENDING = [
        ['Lunch', 35000, 95000], ['Coffee', 22000, 60000], ['Dinner', 80000, 260000],
        ['Groceries', 120000, 480000], ['Taxi', 25000, 90000], ['Movie night', 60000, 140000],
        ['Futsal', 40000, 75000], ['Concert tickets', 350000, 750000], ['Birthday gift', 150000, 400000],
        ['Haircut', 50000, 90000], ['Internet', 185000, 185000], ['Phone credit', 50000, 100000],
        ['Books', 85000, 240000], ['Parking', 10000, 25000], ['Bubble tea', 24000, 48000],
        ['Train tickets', 90000, 280000], [null, 50000, 300000],
    ];

    private const INCOME = [
        ['Lunch', 35000, 90000], ['Dinner', 60000, 220000], ['Your share', 75000, 250000],
        ['Taxi', 20000, 60000], ['Design work', 750000, 1800000], ['Thanks!', 50000, 150000],
        ['Photos', 200000, 450000], ['Sold my chair', 350000, 350000], [null, 50000, 200000],
    ];

    /** In whole dollars. */
    private const SPENDING_IN_DOLLARS = [
        ['Hosting', 12, 18], ['Online course', 19, 35], ['Font licence', 24, 30], ['Game', 9, 25],
    ];

    private const INCOME_IN_DOLLARS = [['Your share', 12, 40], ['Logo design', 60, 140]];

    /** Day => from, to, amount. */
    private const CONVERSIONS = [
        9 => [Currency::IDR, Currency::USD, '1500000'],
        23 => [Currency::IDR, Currency::EUR, '2000000'],
        37 => [Currency::IDR, Currency::JPY, '1200000'],
        52 => [Currency::IDR, Currency::USD, '1800000'],
        66 => [Currency::EUR, Currency::USD, '40.00'],
        79 => [Currency::IDR, Currency::SGD, '1000000'],
        91 => [Currency::IDR, Currency::GBP, '1250000'],
        104 => [Currency::USD, Currency::IDR, '35.00'],
        112 => [Currency::IDR, Currency::JPY, '800000'],
    ];

    /** Rounded rates of December 2026: how much one dollar is worth. */
    private const PER_DOLLAR = [
        'USD' => 1, 'IDR' => 18429, 'EUR' => 0.935, 'JPY' => 161.95, 'SGD' => 1.31, 'GBP' => 0.79,
    ];

    private User $maya;

    /** @var Collection<int, User> */
    private Collection $others;

    private Carbon $firstDay;

    public function __construct(private readonly WalletService $wallet) {}

    public function run(): void
    {
        mt_srand(self::SEED);

        $this->maya = User::firstWhere('email', PeopleSeeder::emailOf(PeopleSeeder::MAIN));
        $this->others = User::whereKeyNot($this->maya->id)->orderBy('id')->get();
        $this->firstDay = now(config('app.display_timezone'))->subDays(self::DAYS)->startOfDay();

        $this->at(0, 8, fn () => $this->giveEveryoneMoney());

        for ($day = 0; $day < self::DAYS; $day++) {
            $this->monthlyPayments($day);
            $this->conversion($day);
            $this->everydayPayments($day);
        }

        $this->paymentsOfToday();
    }

    private function giveEveryoneMoney(): void
    {
        $this->wallet->deposit($this->maya, Currency::IDR, '5000000', $this->key());

        foreach ($this->others as $person) {
            $this->wallet->deposit($person, Currency::IDR, '25000000', $this->key());
            $this->wallet->deposit($person, Currency::USD, '900.00', $this->key());
        }
    }

    private function monthlyPayments(int $day): void
    {
        match ($this->firstDay->copy()->addDays($day)->day) {
            12 => $this->at($day, 9, fn () => $this->wallet->withdraw(
                $this->maya, Currency::IDR, $this->amount(300000, 600000, 50000), $this->key(),
            )),
            25 => $this->at($day, 9, fn () => $this->wallet->deposit(
                $this->maya, Currency::IDR, '8500000', $this->key(),
            )),
            28 => $this->at($day, 9, fn () => $this->pay(
                $this->others->firstWhere('name', PeopleSeeder::LANDLORD), Currency::IDR, '1750000', 'Room rent',
            )),
            default => null,
        };
    }

    private function conversion(int $day): void
    {
        if (! isset(self::CONVERSIONS[$day])) {
            return;
        }

        [$from, $to, $amount] = self::CONVERSIONS[$day];

        if (! $this->canSpend($from, $amount)) {
            return;
        }

        // A little different every day, like real rates.
        $rate = self::PER_DOLLAR[$to->value] / self::PER_DOLLAR[$from->value] * (1 + mt_rand(-150, 150) / 10000);

        $this->at($day, 11, fn () => $this->wallet->convert(
            user: $this->maya,
            from: $from,
            to: $to,
            amount: $amount,
            rate: number_format($rate, 14, '.', ''),
            rateDate: $this->firstDay->copy()->addDays($day)->previousWeekday()->toDateString(),
            key: $this->key(),
        ));
    }

    /**
     * Some days without a payment, most with one, and a few with two.
     */
    private function everydayPayments(int $day): void
    {
        if ($this->chance(30)) {
            return;
        }

        $this->at($day, 13, fn () => $this->everydayPayment());

        if ($this->chance(30)) {
            $this->at($day, 19, fn () => $this->everydayPayment());
        }
    }

    private function everydayPayment(): void
    {
        $person = $this->someone();

        match (true) {
            $this->chance(30) => $this->receiveRupiah($person),
            $this->chance(10) => $this->receiveDollars($person),
            $this->chance(15) => $this->payDollars($person),
            default => $this->payRupiah($person),
        };
    }

    private function receiveRupiah(User $person): void
    {
        [$note, $lowest, $highest] = self::INCOME[array_rand(self::INCOME)];

        $this->wallet->transfer(
            $person, $this->maya, Currency::IDR, $this->amount($lowest, $highest, 5000), $this->key(), $note,
        );
    }

    private function receiveDollars(User $person): void
    {
        [$note, $lowest, $highest] = self::INCOME_IN_DOLLARS[array_rand(self::INCOME_IN_DOLLARS)];

        $this->wallet->transfer(
            $person, $this->maya, Currency::USD, mt_rand($lowest, $highest).'.00', $this->key(), $note,
        );
    }

    private function payRupiah(User $person): void
    {
        [$note, $lowest, $highest] = self::SPENDING[array_rand(self::SPENDING)];

        $this->pay($person, Currency::IDR, $this->amount($lowest, $highest, 1000), $note);
    }

    private function payDollars(User $person): void
    {
        [$note, $lowest, $highest] = self::SPENDING_IN_DOLLARS[array_rand(self::SPENDING_IN_DOLLARS)];

        $this->pay($person, Currency::USD, mt_rand($lowest, $highest).'.50', $note);
    }

    /**
     * The newest lines are the first thing someone sees, so these are chosen and not random.
     */
    private function paymentsOfToday(): void
    {
        [$ayu, $bagas, $citra] = array_map(
            fn (string $name) => $this->others->firstWhere('name', $name),
            ['Ayu Lestari', 'Bagas Pratama', 'Citra Wulandari'],
        );

        $this->minutesAgo(50, fn () => $this->pay($bagas, Currency::IDR, '48000', 'Coffee'));
        $this->minutesAgo(35, fn () => $this->wallet->transfer(
            $citra, $this->maya, Currency::IDR, '350000', $this->key(), 'Photos',
        ));
        $this->minutesAgo(20, fn () => $this->pay($ayu, Currency::IDR, '185000', 'Dinner'));
    }

    private function pay(User $person, Currency $currency, string $amount, ?string $note): void
    {
        if ($this->canSpend($currency, $amount)) {
            $this->wallet->transfer($this->maya, $person, $currency, $amount, $this->key(), $note);
        }
    }

    private function canSpend(Currency $currency, string $amount): bool
    {
        $balance = $this->maya->pockets()->where('currency', $currency)->value('balance') ?? '0';

        return bccomp($balance, $amount, 2) >= 0;
    }

    /**
     * The first people on the list come back more often, like friends do.
     */
    private function someone(): User
    {
        $last = $this->others->count() - 1;

        return $this->others[$last - min(mt_rand(0, $last), mt_rand(0, $last))];
    }

    private function amount(int $lowest, int $highest, int $step): string
    {
        return (string) (mt_rand(intdiv($lowest, $step), intdiv($highest, $step)) * $step);
    }

    private function chance(int $percent): bool
    {
        return mt_rand(1, 100) <= $percent;
    }

    private function key(): string
    {
        return (string) Str::uuid();
    }

    private function at(int $day, int $hour, Closure $payment): void
    {
        $this->travelTo($this->firstDay->copy()->addDays($day)->setTime($hour, mt_rand(0, 59)), $payment);
    }

    private function minutesAgo(int $minutes, Closure $payment): void
    {
        $this->travelTo(now()->subMinutes($minutes), $payment);
    }

    private function travelTo(Carbon $moment, Closure $payment): void
    {
        Carbon::setTestNow($moment->copy()->utc());

        try {
            $payment();
        } finally {
            Carbon::setTestNow();
        }
    }
}
