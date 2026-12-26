<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipient extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'recipient_account_number',
        'recipient_name',
    ];

    /**
     * What the page script needs to know about a saved person.
     *
     * @return array{account: string, name: string}
     */
    public function forScript(): array
    {
        return [
            'account' => $this->recipient_account_number,
            'name' => $this->recipient_name,
        ];
    }
}
