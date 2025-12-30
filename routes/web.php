<?php

use App\Http\Controllers\ReceptionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('reception.index');
});

Route::prefix('reception')->name('reception.')->group(function () {
    Route::get('/', [ReceptionController::class, 'index'])->name('index');
    Route::get('/create', [ReceptionController::class, 'create'])->name('create');
    Route::post('/', [ReceptionController::class, 'store'])->name('store');
    Route::get('/{patient}', [ReceptionController::class, 'show'])->name('show');
    Route::get('/{patient}/visit/create', [ReceptionController::class, 'createVisit'])->name('visit.create');
    Route::post('/{patient}/visit', [ReceptionController::class, 'storeVisit'])->name('visit.store');
});
