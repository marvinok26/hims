<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $doctors = User::where('role', 'doctor')
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        // Detect portal from route prefix
        $portal = $this->detectPortal($request);

        return view('doctors.index', compact('doctors', 'portal'));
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
