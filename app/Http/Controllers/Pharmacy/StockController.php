<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\MedicineAuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index()
    {
        $medicines = Medicine::where('is_active', true)
            ->orderBy('stock_quantity', 'asc')
            ->paginate(25);

        return view('pharmacy.stock.index', compact('medicines'));
    }

    public function lowStock()
    {
        $medicines = Medicine::where('is_active', true)
            ->whereColumn('stock_quantity', '<=', 'reorder_level')
            ->where('stock_quantity', '>', 0)
            ->orderBy('stock_quantity', 'asc')
            ->paginate(25);

        return view('pharmacy.stock.low-stock', compact('medicines'));
    }

    public function expired()
    {
        $medicines = Medicine::where('is_active', true)
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '<=', now())
            ->orderBy('expiry_date', 'asc')
            ->paginate(25);

        return view('pharmacy.stock.expired', compact('medicines'));
    }

    public function nearExpiry()
    {
        $medicines = Medicine::where('is_active', true)
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '>', now())
            ->whereDate('expiry_date', '<=', now()->addMonths(3))
            ->orderBy('expiry_date', 'asc')
            ->paginate(25);

        return view('pharmacy.stock.near-expiry', compact('medicines'));
    }

    public function adjust(Request $request, Medicine $medicine)
    {
        $validated = $request->validate([
            'adjustment_type' => 'required|in:increase,decrease,set',
            'quantity' => 'required|integer|min:0',
            'reason' => 'required|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            $oldStock = $medicine->stock_quantity;
            $newStock = match ($validated['adjustment_type']) {
                'increase' => $oldStock + $validated['quantity'],
                'decrease' => max(0, $oldStock - $validated['quantity']),
                'set' => $validated['quantity'],
            };

            $medicine->update(['stock_quantity' => $newStock]);

            MedicineAuditLog::create([
                'medicine_id' => $medicine->id,
                'user_id' => auth()->id(),
                'action' => 'stock_adjusted',
                'old_values' => ['stock_quantity' => $oldStock],
                'new_values' => ['stock_quantity' => $newStock],
                'ip_address' => $request->ip(),
                'notes' => $validated['reason'],
            ]);

            DB::commit();

            return back()->with('success', 'Stock adjusted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to adjust stock. Please try again.');
        }
    }
}
