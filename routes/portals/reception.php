<?php

use App\Http\Controllers\ReceptionController;
use App\Http\Controllers\Reception\DashboardController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'role:receptionist'])->prefix('reception')->name('reception.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('patients')->group(function () {
        Route::get('/', [ReceptionController::class, 'index'])->name('patients.index');
        Route::get('/create', [ReceptionController::class, 'create'])->name('patients.create');
        Route::post('/', [ReceptionController::class, 'store'])->name('patients.store');
        Route::get('/{patient}', [ReceptionController::class, 'show'])->name('patients.show');
        Route::get('/{patient}/visit/create', [ReceptionController::class, 'createVisit'])->name('visit.create');
        Route::post('/{patient}/visit', [ReceptionController::class, 'storeVisit'])->name('visit.store');
    });

    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
});
