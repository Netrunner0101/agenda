<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientPortalController;

// ─── CLIENT PORTAL (no auth required) ───────────────────────────────
Route::prefix('portal')->name('portal.')->group(function () {
    Route::get('/',         [ClientPortalController::class, 'index'])->name('index');
    Route::get('/rdv/{id}', [ClientPortalController::class, 'showRdv'])->name('rdv');
    Route::get('/notes',    [ClientPortalController::class, 'allNotes'])->name('notes');
    Route::post('/note',    [ClientPortalController::class, 'storeNote'])->name('note.store');
});
