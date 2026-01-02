<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Visit;
use App\Models\Vital;
use Illuminate\Http\Request;

class TriageController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);

        // Get patients with pending or in-progress visits that don't have vitals yet
        $patientsWaiting = Visit::with('patient')
            ->whereIn('status', ['pending', 'in_progress'])
            ->whereDoesntHave('vitals')
            ->latest('visit_date')
            ->paginate($perPage)
            ->withQueryString();

        return view('triage.index', compact('patientsWaiting'));
    }

    public function create(Patient $patient)
    {
        // Get the latest visit for this patient if any
        $visit = $patient->visits()->latest('visit_date')->first();

        return view('triage.create', compact('patient', 'visit'));
    }

    public function store(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'visit_id' => 'nullable|exists:visits,id',
            'blood_pressure_systolic' => 'nullable|integer|min:0|max:300',
            'blood_pressure_diastolic' => 'nullable|integer|min:0|max:200',
            'heart_rate' => 'nullable|integer|min:0|max:300',
            'temperature' => 'nullable|numeric|min:30|max:45',
            'respiratory_rate' => 'nullable|integer|min:0|max:100',
            'oxygen_saturation' => 'nullable|integer|min:0|max:100',
            'weight' => 'nullable|numeric|min:0|max:500',
            'height' => 'nullable|numeric|min:0|max:300',
            'notes' => 'nullable|string|max:1000',
        ]);

        $vital = Vital::create([
            'patient_id' => $patient->id,
            'visit_id' => $validated['visit_id'] ?? null,
            'recorded_by' => auth()->id(),
            'blood_pressure_systolic' => $validated['blood_pressure_systolic'] ?? null,
            'blood_pressure_diastolic' => $validated['blood_pressure_diastolic'] ?? null,
            'heart_rate' => $validated['heart_rate'] ?? null,
            'temperature' => $validated['temperature'] ?? null,
            'respiratory_rate' => $validated['respiratory_rate'] ?? null,
            'oxygen_saturation' => $validated['oxygen_saturation'] ?? null,
            'weight' => $validated['weight'] ?? null,
            'height' => $validated['height'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('triage.show', $patient)
            ->with('success', 'Vitals recorded successfully!');
    }

    public function show(Patient $patient)
    {
        $vitals = $patient->vitals()
            ->with('recorder')
            ->latest()
            ->paginate(10);

        return view('triage.show', compact('patient', 'vitals'));
    }
}
