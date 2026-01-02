@extends('layouts.doctors')

@section('title', 'Consultation Details')

@php
    $pageTitle = 'Consultation - ' . $consultation->patient->full_name;
    $breadcrumbs = [
        ['name' => 'Consultations', 'url' => route('doctors.consultations.index')],
        ['name' => 'View Consultation', 'url' => '#']
    ];
@endphp

@section('content')
<div class="mb-4 flex justify-end space-x-2">
    <a href="{{ route('doctors.consultations.edit', $consultation) }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
        Edit
    </a>
</div>

<div class="space-y-6">

    <!-- Patient & Visit Info -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Patient Information</h3>
            <dl class="space-y-3">
                <div>
                    <dt class="text-sm text-gray-600">Name</dt>
                    <dd class="text-sm font-medium text-gray-900">
                        <a href="{{ route('doctors.patients.show', $consultation->patient) }}" class="text-[#22c6ab] hover:underline">
                            {{ $consultation->patient->full_name }}
                        </a>
                    </dd>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm text-gray-600">Patient ID</dt>
                        <dd class="text-sm font-medium text-gray-900">{{ $consultation->patient->patient_id }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-600">Age/Gender</dt>
                        <dd class="text-sm font-medium text-gray-900">{{ $consultation->patient->date_of_birth->age }}y / {{ ucfirst($consultation->patient->gender) }}</dd>
                    </div>
                </div>
                <div>
                    <dt class="text-sm text-gray-600">Phone</dt>
                    <dd class="text-sm font-medium text-gray-900">{{ $consultation->patient->full_phone }}</dd>
                </div>
            </dl>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Visit Information</h3>
            <dl class="space-y-3">
                <div>
                    <dt class="text-sm text-gray-600">Visit ID</dt>
                    <dd class="text-sm font-medium text-gray-900">{{ $consultation->visit->visit_id }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-600">Visit Date</dt>
                    <dd class="text-sm font-medium text-gray-900">{{ $consultation->visit->visit_date->format('F d, Y h:i A') }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-600">Consulting Doctor</dt>
                    <dd class="text-sm font-medium text-gray-900">Dr. {{ $consultation->doctor->name }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Vitals -->
    @if($consultation->visit->vitals->isNotEmpty())
        @php $vital = $consultation->visit->vitals->first(); @endphp
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Vitals at Consultation</h3>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <p class="text-xs text-gray-600">Blood Pressure</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $vital->blood_pressure }}</p>
                </div>
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <p class="text-xs text-gray-600">Temperature</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $vital->temperature }}°C</p>
                </div>
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <p class="text-xs text-gray-600">Heart Rate</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $vital->heart_rate }} bpm</p>
                </div>
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <p class="text-xs text-gray-600">Weight</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $vital->weight }} kg</p>
                </div>
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <p class="text-xs text-gray-600">Height</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $vital->height }} cm</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Consultation Details -->
    <div class="bg-white rounded-lg shadow p-6 space-y-6">
        <h3 class="text-lg font-semibold text-gray-900 border-b pb-3">Consultation Record</h3>

        @if($consultation->presenting_complaint)
            <div>
                <h4 class="text-sm font-semibold text-gray-700 mb-2">Presenting Complaint</h4>
                <p class="text-gray-900">{{ $consultation->presenting_complaint }}</p>
            </div>
        @endif

        @if($consultation->history_of_presenting_complaint)
            <div>
                <h4 class="text-sm font-semibold text-gray-700 mb-2">History of Presenting Complaint</h4>
                <p class="text-gray-900">{{ $consultation->history_of_presenting_complaint }}</p>
            </div>
        @endif

        @if($consultation->past_medical_history)
            <div>
                <h4 class="text-sm font-semibold text-gray-700 mb-2">Past Medical History</h4>
                <p class="text-gray-900">{{ $consultation->past_medical_history }}</p>
            </div>
        @endif

        @if($consultation->previous_medications)
            <div>
                <h4 class="text-sm font-semibold text-gray-700 mb-2">Previous Medications</h4>
                <p class="text-gray-900">{{ $consultation->previous_medications }}</p>
            </div>
        @endif

        @if($consultation->examination_findings)
            <div>
                <h4 class="text-sm font-semibold text-gray-700 mb-2">Examination Findings</h4>
                <p class="text-gray-900">{{ $consultation->examination_findings }}</p>
            </div>
        @endif

        @if($consultation->diagnosis)
            <div>
                <h4 class="text-sm font-semibold text-gray-700 mb-2">Diagnosis</h4>
                <p class="text-gray-900 font-medium">{{ $consultation->diagnosis }}</p>
            </div>
        @endif

        @if($consultation->treatment_plan)
            <div>
                <h4 class="text-sm font-semibold text-gray-700 mb-2">Treatment Plan</h4>
                <p class="text-gray-900">{{ $consultation->treatment_plan }}</p>
            </div>
        @endif

        @if($consultation->clinical_notes)
            <div>
                <h4 class="text-sm font-semibold text-gray-700 mb-2">Clinical Notes</h4>
                <p class="text-gray-900">{{ $consultation->clinical_notes }}</p>
            </div>
        @endif

        @if($consultation->decision)
            <div class="pt-4 border-t">
                <h4 class="text-sm font-semibold text-gray-700 mb-2">Decision</h4>
                <div class="flex items-center space-x-3">
                    <span class="px-4 py-2 inline-flex text-sm font-semibold rounded-lg
                        @if($consultation->decision === 'pharmacy') bg-[#22c6ab]/10 text-[#22c6ab]
                        @elseif($consultation->decision === 'laboratory') bg-[#ffaa2a]/10 text-[#ffaa2a]
                        @elseif($consultation->decision === 'admission') bg-[#ef6e6e]/10 text-[#ef6e6e]
                        @else bg-gray-100 text-gray-800
                        @endif">
                        {{ ucfirst($consultation->decision) }}
                    </span>
                    @if($consultation->decision_notes)
                        <p class="text-gray-700">{{ $consultation->decision_notes }}</p>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <!-- Prescriptions -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Prescriptions</h3>
            <a href="{{ route('doctors.prescriptions.create', $consultation) }}" class="bg-[#22c6ab] text-white px-4 py-2 rounded-lg hover:bg-[#22c6ab]/90 transition text-sm">
                Add Prescription
            </a>
        </div>

        @if($consultation->prescriptions->isNotEmpty())
            <div class="space-y-3">
                @foreach($consultation->prescriptions as $prescription)
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-gray-900">{{ $prescription->medicine_name }}</h4>
                                        @if($prescription->medicine)
                                            <p class="text-xs text-gray-500">{{ $prescription->medicine->medicine_code }}</p>
                                            <div class="mt-1 flex items-center space-x-3 text-xs">
                                                @if($prescription->medicine->stock_quantity >= $prescription->quantity_prescribed)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full font-medium bg-[#22c6ab]/10 text-[#22c6ab]">
                                                        In Stock ({{ $prescription->medicine->stock_quantity }})
                                                    </span>
                                                @elseif($prescription->medicine->stock_quantity > 0)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full font-medium bg-[#ffaa2a]/10 text-[#ffaa2a]">
                                                        Low Stock ({{ $prescription->medicine->stock_quantity }})
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full font-medium bg-[#ef6e6e]/10 text-[#ef6e6e]">
                                                        Out of Stock
                                                    </span>
                                                @endif
                                                <span class="text-gray-500">KSh {{ number_format($prescription->medicine->unit_price, 2) }}</span>
                                            </div>
                                        @endif
                                    </div>
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                        @if($prescription->status === 'pending') bg-[#ffaa2a]/10 text-[#ffaa2a]
                                        @elseif($prescription->status === 'partial') bg-gray-100 text-gray-800
                                        @elseif($prescription->status === 'dispensed') bg-[#22c6ab]/10 text-[#22c6ab]
                                        @else bg-gray-100 text-gray-800
                                        @endif">
                                        {{ ucfirst($prescription->status) }}
                                    </span>
                                </div>
                                <div class="mt-2 grid grid-cols-4 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-600">Dosage:</span>
                                        <span class="font-medium ml-2">{{ $prescription->dosage }}</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Frequency:</span>
                                        <span class="font-medium ml-2">{{ $prescription->frequency }}</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Duration:</span>
                                        <span class="font-medium ml-2">{{ $prescription->duration }}</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Quantity:</span>
                                        <span class="font-medium ml-2">{{ $prescription->quantity_dispensed }}/{{ $prescription->quantity_prescribed }}</span>
                                    </div>
                                </div>
                                @if($prescription->instructions)
                                    <p class="mt-2 text-sm text-gray-600"><strong>Instructions:</strong> {{ $prescription->instructions }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 text-center py-4">No prescriptions added yet</p>
        @endif
    </div>

    <!-- Lab Orders -->
    @if($consultation->labOrders->isNotEmpty())
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Lab Orders</h3>
            <div class="space-y-3">
                @foreach($consultation->labOrders as $labOrder)
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-900">{{ $labOrder->test_name }}</h4>
                                @if($labOrder->test_description)
                                    <p class="mt-1 text-sm text-gray-600">{{ $labOrder->test_description }}</p>
                                @endif
                                @if($labOrder->results)
                                    <div class="mt-3 p-3 bg-gray-50 rounded-lg">
                                        <h5 class="text-sm font-medium text-gray-900 mb-2">Results:</h5>
                                        <pre class="text-xs text-gray-700 whitespace-pre-wrap">{{ $labOrder->results }}</pre>
                                        @if($labOrder->result_reviewed_by_doctor)
                                            <p class="mt-2 text-xs text-[#22c6ab]">✓ Reviewed by doctor</p>
                                        @else
                                            <p class="mt-2 text-xs text-[#ffaa2a]">⚠ Pending review</p>
                                        @endif
                                    </div>
                                @endif
                            </div>
                            <span class="ml-4 px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                @if($labOrder->sample_status === 'ordered') bg-[#ffaa2a]/10 text-[#ffaa2a]
                                @elseif($labOrder->sample_status === 'ready') bg-[#22c6ab]/10 text-[#22c6ab]
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($labOrder->sample_status) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
