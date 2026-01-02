<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\MedicineAuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $action = $request->input('action');
        $userId = $request->input('user_id');

        $query = MedicineAuditLog::with(['medicine', 'user']);

        if ($action) {
            $query->where('action', $action);
        }

        if ($userId) {
            $query->where('user_id', $userId);
        }

        $auditLogs = $query->latest()->paginate($perPage)->withQueryString();

        return view('pharmacy.audit-logs.index', compact('auditLogs'));
    }
}
