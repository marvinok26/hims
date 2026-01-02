<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\MedicineAuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MedicineController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search = $request->input('search');
        $category = $request->input('category');
        $status = $request->input('status');

        $query = Medicine::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('generic_name', 'like', "%{$search}%")
                    ->orWhere('medicine_code', 'like', "%{$search}%");
            });
        }

        if ($category) {
            $query->where('category', $category);
        }

        if ($status === 'low_stock') {
            $query->whereColumn('stock_quantity', '<=', 'reorder_level')->where('stock_quantity', '>', 0);
        } elseif ($status === 'out_of_stock') {
            $query->where('stock_quantity', '<=', 0);
        } elseif ($status === 'in_stock') {
            $query->whereColumn('stock_quantity', '>', 'reorder_level');
        }

        $medicines = $query->latest()->paginate($perPage)->withQueryString();
        $categories = Medicine::distinct()->pluck('category');

        return view('pharmacy.medicines.index', compact('medicines', 'categories'));
    }

    public function create()
    {
        $categories = config('hospital.medicine_categories');
        $dosageForms = config('hospital.dosage_forms');
        $unitsOfMeasure = config('hospital.units_of_measure');

        return view('pharmacy.medicines.create', compact('categories', 'dosageForms', 'unitsOfMeasure'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'generic_name' => 'nullable|string|max:255',
            'brand_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string|max:255',
            'manufacturer' => 'nullable|string|max:255',
            'unit_price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'reorder_level' => 'required|integer|min:0',
            'unit_of_measure' => 'required|string|max:50',
            'strength' => 'nullable|string|max:50',
            'dosage_form' => 'nullable|string|max:50',
            'expiry_date' => 'nullable|date|after:today',
            'batch_number' => 'nullable|string|max:100',
            'storage_instructions' => 'nullable|string',
            'requires_prescription' => 'boolean',
        ]);

        DB::beginTransaction();
        try {
            $validated['medicine_code'] = $this->generateMedicineCode();
            $medicine = Medicine::create($validated);

            MedicineAuditLog::create([
                'medicine_id' => $medicine->id,
                'user_id' => auth()->id(),
                'action' => 'created',
                'new_values' => $validated,
                'ip_address' => $request->ip(),
                'notes' => 'Medicine created',
            ]);

            DB::commit();

            return redirect()->route('pharmacy.medicines.index')
                ->with('success', 'Medicine added successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Failed to add medicine. Please try again.');
        }
    }

    public function show(Medicine $medicine)
    {
        $medicine->load('auditLogs.user', 'prescriptions');
        return view('pharmacy.medicines.show', compact('medicine'));
    }

    public function edit(Medicine $medicine)
    {
        $categories = config('hospital.medicine_categories');
        $dosageForms = config('hospital.dosage_forms');
        $unitsOfMeasure = config('hospital.units_of_measure');

        return view('pharmacy.medicines.edit', compact('medicine', 'categories', 'dosageForms', 'unitsOfMeasure'));
    }

    public function update(Request $request, Medicine $medicine)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'generic_name' => 'nullable|string|max:255',
            'brand_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string|max:255',
            'manufacturer' => 'nullable|string|max:255',
            'unit_price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'reorder_level' => 'required|integer|min:0',
            'unit_of_measure' => 'required|string|max:50',
            'strength' => 'nullable|string|max:50',
            'dosage_form' => 'nullable|string|max:50',
            'expiry_date' => 'nullable|date|after:today',
            'batch_number' => 'nullable|string|max:100',
            'storage_instructions' => 'nullable|string',
            'requires_prescription' => 'boolean',
            'is_active' => 'boolean',
        ]);

        DB::beginTransaction();
        try {
            $oldValues = $medicine->toArray();

            $medicine->update($validated);

            MedicineAuditLog::create([
                'medicine_id' => $medicine->id,
                'user_id' => auth()->id(),
                'action' => 'updated',
                'old_values' => $oldValues,
                'new_values' => $validated,
                'ip_address' => $request->ip(),
                'notes' => 'Medicine updated',
            ]);

            DB::commit();

            return redirect()->route('pharmacy.medicines.show', $medicine)
                ->with('success', 'Medicine updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Failed to update medicine. Please try again.');
        }
    }

    public function destroy(Request $request, Medicine $medicine)
    {
        DB::beginTransaction();
        try {
            MedicineAuditLog::create([
                'medicine_id' => $medicine->id,
                'user_id' => auth()->id(),
                'action' => 'deleted',
                'old_values' => $medicine->toArray(),
                'ip_address' => $request->ip(),
                'notes' => 'Medicine deleted',
            ]);

            $medicine->delete();

            DB::commit();

            return redirect()->route('pharmacy.medicines.index')
                ->with('success', 'Medicine deleted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to delete medicine. Please try again.');
        }
    }

    public function auditLogs(Medicine $medicine)
    {
        $auditLogs = $medicine->auditLogs()->with('user')->latest()->paginate(20);
        return view('pharmacy.medicines.audit-logs', compact('medicine', 'auditLogs'));
    }

    private function generateMedicineCode(): string
    {
        $lastMedicine = Medicine::latest('id')->first();
        $number = $lastMedicine ? intval(substr($lastMedicine->medicine_code, 3)) + 1 : 1;
        return 'MED' . str_pad($number, 5, '0', STR_PAD_LEFT);
    }
}
