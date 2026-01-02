<?php

namespace App\Http\Controllers\Triage;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use App\Models\Vital;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $waitingPatients = Visit::whereIn('status', ['pending', 'in_progress'])
            ->whereDoesntHave('vitals')
            ->count();

        $todayVitals = Vital::whereDate('created_at', today())->count();

        $completedToday = Visit::whereIn('status', ['pending', 'in_progress'])
            ->whereHas('vitals')
            ->count();

        $recentVitals = Vital::with(['patient', 'visit', 'recorder'])
            ->latest()
            ->take(5)
            ->get();

        return view('triage.dashboard', compact(
            'waitingPatients',
            'todayVitals',
            'completedToday',
            'recentVitals'
        ));
    }
}
