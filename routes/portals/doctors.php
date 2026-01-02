<?php

use App\Http\Controllers\Doctors\DashboardController;
use App\Http\Controllers\Doctors\ConsultationController;
use App\Http\Controllers\Doctors\PatientController;
use App\Http\Controllers\Doctors\PrescriptionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'role:doctor'])->prefix('doctors')->name('doctors.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('patients')->group(function () {
        Route::get('/', [PatientController::class, 'index'])->name('patients.index');
        Route::get('/{patient}', [PatientController::class, 'show'])->name('patients.show');
    });

    Route::prefix('consultations')->group(function () {
        Route::get('/', [ConsultationController::class, 'index'])->name('consultations.index');
        Route::get('/create/{visit}', [ConsultationController::class, 'create'])->name('consultations.create');
        Route::post('/', [ConsultationController::class, 'store'])->name('consultations.store');
        Route::get('/{consultation}', [ConsultationController::class, 'show'])->name('consultations.show');
        Route::get('/{consultation}/edit', [ConsultationController::class, 'edit'])->name('consultations.edit');
        Route::patch('/{consultation}', [ConsultationController::class, 'update'])->name('consultations.update');
    });

    Route::prefix('prescriptions')->group(function () {
        Route::get('/create/{consultation}', [PrescriptionController::class, 'create'])->name('prescriptions.create');
        Route::post('/', [PrescriptionController::class, 'store'])->name('prescriptions.store');
        Route::get('/search-medicines', [PrescriptionController::class, 'searchMedicines'])->name('prescriptions.search-medicines');
    });
});
