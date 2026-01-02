<?php

use App\Http\Controllers\Laboratory\DashboardController;
use App\Http\Controllers\Laboratory\LabTestController;
use App\Http\Controllers\Laboratory\SampleController;
use App\Http\Controllers\Laboratory\ResultController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:lab_technician'])->group(function () {
    // Dashboard
    Route::get('/laboratory/dashboard', [DashboardController::class, 'index'])->name('laboratory.dashboard');

    // Test Catalog Management
    Route::prefix('laboratory/tests')->name('laboratory.tests.')->group(function () {
        Route::get('/', [LabTestController::class, 'index'])->name('index');
        Route::get('/create', [LabTestController::class, 'create'])->name('create');
        Route::post('/', [LabTestController::class, 'store'])->name('store');
        Route::get('/{labTest}', [LabTestController::class, 'show'])->name('show');
        Route::get('/{labTest}/edit', [LabTestController::class, 'edit'])->name('edit');
        Route::put('/{labTest}', [LabTestController::class, 'update'])->name('update');
        Route::delete('/{labTest}', [LabTestController::class, 'destroy'])->name('destroy');
        Route::post('/{labTest}/restore', [LabTestController::class, 'restore'])->name('restore');
        Route::get('/{labTest}/audit-logs', [LabTestController::class, 'auditLogs'])->name('audit-logs');
    });

    // Sample Collection
    Route::prefix('laboratory/samples')->name('laboratory.samples.')->group(function () {
        Route::get('/', [SampleController::class, 'index'])->name('index');
        Route::get('/{labOrder}', [SampleController::class, 'show'])->name('show');
        Route::post('/{labOrder}/collect', [SampleController::class, 'collect'])->name('collect');
        Route::post('/{labOrder}/process', [SampleController::class, 'process'])->name('process');
    });

    // Result Entry
    Route::prefix('laboratory/results')->name('laboratory.results.')->group(function () {
        Route::get('/', [ResultController::class, 'index'])->name('index');
        Route::get('/{labOrder}', [ResultController::class, 'show'])->name('show');
        Route::get('/{labOrder}/enter', [ResultController::class, 'enter'])->name('enter');
        Route::post('/{labOrder}/save', [ResultController::class, 'save'])->name('save');
        Route::post('/{labOrder}/complete', [ResultController::class, 'complete'])->name('complete');
    });
});
