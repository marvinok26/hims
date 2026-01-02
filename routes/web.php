<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        return match ($user->role) {
            'receptionist' => redirect()->route('reception.dashboard'),
            'nurse' => redirect()->route('triage.dashboard'),
            'doctor' => redirect()->route('doctors.dashboard'),
            'pharmacist' => redirect()->route('pharmacy.dashboard'),
            'lab_tech' => redirect()->route('laboratory.dashboard'),
            default => redirect()->route('dashboard'),
        };
    }
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();
        return match ($user->role) {
            'receptionist' => redirect()->route('reception.dashboard'),
            'nurse' => redirect()->route('triage.dashboard'),
            'doctor' => redirect()->route('doctors.dashboard'),
            'pharmacist' => redirect()->route('pharmacy.dashboard'),
            'lab_tech' => redirect()->route('laboratory.dashboard'),
            default => view('dashboard'),
        };
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

/**
 * PORTAL ROUTES
 *
 * Each portal has its own dedicated route file in /routes/portals/
 * This ensures clean separation of concerns and makes it easier to manage
 * each portal's functionality independently.
 *
 * DO NOT add feature/module routes here. This file should only contain basic and guest routes.
 * Authentication routes are in /routes/auth.php
 * All authenticated feature routes should be in portal-specific files.
 */
require __DIR__.'/portals/reception.php';
require __DIR__.'/portals/triage.php';
require __DIR__.'/portals/doctors.php';
require __DIR__.'/portals/pharmacy.php';
require __DIR__.'/portals/laboratory.php';