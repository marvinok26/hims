<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $payments = Visit::with('patient')
            ->whereNotNull('amount_paid')
            ->latest('visit_date')
            ->paginate($perPage)
            ->withQueryString();

        // Detect portal from route prefix
        $portal = $this->detectPortal($request);

        return view('payments.index', compact('payments', 'portal'));
    }

    private function detectPortal(Request $request): string
    {
        $routeName = $request->route()->getName();
        if (str_starts_with($routeName, 'reception.')) {
            return 'reception';
        } elseif (str_starts_with($routeName, 'triage.')) {
            return 'triage';
        }
        return 'admin';
    }
}
