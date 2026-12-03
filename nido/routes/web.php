<?php

use App\Http\Controllers\BambinoController;
use App\Http\Controllers\FamigliaAuthController;
use App\Http\Controllers\FamigliaPortalController;
use App\Http\Controllers\PagamentoController;
use App\Http\Controllers\PastoController;
use App\Http\Controllers\PresenzaController;
use App\Http\Controllers\SonnoController;
use Illuminate\Support\Facades\Route;

// Area Amministrazione
Route::get('/', [BambinoController::class, 'dashboard'])->name('dashboard');

Route::get('/assenze', [PresenzaController::class, 'index'])->name('presenze.index');
Route::post('/assenze/{bambino}/oggi', [PresenzaController::class, 'updateToday'])->name('presenze.update-today');
Route::post('/assenze/chiusure', [PresenzaController::class, 'storeChiusura'])->name('presenze.chiusure.store');
Route::delete('/assenze/chiusure/{giornoChiusura}', [PresenzaController::class, 'destroyChiusura'])->name('presenze.chiusure.destroy');

Route::get('/cibo', [PastoController::class, 'index'])->name('cibo.index');
Route::post('/cibo/oggi', [PastoController::class, 'updateToday'])->name('cibo.update-today');

Route::get('/sonno', [SonnoController::class, 'index'])->name('sonno.index');
Route::post('/sonno/{bambino}/oggi', [SonnoController::class, 'updateToday'])->name('sonno.update-today');

Route::get('/pagamenti', [PagamentoController::class, 'index'])->name('pagamenti.index');
Route::post('/pagamenti/{bambino}', [PagamentoController::class, 'storeOrUpdate'])->name('pagamenti.store-or-update');
Route::delete('/pagamenti/{pagamento}', [PagamentoController::class, 'destroy'])->name('pagamenti.destroy');
Route::post('/pagamenti/{pagamento}/toggle-ricevuta', [PagamentoController::class, 'toggleRicevuta'])->name('pagamenti.toggle-ricevuta');
Route::get('/pagamenti/{pagamento}/ricevuta', [PagamentoController::class, 'ricevuta'])->name('pagamenti.ricevuta');

Route::patch('/bambini/{bambino}/retta', [BambinoController::class, 'updateRetta'])->name('bambini.update-retta');

Route::resource('bambini', BambinoController::class)->parameters([
    'bambini' => 'bambino',
]);

// Area Famiglie (Portale Genitori Mobile-First - senza Fortify)
Route::prefix('famiglia')->name('famiglia.')->group(function (): void {
    Route::get('/accesso', [FamigliaAuthController::class, 'showLogin'])->name('login');
    Route::post('/accesso', [FamigliaAuthController::class, 'login'])->middleware('throttle:15,1')->name('login.submit');

    Route::get('/primo-accesso', [FamigliaAuthController::class, 'showPrimoAccesso'])->name('primo-accesso');
    Route::post('/primo-accesso', [FamigliaAuthController::class, 'storePrimoAccesso'])->middleware('throttle:10,1')->name('primo-accesso.submit');

    Route::get('/recupera-password', [FamigliaAuthController::class, 'showRecuperoPassword'])->name('recupero');
    Route::post('/recupera-password/cerca', [FamigliaAuthController::class, 'cercaPerRecupero'])->middleware('throttle:15,1')->name('recupero.cerca');
    Route::post('/recupera-password/reset', [FamigliaAuthController::class, 'resetPassword'])->middleware('throttle:10,1')->name('recupero.reset');

    Route::middleware('famiglia.auth')->group(function (): void {
        Route::get('/', [FamigliaPortalController::class, 'home'])->name('home');
        Route::get('/storico', [FamigliaPortalController::class, 'storico'])->name('storico');
        Route::get('/ricevute', [FamigliaPortalController::class, 'ricevute'])->name('ricevute');
        Route::get('/ricevute/{pagamento}', [FamigliaPortalController::class, 'mostraRicevuta'])->name('ricevute.show');
        Route::get('/profilo', [FamigliaPortalController::class, 'profilo'])->name('profilo');
        Route::post('/esci', [FamigliaAuthController::class, 'logout'])->name('logout');
    });
});
