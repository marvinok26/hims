<?php

namespace App\Http\Controllers\Doctors;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use App\Models\Consultation;
use App\Models\LabOrder;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $patientsWaiting = Visit::whereIn('status', ['pending', 'in_progress'])
            ->whereHas('vitals')
            ->whereDoesntHave('consultations')
            ->count();

        $todayConsultations = Consultation::whereDate('created_at', today())
            ->where('doctor_id', auth()->id())
            ->count();

        $pendingLabResults = LabOrder::where('ordered_by', auth()->id())
            ->where('result_reviewed_by_doctor', false)
            ->whereNotNull('results')
            ->count();

        $recentConsultations = Consultation::with(['patient', 'visit'])
            ->where('doctor_id', auth()->id())
            ->latest()
            ->take(5)
            ->get();

        return view('doctors.dashboard', compact(
            'patientsWaiting',
            'todayConsultations',
            'pendingLabResults',
            'recentConsultations'
        ));
    }
}
