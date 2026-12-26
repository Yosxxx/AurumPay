<?php

namespace Database\Seeders;

use App\Models\Recipient;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Invented people, all with the same password and PIN. The logins are listed in database/DEMO-ACCOUNTS.txt.
 */
class PeopleSeeder extends Seeder
{
    /** The account to log in with: maya.putri@example.com */
    public const MAIN = 'Maya Putri';

    public const PASSWORD = 'password';

    public const PIN = '123456';

    public const LANDLORD = 'Indra Setiawan';

    /** Maya saved these people. The last one is the most recent. */
    private const SAVED = [
        'Lia Anggraini', self::LANDLORD, 'Hana Kusuma', 'Gita Permata', 'Fajar Hidayat',
        'Eka Nugroho', 'Dimas Saputra', 'Citra Wulandari', 'Bagas Pratama', 'Ayu Lestari',
    ];

    private const NOT_SAVED = ['Nadia Rahma', 'Rizky Ramadhan'];

    private string $password;

    private string $pin;

    public function run(): void
    {
        // Hashing is slow on purpose, so it happens once and not for every person.
        $this->password = Hash::make(self::PASSWORD);
        $this->pin = Hash::make(self::PIN);

        $maya = $this->createPerson(self::MAIN);

        foreach (self::SAVED as $name) {
            Recipient::create([
                'user_id' => $maya->id,
                'recipient_account_number' => $this->createPerson($name)->account_number,
                'recipient_name' => $name,
            ]);
        }

        foreach (self::NOT_SAVED as $name) {
            $this->createPerson($name);
        }
    }

    public static function emailOf(string $name): string
    {
        return Str::slug($name, '.').'@example.com';
    }

    private function createPerson(string $name): User
    {
        $person = User::create([
            'name' => $name,
            'email' => self::emailOf($name),
            'password' => $this->password,
            'pin' => $this->pin,
        ]);

        $person->forceFill(['created_at' => now()->subDays(PaymentHistorySeeder::DAYS + 1)])->save();

        return $person;
    }
}
