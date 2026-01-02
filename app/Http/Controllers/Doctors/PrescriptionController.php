<?php

namespace App\Http\Controllers\Doctors;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Medicine;
use App\Models\Prescription;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function create(Consultation $consultation)
    {
        if ($consultation->doctor_id !== auth()->id()) {
            abort(403, 'You can only prescribe for your own consultations.');
        }

        $consultation->load(['patient', 'visit']);
        $medicines = Medicine::where('is_active', true)->orderBy('name')->get();

        return view('doctors.prescriptions.create', compact('consultation', 'medicines'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'consultation_id' => 'required|exists:consultations,id',
            'medicine_id' => 'nullable|exists:medicines,id',
            'medicine_name' => 'required|string|max:255',
            'dosage' => 'required|string|max:255',
            'frequency' => 'required|string|max:255',
            'duration' => 'required|string|max:255',
            'quantity_prescribed' => 'required|integer|min:1',
            'instructions' => 'nullable|string',
        ]);

        $consultation = Consultation::findOrFail($validated['consultation_id']);

        if ($consultation->doctor_id !== auth()->id()) {
            abort(403, 'You can only prescribe for your own consultations.');
        }

        Prescription::create([
            'patient_id' => $consultation->patient_id,
            'visit_id' => $consultation->visit_id,
            'consultation_id' => $consultation->id,
            'medicine_id' => $validated['medicine_id'],
            'medicine_name' => $validated['medicine_name'],
            'dosage' => $validated['dosage'],
            'frequency' => $validated['frequency'],
            'duration' => $validated['duration'],
            'quantity_prescribed' => $validated['quantity_prescribed'],
            'quantity_dispensed' => 0,
            'instructions' => $validated['instructions'],
            'prescribed_by' => auth()->id(),
            'status' => 'pending',
        ]);

        return redirect()->route('doctors.consultations.show', $consultation)
            ->with('success', 'Prescription added successfully!');
    }

    public function searchMedicines(Request $request)
    {
        $query = $request->input('query');

        $medicines = Medicine::where('is_active', true)
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('generic_name', 'like', "%{$query}%")
                    ->orWhere('medicine_code', 'like', "%{$query}%");
            })
            ->with(['audit_logs' => function ($q) {
                $q->latest()->limit(1);
            }])
            ->limit(10)
            ->get()
            ->map(function ($medicine) {
                return [
                    'id' => $medicine->id,
                    'name' => $medicine->name,
                    'generic_name' => $medicine->generic_name,
                    'medicine_code' => $medicine->medicine_code,
                    'stock_quantity' => $medicine->stock_quantity,
                    'unit_of_measure' => $medicine->unit_of_measure,
                    'unit_price' => $medicine->unit_price,
                    'dosage_form' => $medicine->dosage_form,
                    'strength' => $medicine->strength,
                    'is_in_stock' => $medicine->isInStock(),
                    'is_low_stock' => $medicine->isLowStock(),
                    'is_out_of_stock' => $medicine->isOutOfStock(),
                ];
            });

        return response()->json($medicines);
    }
}
