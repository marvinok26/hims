<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\Prescription;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMedicines = Medicine::where('is_active', true)->count();
        $lowStockCount = Medicine::where('is_active', true)
            ->whereColumn('stock_quantity', '<=', 'reorder_level')
            ->where('stock_quantity', '>', 0)
            ->count();
        $outOfStockCount = Medicine::where('is_active', true)
            ->where('stock_quantity', '<=', 0)
            ->count();
        $pendingPrescriptionsCount = Prescription::where('status', 'pending')->count();

        $lowStockMedicines = Medicine::where('is_active', true)
            ->whereColumn('stock_quantity', '<=', 'reorder_level')
            ->where('stock_quantity', '>', 0)
            ->orderBy('stock_quantity', 'asc')
            ->take(5)
            ->get();

        $nearExpiryMedicines = Medicine::where('is_active', true)
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '>', now())
            ->whereDate('expiry_date', '<=', now()->addMonths(3))
            ->orderBy('expiry_date', 'asc')
            ->take(5)
            ->get();

        $recentPrescriptions = Prescription::with(['patient', 'prescriber', 'medicine'])
            ->latest()
            ->take(5)
            ->get();

        return view('pharmacy.dashboard', compact(
            'totalMedicines',
            'lowStockCount',
            'outOfStockCount',
            'pendingPrescriptionsCount',
            'lowStockMedicines',
            'nearExpiryMedicines',
            'recentPrescriptions'
        ));
    }
}
