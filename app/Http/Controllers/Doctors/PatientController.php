<?php

namespace App\Http\Controllers\Doctors;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);

        $waitingPatients = Visit::with(['patient', 'vitals'])
            ->whereIn('status', ['pending', 'in_progress'])
            ->whereHas('vitals')
            ->whereDoesntHave('consultations')
            ->latest('visit_date')
            ->paginate($perPage)
            ->withQueryString();

        return view('doctors.patients.index', compact('waitingPatients'));
    }

    public function show(Patient $patient)
    {
        $patient->load([
            'visits' => function ($query) {
                $query->latest('visit_date')->with(['vitals', 'consultations.doctor']);
            },
            'consultations' => function ($query) {
                $query->latest()->take(5)->with('doctor');
            },
            'prescriptions' => function ($query) {
                $query->latest()->take(5)->with('prescriber');
            },
            'labOrders' => function ($query) {
                $query->latest()->take(5)->with('orderer');
            },
        ]);

        return view('doctors.patients.show', compact('patient'));
    }
}
