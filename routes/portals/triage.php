<?php

use App\Http\Controllers\TriageController;
use App\Http\Controllers\Triage\DashboardController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DoctorController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'role:nurse'])->prefix('triage')->name('triage.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/queue', [TriageController::class, 'index'])->name('queue.index');
    Route::get('/patient/{patient}', [TriageController::class, 'show'])->name('patient.show');
    Route::get('/patient/{patient}/record', [TriageController::class, 'create'])->name('patient.record');
    Route::post('/patient/{patient}/record', [TriageController::class, 'store'])->name('patient.store');

    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
});
