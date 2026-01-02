<?php

use App\Http\Controllers\Pharmacy\DashboardController;
use App\Http\Controllers\Pharmacy\MedicineController;
use App\Http\Controllers\Pharmacy\PrescriptionController;
use App\Http\Controllers\Pharmacy\StockController;
use App\Http\Controllers\Pharmacy\AuditLogController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'role:pharmacist'])->prefix('pharmacy')->name('pharmacy.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Medicine Management
    Route::prefix('medicines')->name('medicines.')->group(function () {
        Route::get('/', [MedicineController::class, 'index'])->name('index');
        Route::get('/create', [MedicineController::class, 'create'])->name('create');
        Route::post('/', [MedicineController::class, 'store'])->name('store');
        Route::get('/{medicine}', [MedicineController::class, 'show'])->name('show');
        Route::get('/{medicine}/edit', [MedicineController::class, 'edit'])->name('edit');
        Route::patch('/{medicine}', [MedicineController::class, 'update'])->name('update');
        Route::delete('/{medicine}', [MedicineController::class, 'destroy'])->name('destroy');
        Route::get('/{medicine}/audit-logs', [MedicineController::class, 'auditLogs'])->name('audit-logs');
    });

    // Stock Management
    Route::prefix('stock')->name('stock.')->group(function () {
        Route::get('/', [StockController::class, 'index'])->name('index');
        Route::get('/low-stock', [StockController::class, 'lowStock'])->name('low-stock');
        Route::get('/expired', [StockController::class, 'expired'])->name('expired');
        Route::get('/near-expiry', [StockController::class, 'nearExpiry'])->name('near-expiry');
        Route::post('/{medicine}/adjust', [StockController::class, 'adjust'])->name('adjust');
    });

    // Prescription Dispensing
    Route::prefix('prescriptions')->name('prescriptions.')->group(function () {
        Route::get('/', [PrescriptionController::class, 'index'])->name('index');
        Route::get('/pending', [PrescriptionController::class, 'pending'])->name('pending');
        Route::get('/{prescription}', [PrescriptionController::class, 'show'])->name('show');
        Route::post('/{prescription}/dispense', [PrescriptionController::class, 'dispense'])->name('dispense');
        Route::post('/{prescription}/partial-dispense', [PrescriptionController::class, 'partialDispense'])->name('partial-dispense');
    });

    // Audit Logs
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
});
