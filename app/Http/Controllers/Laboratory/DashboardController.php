<?php

namespace App\Http\Controllers\Laboratory;

use App\Http\Controllers\Controller;
use App\Models\LabTest;
use App\Models\LabOrder;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalTests = LabTest::where('is_active', true)->count();
        $pendingSamplesCount = LabOrder::where('sample_status', 'ordered')->count();
        $processingSamplesCount = LabOrder::whereIn('sample_status', ['collected', 'processing'])->count();
        $resultsReadyCount = LabOrder::where('sample_status', 'ready')->count();

        $pendingSamples = LabOrder::with(['patient', 'visit', 'consultation', 'labTest'])
            ->where('sample_status', 'ordered')
            ->orderBy('created_at', 'asc')
            ->take(10)
            ->get();

        $processingSamples = LabOrder::with(['patient', 'visit', 'consultation', 'labTest'])
            ->whereIn('sample_status', ['collected', 'processing'])
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();

        $recentResults = LabOrder::with(['patient', 'visit', 'consultation', 'labTest'])
            ->where('sample_status', 'ready')
            ->latest()
            ->take(5)
            ->get();

        return view('laboratory.dashboard', compact(
            'totalTests',
            'pendingSamplesCount',
            'processingSamplesCount',
            'resultsReadyCount',
            'pendingSamples',
            'processingSamples',
            'recentResults'
        ));
    }
}
