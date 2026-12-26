<?php

namespace App\Http\Controllers;

use App\Models\Recipient;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    private const RECENT_PAYMENTS = 7;

    private const RECENT_PEOPLE = 4;

    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $currency = $this->queryPocket($request);

        $recentPayments = Transaction::withDetails()
            ->where('user_id', $user->id)
            ->where('currency', $currency)
            ->latest('id')
            ->take(self::RECENT_PAYMENTS)
            ->get();

        $recentPeople = Recipient::where('user_id', $user->id)
            ->latest('id')
            ->take(self::RECENT_PEOPLE)
            ->get();

        return view('pages.home', [
            'pocket' => $user->pocket($currency),
            'recent' => $recentPayments,
            'people' => $recentPeople,
        ]);
    }
}
