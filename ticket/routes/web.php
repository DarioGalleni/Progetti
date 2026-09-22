<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\ScreeningController;
use App\Http\Controllers\ReservationController;

// ─── Pubblica ────────────────────────────────────────────────────────────────
Route::get('/', [FilmController::class, 'home'])->name('home');
Route::get('/films/{film}', [FilmController::class, 'show'])->name('films.show');
Route::get('/screenings/{screening}', [ScreeningController::class, 'show'])->name('screenings.show');
Route::post('/screenings/{screening}/reserve', [ReservationController::class, 'store'])->name('reservations.store');
Route::get('/reservations/{reservation}/confirm', [ReservationController::class, 'confirm'])->name('reservations.confirm');

// ─── Admin ───────────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {

    // Film CRUD
    Route::get('/films', [FilmController::class, 'index'])->name('films.index');
    Route::get('/films/create', [FilmController::class, 'create'])->name('films.create');
    Route::post('/films', [FilmController::class, 'store'])->name('films.store');
    Route::get('/films/{film}/edit', [FilmController::class, 'edit'])->name('films.edit');
    Route::put('/films/{film}', [FilmController::class, 'update'])->name('films.update');
    Route::delete('/films/{film}', [FilmController::class, 'destroy'])->name('films.destroy');

    // Screenings Admin
    Route::get('/screenings', [ScreeningController::class, 'adminIndex'])->name('screenings.index');
    Route::get('/screenings/create', [ScreeningController::class, 'adminCreate'])->name('screenings.create');
    Route::post('/screenings', [ScreeningController::class, 'adminStore'])->name('screenings.store');
    Route::delete('/screenings/{screening}', [ScreeningController::class, 'adminDestroy'])->name('screenings.destroy');
});
