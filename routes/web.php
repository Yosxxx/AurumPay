<?php

use App\Http\Controllers\AppearanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\ConversionController;
use App\Http\Controllers\DeleteAccountController;
use App\Http\Controllers\FundsController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PocketController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecipientController;
use App\Http\Controllers\TransferController;
use Illuminate\Support\Facades\Route;

// For everyone

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard.overview')
        : view('pages.welcome');
})->name('home');

// The service worker keeps a copy of this page for when there is no internet.
Route::view('/offline', 'errors.offline')->name('offline');

// For visitors who are not logged in

Route::middleware('guest')->prefix('auth')->group(function () {
    Route::view('/login', 'pages.auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::view('/signup', 'pages.auth.signup')->name('signup');
    Route::post('/signup', [AuthController::class, 'register'])->name('signup.post')
        ->middleware('throttle:10,1');
});

// For people who are logged in

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware('auth')->prefix('dashboard')->group(function () {
    Route::get('/', HomeController::class)->name('dashboard.overview');
    Route::view('/more', 'pages.more')->name('dashboard.more');

    // Money
    Route::get('/add', [FundsController::class, 'add'])->name('funds.add');
    Route::get('/withdraw', [FundsController::class, 'withdraw'])->name('funds.withdraw');
    Route::post('/funds', [FundsController::class, 'store'])->name('funds.update');

    Route::get('/transfer', [TransferController::class, 'create'])->name('transfer.view');
    Route::post('/transfer', [TransferController::class, 'store'])->name('transfer.post');
    Route::view('/qrscan', 'pages.money.scan')->name('dashboard.qrscan');

    Route::get('/convert', [ConversionController::class, 'create'])->name('convert.view');
    Route::post('/convert', [ConversionController::class, 'store'])->name('convert.post');

    Route::get('/activity', [HistoryController::class, 'index'])->name('activity.index');
    Route::get('/activity/{transaction}', [HistoryController::class, 'show'])->name('activity.show');

    // Pockets
    Route::get('/pockets', [PocketController::class, 'index'])->name('pockets.index');
    Route::get('/pockets/open', [PocketController::class, 'create'])->name('pockets.create');
    Route::post('/pockets', [PocketController::class, 'store'])->name('pockets.store');

    // Card
    Route::view('/card', 'pages.card.show')->name('dashboard.card');
    Route::view('/card/style', 'pages.card.style')->name('card.style');
    Route::post('/card/style', [CardController::class, 'update'])->name('card.update');
    Route::get('/card/ready', [CardController::class, 'ready'])->name('card.ready');

    // Saved people
    Route::get('/recipients', [RecipientController::class, 'index'])->name('recipients.index');
    Route::view('/recipients/new', 'pages.people.create')->name('recipients.create');

    // Both tell whether an account exists, so both share one limit.
    Route::middleware('throttle:10,1,recipients')->group(function () {
        Route::post('/recipients', [RecipientController::class, 'store'])->name('recipients.store');
        Route::post('/recipients/verify', [RecipientController::class, 'verify'])->name('recipients.verify');
    });

    // Account and settings
    Route::view('/profile', 'pages.account.profile')->name('profile.view');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update')
        ->middleware('throttle:10,1');

    Route::view('/profile/delete', 'pages.account.delete')->name('account.delete');
    Route::post('/profile/delete', DeleteAccountController::class)->name('account.destroy')
        ->middleware('throttle:5,1');

    Route::view('/appearance', 'pages.account.appearance')->name('appearance.view');
    Route::post('/appearance', [AppearanceController::class, 'update'])->name('appearance.update');
});

// Unknown addresses go through the web middleware too, so the 404 page knows who is logged in.
Route::fallback(fn () => abort(404));
