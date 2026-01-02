<?php

namespace App\Http\Controllers\Reception;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPatients = Patient::count();
        $todayVisits = Visit::whereDate('visit_date', today())->count();
        $pendingVisits = Visit::whereIn('status', ['pending', 'in_progress'])->count();

        $recentVisits = Visit::with('patient')
            ->latest('visit_date')
            ->take(5)
            ->get();

        return view('reception.dashboard', compact(
            'totalPatients',
            'todayVisits',
            'pendingVisits',
            'recentVisits'
        ));
    }
}
