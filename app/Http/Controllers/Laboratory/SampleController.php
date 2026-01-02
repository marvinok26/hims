<?php

namespace App\Http\Controllers\Laboratory;

use App\Http\Controllers\Controller;
use App\Models\LabOrder;
use Illuminate\Http\Request;

class SampleController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'ordered');
        $search = $request->input('search');
        $perPage = $request->input('per_page', 25);

        $query = LabOrder::with(['patient', 'visit', 'consultation', 'labTest']);

        if ($search) {
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('patient_number', 'like', "%{$search}%");
            });
        }

        if ($status === 'ordered') {
            $query->where('sample_status', 'ordered');
        } elseif ($status === 'collected') {
            $query->where('sample_status', 'collected');
        } elseif ($status === 'processing') {
            $query->where('sample_status', 'processing');
        } elseif ($status === 'all') {
            $query->whereIn('sample_status', ['ordered', 'collected', 'processing']);
        }

        $labOrders = $query->latest()->paginate($perPage)->withQueryString();

        return view('laboratory.samples.index', compact('labOrders', 'status'));
    }

    public function show(LabOrder $labOrder)
    {
        $labOrder->load(['patient', 'visit', 'consultation.doctor', 'labTest']);
        return view('laboratory.samples.show', compact('labOrder'));
    }

    public function collect(Request $request, LabOrder $labOrder)
    {
        $validated = $request->validate([
            'sample_collected_at' => 'required|date',
        ]);

        try {
            $labOrder->update([
                'sample_status' => 'collected',
                'sample_collected_at' => $validated['sample_collected_at'],
                'collected_by' => auth()->id(),
            ]);

            return back()->with('success', 'Sample collected successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to collect sample. Please try again.');
        }
    }

    public function process(Request $request, LabOrder $labOrder)
    {
        try {
            $labOrder->update([
                'sample_status' => 'processing',
            ]);

            return back()->with('success', 'Sample processing started!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to start processing. Please try again.');
        }
    }
}
