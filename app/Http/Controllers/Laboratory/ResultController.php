<?php

namespace App\Http\Controllers\Laboratory;

use App\Http\Controllers\Controller;
use App\Models\LabOrder;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'processing');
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

        if ($status === 'processing') {
            $query->where('sample_status', 'processing');
        } elseif ($status === 'ready') {
            $query->where('sample_status', 'ready');
        } elseif ($status === 'all') {
            $query->whereIn('sample_status', ['processing', 'ready']);
        }

        $labOrders = $query->latest()->paginate($perPage)->withQueryString();

        return view('laboratory.results.index', compact('labOrders', 'status'));
    }

    public function show(LabOrder $labOrder)
    {
        $labOrder->load(['patient', 'visit', 'consultation.doctor', 'labTest']);
        return view('laboratory.results.show', compact('labOrder'));
    }

    public function enter(LabOrder $labOrder)
    {
        $labOrder->load(['patient', 'visit', 'consultation.doctor', 'labTest']);
        return view('laboratory.results.enter', compact('labOrder'));
    }

    public function save(Request $request, LabOrder $labOrder)
    {
        $validated = $request->validate([
            'results' => 'required|string',
        ]);

        try {
            $labOrder->update([
                'results' => $validated['results'],
                'result_entered_by' => auth()->id(),
                'result_entered_at' => now(),
            ]);

            return back()->with('success', 'Results saved successfully! Mark as complete when ready.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to save results. Please try again.');
        }
    }

    public function complete(Request $request, LabOrder $labOrder)
    {
        if (!$labOrder->results) {
            return back()->with('error', 'Please enter results before marking as complete.');
        }

        try {
            $labOrder->update([
                'sample_status' => 'ready',
                'result_entered_at' => now(),
                'result_entered_by' => auth()->id(),
            ]);

            return redirect()->route('laboratory.results.index')
                ->with('success', 'Results completed and ready for pickup!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to complete results. Please try again.');
        }
    }
}
