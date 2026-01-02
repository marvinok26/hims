<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReceptionController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $patients = Patient::with('visits')->latest()->paginate($perPage)->withQueryString();
        return view('reception.index', compact('patients'));
    }

    public function create()
    {
        $genderOptions = config('hospital.gender_options');
        $paymentModes = config('hospital.payment_modes');
        $countryCodes = config('hospital.country_codes');

        return view('reception.create', compact('genderOptions', 'paymentModes', 'countryCodes'));
    }

    public function store(Request $request)
    {
        $genderOptions = implode(',', array_keys(config('hospital.gender_options')));
        $paymentModes = implode(',', array_keys(config('hospital.payment_modes')));

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date|before:today',
            'gender' => "required|in:{$genderOptions}",
            'phone_number' => 'required|string|max:20',
            'country_code' => 'required|string|max:10',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'emergency_contact_country_code' => 'nullable|string|max:10',
            'payment_mode' => "required|in:{$paymentModes}",
            'insurance_provider' => 'required_if:payment_mode,insurance|nullable|string|max:255',
            'insurance_number' => 'required_if:payment_mode,insurance|nullable|string|max:255',
            'insurance_member_name' => 'required_if:payment_mode,insurance|nullable|string|max:255',
            'amount_paid' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $patient = Patient::create([
                'patient_id' => $this->generatePatientId(),
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'date_of_birth' => $validated['date_of_birth'],
                'gender' => $validated['gender'],
                'phone_number' => $validated['phone_number'],
                'country_code' => $validated['country_code'],
                'email' => $validated['email'] ?? null,
                'address' => $validated['address'] ?? null,
                'emergency_contact_name' => $validated['emergency_contact_name'] ?? null,
                'emergency_contact_phone' => $validated['emergency_contact_phone'] ?? null,
                'emergency_contact_country_code' => $validated['emergency_contact_country_code'] ?? '+254',
            ]);

            $visit = Visit::create([
                'visit_id' => $this->generateVisitId(),
                'patient_id' => $patient->id,
                'visit_date' => now(),
                'payment_mode' => $validated['payment_mode'],
                'insurance_provider' => $validated['insurance_provider'] ?? null,
                'insurance_number' => $validated['insurance_number'] ?? null,
                'insurance_member_name' => $validated['insurance_member_name'] ?? null,
                'amount_paid' => $validated['amount_paid'] ?? 0,
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            DB::commit();

            return redirect()->route('reception.show', $patient)
                ->with('success', 'Patient registered successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Failed to register patient. Please try again.');
        }
    }

    public function show(Patient $patient)
    {
        $patient->load(['visits', 'prescriptions.medicine', 'prescriptions.visit']);
        return view('reception.show', compact('patient'));
    }

    public function createVisit(Patient $patient)
    {
        return view('reception.create-visit', compact('patient'));
    }

    public function storeVisit(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'payment_mode' => 'required|in:cash,mpesa,insurance',
            'insurance_provider' => 'required_if:payment_mode,insurance|nullable|string|max:255',
            'insurance_number' => 'required_if:payment_mode,insurance|nullable|string|max:255',
            'insurance_member_name' => 'required_if:payment_mode,insurance|nullable|string|max:255',
            'amount_paid' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $visit = Visit::create([
            'visit_id' => $this->generateVisitId(),
            'patient_id' => $patient->id,
            'visit_date' => now(),
            'payment_mode' => $validated['payment_mode'],
            'insurance_provider' => $validated['insurance_provider'] ?? null,
            'insurance_number' => $validated['insurance_number'] ?? null,
            'insurance_member_name' => $validated['insurance_member_name'] ?? null,
            'amount_paid' => $validated['amount_paid'] ?? 0,
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('reception.show', $patient)
            ->with('success', 'New visit created successfully!');
    }

    private function generatePatientId(): string
    {
        $lastPatient = Patient::latest('id')->first();
        $number = $lastPatient ? intval(substr($lastPatient->patient_id, 1)) + 1 : 1;
        return 'P' . str_pad($number, 5, '0', STR_PAD_LEFT);
    }

    private function generateVisitId(): string
    {
        $lastVisit = Visit::latest('id')->first();
        $number = $lastVisit ? intval(substr($lastVisit->visit_id, 1)) + 1 : 1;
        return 'V' . str_pad($number, 5, '0', STR_PAD_LEFT);
    }
}
