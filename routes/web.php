<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\DvdVideoController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\TimerController;
use App\Http\Controllers\TodayController;
use App\Http\Controllers\WorkoutSessionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Öffentlich: Rechtliches
|--------------------------------------------------------------------------
*/
Route::view('impressum', 'legal.imprint')->name('legal.imprint');
Route::view('datenschutz', 'legal.privacy')->name('legal.privacy');

/*
|--------------------------------------------------------------------------
| Gäste: Anmelden & Passwort zurücksetzen
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('anmelden', [LoginController::class, 'create'])->name('login');
    Route::post('anmelden', [LoginController::class, 'store'])->name('login.store');

    Route::get('passwort-vergessen', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('passwort-vergessen', [PasswordResetLinkController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('password.email');
    Route::get('passwort-vergessen/gesendet', [PasswordResetLinkController::class, 'sent'])->name('password.sent');

    Route::get('passwort-zuruecksetzen/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('passwort-zuruecksetzen', [NewPasswordController::class, 'store'])->name('password.store');
});

/*
|--------------------------------------------------------------------------
| Angemeldet: App
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('abmelden', [LoginController::class, 'destroy'])->name('logout');

    // Konto & Passwort ändern
    Route::get('konto', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('konto/passwort', [AccountController::class, 'updatePassword'])
        ->middleware('throttle:6,1')
        ->name('account.password');

    // Heute (Coach)
    Route::get('/', TodayController::class)->name('today');

    // Timer & Sessions
    Route::get('timer', [TimerController::class, 'show'])->name('timer');
    Route::post('sessions', [WorkoutSessionController::class, 'store'])->name('sessions.store');
    Route::middleware('can:update,workout')->group(function () {
        Route::post('sessions/{workout}/pause', [WorkoutSessionController::class, 'pause'])->name('sessions.pause');
        Route::post('sessions/{workout}/fortsetzen', [WorkoutSessionController::class, 'resume'])->name('sessions.resume');
        Route::post('sessions/{workout}/beenden', [WorkoutSessionController::class, 'finish'])->name('sessions.finish');
        Route::patch('sessions/{workout}/stimmung', [WorkoutSessionController::class, 'mood'])->name('sessions.mood');
        Route::delete('sessions/{workout}', [WorkoutSessionController::class, 'destroy'])->name('sessions.destroy');
    });
    Route::get('sessions/{workout}/geschafft', [WorkoutSessionController::class, 'show'])
        ->middleware('can:view,workout')
        ->name('sessions.show');

    // DVD-Katalog
    Route::get('dvds', [DvdVideoController::class, 'index'])->name('dvds.index');
    Route::get('dvds/neu', [DvdVideoController::class, 'create'])->name('dvds.create');
    Route::post('dvds', [DvdVideoController::class, 'store'])->name('dvds.store');
    Route::get('dvds/{video}/bearbeiten', [DvdVideoController::class, 'edit'])
        ->middleware('can:update,video')->name('dvds.edit');
    Route::put('dvds/{video}', [DvdVideoController::class, 'update'])
        ->middleware('can:update,video')->name('dvds.update');
    Route::delete('dvds/{video}', [DvdVideoController::class, 'destroy'])
        ->middleware('can:delete,video')->name('dvds.destroy');

    // Fortschritt & Belohnungen
    Route::get('fortschritt', [ProgressController::class, 'index'])->name('progress');
    Route::get('belohnungen/neu', [RewardController::class, 'create'])->name('rewards.create');
    Route::post('belohnungen', [RewardController::class, 'store'])->name('rewards.store');
    Route::get('belohnungen/{reward}/bearbeiten', [RewardController::class, 'edit'])
        ->middleware('can:update,reward')->name('rewards.edit');
    Route::put('belohnungen/{reward}', [RewardController::class, 'update'])
        ->middleware('can:update,reward')->name('rewards.update');
    Route::delete('belohnungen/{reward}', [RewardController::class, 'destroy'])
        ->middleware('can:delete,reward')->name('rewards.destroy');
    Route::post('belohnungen/{reward}/einloesen', [RewardController::class, 'redeem'])
        ->middleware('can:redeem,reward')->name('rewards.redeem');
});
