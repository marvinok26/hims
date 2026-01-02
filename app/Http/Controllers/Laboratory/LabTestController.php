<?php

namespace App\Http\Controllers\Laboratory;

use App\Http\Controllers\Controller;
use App\Models\LabTest;
use App\Models\LabTestAuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LabTestController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search = $request->input('search');
        $category = $request->input('category');
        $status = $request->input('status');
        $sampleType = $request->input('sample_type');

        $query = LabTest::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('test_name', 'like', "%{$search}%")
                    ->orWhere('test_code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($category) {
            $query->where('category', $category);
        }

        if ($sampleType) {
            $query->where('sample_type', $sampleType);
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $labTests = $query->latest()->paginate($perPage)->withQueryString();
        $categories = config('hospital.lab_test_categories');
        $sampleTypes = config('hospital.lab_sample_types');

        return view('laboratory.tests.index', compact('labTests', 'categories', 'sampleTypes'));
    }

    public function create()
    {
        $categories = config('hospital.lab_test_categories');
        $sampleTypes = config('hospital.lab_sample_types');

        return view('laboratory.tests.create', compact('categories', 'sampleTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'test_name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sample_type' => 'nullable|string|max:100',
            'turnaround_time' => 'nullable|integer|min:0',
            'unit_of_measure' => 'nullable|string|max:50',
            'normal_range_min' => 'nullable|string|max:50',
            'normal_range_max' => 'nullable|string|max:50',
            'normal_range_text' => 'nullable|string',
            'preparation_instructions' => 'nullable|string',
            'sample_requirements' => 'nullable|string',
            'requires_fasting' => 'boolean',
        ]);

        DB::beginTransaction();
        try {
            $validated['test_code'] = $this->generateTestCode();
            $validated['is_active'] = true;

            $labTest = LabTest::create($validated);

            LabTestAuditLog::create([
                'lab_test_id' => $labTest->id,
                'user_id' => auth()->id(),
                'action' => 'created',
                'new_values' => $validated,
                'ip_address' => $request->ip(),
                'notes' => 'Lab test created',
            ]);

            DB::commit();

            return redirect()->route('laboratory.tests.index')
                ->with('success', 'Lab test added successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Failed to add lab test. Please try again.');
        }
    }

    public function show(LabTest $labTest)
    {
        $labTest->load('auditLogs.user', 'labOrders.patient');
        return view('laboratory.tests.show', compact('labTest'));
    }

    public function edit(LabTest $labTest)
    {
        $categories = config('hospital.lab_test_categories');
        $sampleTypes = config('hospital.lab_sample_types');

        return view('laboratory.tests.edit', compact('labTest', 'categories', 'sampleTypes'));
    }

    public function update(Request $request, LabTest $labTest)
    {
        $validated = $request->validate([
            'test_name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sample_type' => 'nullable|string|max:100',
            'turnaround_time' => 'nullable|integer|min:0',
            'unit_of_measure' => 'nullable|string|max:50',
            'normal_range_min' => 'nullable|string|max:50',
            'normal_range_max' => 'nullable|string|max:50',
            'normal_range_text' => 'nullable|string',
            'preparation_instructions' => 'nullable|string',
            'sample_requirements' => 'nullable|string',
            'requires_fasting' => 'boolean',
            'is_active' => 'boolean',
        ]);

        DB::beginTransaction();
        try {
            $oldValues = $labTest->toArray();

            $labTest->update($validated);

            LabTestAuditLog::create([
                'lab_test_id' => $labTest->id,
                'user_id' => auth()->id(),
                'action' => 'updated',
                'old_values' => $oldValues,
                'new_values' => $validated,
                'ip_address' => $request->ip(),
                'notes' => 'Lab test updated',
            ]);

            DB::commit();

            return redirect()->route('laboratory.tests.show', $labTest)
                ->with('success', 'Lab test updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Failed to update lab test. Please try again.');
        }
    }

    public function destroy(Request $request, LabTest $labTest)
    {
        DB::beginTransaction();
        try {
            LabTestAuditLog::create([
                'lab_test_id' => $labTest->id,
                'user_id' => auth()->id(),
                'action' => 'deleted',
                'old_values' => $labTest->toArray(),
                'ip_address' => $request->ip(),
                'notes' => 'Lab test deleted',
            ]);

            $labTest->delete();

            DB::commit();

            return redirect()->route('laboratory.tests.index')
                ->with('success', 'Lab test deleted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to delete lab test. Please try again.');
        }
    }

    public function restore(Request $request, $id)
    {
        $labTest = LabTest::withTrashed()->findOrFail($id);

        DB::beginTransaction();
        try {
            $labTest->restore();

            LabTestAuditLog::create([
                'lab_test_id' => $labTest->id,
                'user_id' => auth()->id(),
                'action' => 'restored',
                'new_values' => $labTest->toArray(),
                'ip_address' => $request->ip(),
                'notes' => 'Lab test restored',
            ]);

            DB::commit();

            return redirect()->route('laboratory.tests.show', $labTest)
                ->with('success', 'Lab test restored successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to restore lab test. Please try again.');
        }
    }

    public function auditLogs(LabTest $labTest)
    {
        $auditLogs = $labTest->auditLogs()->with('user')->latest()->paginate(20);
        return view('laboratory.tests.audit-logs', compact('labTest', 'auditLogs'));
    }

    private function generateTestCode(): string
    {
        $lastTest = LabTest::withTrashed()->latest('id')->first();
        $number = $lastTest ? intval(substr($lastTest->test_code, 3)) + 1 : 1;
        return 'LAB' . str_pad($number, 5, '0', STR_PAD_LEFT);
    }
}
