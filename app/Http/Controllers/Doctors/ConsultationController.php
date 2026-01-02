<?php

namespace App\Http\Controllers\Doctors;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsultationController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);

        $consultations = Consultation::with(['patient', 'visit', 'doctor'])
            ->where('doctor_id', auth()->id())
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('doctors.consultations.index', compact('consultations'));
    }

    public function create(Visit $visit)
    {
        $visit->load(['patient', 'vitals']);

        if (!$visit->vitals || $visit->vitals->isEmpty()) {
            return redirect()->route('doctors.patients.index')
                ->with('error', 'Patient must have vitals recorded before consultation.');
        }

        if ($visit->consultations()->exists()) {
            return redirect()->route('doctors.consultations.show', $visit->consultations()->latest()->first())
                ->with('info', 'A consultation already exists for this visit.');
        }

        return view('doctors.consultations.create', compact('visit'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'visit_id' => 'required|exists:visits,id',
            'presenting_complaint' => 'nullable|string',
            'history_of_presenting_complaint' => 'nullable|string',
            'past_medical_history' => 'nullable|string',
            'previous_medications' => 'nullable|string',
            'examination_findings' => 'nullable|string',
            'diagnosis' => 'nullable|string',
            'treatment_plan' => 'nullable|string',
            'clinical_notes' => 'nullable|string',
            'decision' => 'nullable|in:pharmacy,laboratory,admission,discharge,refer',
            'decision_notes' => 'nullable|string',
        ]);

        $visit = Visit::findOrFail($validated['visit_id']);

        DB::beginTransaction();
        try {
            $consultation = Consultation::create([
                'patient_id' => $visit->patient_id,
                'visit_id' => $visit->id,
                'doctor_id' => auth()->id(),
                'presenting_complaint' => $validated['presenting_complaint'] ?? null,
                'history_of_presenting_complaint' => $validated['history_of_presenting_complaint'] ?? null,
                'past_medical_history' => $validated['past_medical_history'] ?? null,
                'previous_medications' => $validated['previous_medications'] ?? null,
                'examination_findings' => $validated['examination_findings'] ?? null,
                'diagnosis' => $validated['diagnosis'] ?? null,
                'treatment_plan' => $validated['treatment_plan'] ?? null,
                'clinical_notes' => $validated['clinical_notes'] ?? null,
                'decision' => $validated['decision'] ?? null,
                'decision_notes' => $validated['decision_notes'] ?? null,
            ]);

            DB::commit();

            return redirect()->route('doctors.consultations.show', $consultation)
                ->with('success', 'Consultation recorded successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Failed to record consultation. Please try again.');
        }
    }

    public function show(Consultation $consultation)
    {
        $consultation->load(['patient', 'visit.vitals', 'doctor', 'prescriptions', 'labOrders']);

        return view('doctors.consultations.show', compact('consultation'));
    }

    public function edit(Consultation $consultation)
    {
        if ($consultation->doctor_id !== auth()->id()) {
            abort(403, 'You can only edit your own consultations.');
        }

        $consultation->load(['patient', 'visit.vitals']);

        return view('doctors.consultations.edit', compact('consultation'));
    }

    public function update(Request $request, Consultation $consultation)
    {
        if ($consultation->doctor_id !== auth()->id()) {
            abort(403, 'You can only edit your own consultations.');
        }

        $validated = $request->validate([
            'presenting_complaint' => 'nullable|string',
            'history_of_presenting_complaint' => 'nullable|string',
            'past_medical_history' => 'nullable|string',
            'previous_medications' => 'nullable|string',
            'examination_findings' => 'nullable|string',
            'diagnosis' => 'nullable|string',
            'treatment_plan' => 'nullable|string',
            'clinical_notes' => 'nullable|string',
            'decision' => 'nullable|in:pharmacy,laboratory,admission,discharge,refer',
            'decision_notes' => 'nullable|string',
        ]);

        $consultation->update($validated);

        return redirect()->route('doctors.consultations.show', $consultation)
            ->with('success', 'Consultation updated successfully!');
    }
}
