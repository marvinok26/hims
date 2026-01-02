<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\Prescription;
use App\Models\Medicine;
use App\Models\MedicineAuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrescriptionController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $status = $request->input('status');

        $query = Prescription::with(['patient', 'prescriber', 'medicine']);

        if ($status) {
            $query->where('status', $status);
        }

        $prescriptions = $query->latest()->paginate($perPage)->withQueryString();

        return view('pharmacy.prescriptions.index', compact('prescriptions'));
    }

    public function pending()
    {
        $prescriptions = Prescription::with(['patient', 'visit', 'prescriber', 'medicine'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(25);

        return view('pharmacy.prescriptions.pending', compact('prescriptions'));
    }

    public function show(Prescription $prescription)
    {
        $prescription->load(['patient', 'visit', 'consultation', 'prescriber', 'dispenser', 'medicine']);
        return view('pharmacy.prescriptions.show', compact('prescription'));
    }

    public function dispense(Request $request, Prescription $prescription)
    {
        $validated = $request->validate([
            'notes' => 'nullable|string',
        ]);

        if ($prescription->status === 'dispensed') {
            return back()->with('error', 'This prescription has already been dispensed.');
        }

        if ($prescription->medicine && $prescription->medicine->stock_quantity < $prescription->quantity_prescribed) {
            return back()->with('error', 'Insufficient stock. Available: ' . $prescription->medicine->stock_quantity);
        }

        DB::beginTransaction();
        try {
            $prescription->update([
                'status' => 'dispensed',
                'quantity_dispensed' => $prescription->quantity_prescribed,
                'dispensed_by' => auth()->id(),
                'dispensed_at' => now(),
            ]);

            if ($prescription->medicine) {
                $oldStock = $prescription->medicine->stock_quantity;
                $prescription->medicine->decrement('stock_quantity', $prescription->quantity_prescribed);

                MedicineAuditLog::create([
                    'medicine_id' => $prescription->medicine->id,
                    'user_id' => auth()->id(),
                    'action' => 'dispensed',
                    'old_values' => ['stock_quantity' => $oldStock],
                    'new_values' => ['stock_quantity' => $prescription->medicine->fresh()->stock_quantity],
                    'ip_address' => $request->ip(),
                    'notes' => "Dispensed for prescription #{$prescription->id}. " . ($validated['notes'] ?? ''),
                ]);
            }

            DB::commit();

            return redirect()->route('pharmacy.prescriptions.show', $prescription)
                ->with('success', 'Prescription dispensed successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to dispense prescription. Please try again.');
        }
    }

    public function partialDispense(Request $request, Prescription $prescription)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:' . ($prescription->quantity_prescribed - $prescription->quantity_dispensed),
            'notes' => 'nullable|string',
        ]);

        if ($prescription->medicine && $prescription->medicine->stock_quantity < $validated['quantity']) {
            return back()->with('error', 'Insufficient stock. Available: ' . $prescription->medicine->stock_quantity);
        }

        DB::beginTransaction();
        try {
            $newQuantityDispensed = $prescription->quantity_dispensed + $validated['quantity'];
            $newStatus = $newQuantityDispensed >= $prescription->quantity_prescribed ? 'dispensed' : 'partial';

            $prescription->update([
                'status' => $newStatus,
                'quantity_dispensed' => $newQuantityDispensed,
                'dispensed_by' => auth()->id(),
                'dispensed_at' => now(),
            ]);

            if ($prescription->medicine) {
                $oldStock = $prescription->medicine->stock_quantity;
                $prescription->medicine->decrement('stock_quantity', $validated['quantity']);

                MedicineAuditLog::create([
                    'medicine_id' => $prescription->medicine->id,
                    'user_id' => auth()->id(),
                    'action' => 'partial_dispensed',
                    'old_values' => ['stock_quantity' => $oldStock],
                    'new_values' => ['stock_quantity' => $prescription->medicine->fresh()->stock_quantity],
                    'ip_address' => $request->ip(),
                    'notes' => "Partial dispense ({$validated['quantity']} units) for prescription #{$prescription->id}. " . ($validated['notes'] ?? ''),
                ]);
            }

            DB::commit();

            return redirect()->route('pharmacy.prescriptions.show', $prescription)
                ->with('success', "Partially dispensed {$validated['quantity']} units successfully!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to dispense prescription. Please try again.');
        }
    }
}
