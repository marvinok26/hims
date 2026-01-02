@extends('layouts.doctors')

@section('title', 'Patient Details')

@php
    $pageTitle = $patient->full_name . ' - ' . $patient->patient_id;
    $breadcrumbs = [
        ['name' => 'Patients', 'url' => route('doctors.patients.index')],
        ['name' => 'Patient Details', 'url' => '#']
    ];
@endphp

@section('content')
<div class="space-y-6">
    <!-- Patient Summary -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
            <div>
                <span class="text-gray-600">Patient ID:</span>
                <span class="font-medium text-gray-900 ml-2">{{ $patient->patient_id }}</span>
            </div>
            <div>
                <span class="text-gray-600">Age:</span>
                <span class="font-medium text-gray-900 ml-2">{{ $patient->date_of_birth->age }} years</span>
            </div>
            <div>
                <span class="text-gray-600">Gender:</span>
                <span class="font-medium text-gray-900 ml-2">{{ ucfirst($patient->gender) }}</span>
            </div>
            <div>
                <span class="text-gray-600">Phone:</span>
                <span class="font-medium text-gray-900 ml-2">{{ $patient->full_phone }}</span>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <div class="bg-white rounded-lg shadow" x-data="{ tab: 'visits' }">
        <div class="border-b border-gray-200">
            <nav class="flex space-x-8 px-6" aria-label="Tabs">
                <button @click="tab = 'visits'" :class="tab === 'visits' ? 'border-[#22c6ab] text-[#22c6ab]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    Visit History
                </button>
                <button @click="tab = 'consultations'" :class="tab === 'consultations' ? 'border-[#22c6ab] text-[#22c6ab]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    Consultations
                </button>
                <button @click="tab = 'prescriptions'" :class="tab === 'prescriptions' ? 'border-[#22c6ab] text-[#22c6ab]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    Prescriptions
                </button>
                <button @click="tab = 'labs'" :class="tab === 'labs' ? 'border-[#22c6ab] text-[#22c6ab]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    Lab Results
                </button>
            </nav>
        </div>

        <div class="p-6">
            <!-- Visit History Tab -->
            <div x-show="tab === 'visits'">
                <div class="space-y-4">
                    @forelse($patient->visits as $visit)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="font-semibold text-gray-900">Visit: {{ $visit->visit_id }}</h3>
                                    <p class="text-sm text-gray-600 mt-1">{{ $visit->visit_date->format('F d, Y h:i A') }}</p>
                                </div>
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                    @if($visit->status === 'pending') bg-[#ffaa2a]/10 text-[#ffaa2a]
                                    @elseif($visit->status === 'in_progress') bg-[#22c6ab]/10 text-[#22c6ab]
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ ucfirst(str_replace('_', ' ', $visit->status)) }}
                                </span>
                            </div>
                            @if($visit->vitals->isNotEmpty())
                                <div class="mt-3 grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
                                    @php $vital = $visit->vitals->first(); @endphp
                                    <div>
                                        <span class="text-gray-600">BP:</span>
                                        <span class="font-medium ml-2">{{ $vital->blood_pressure }}</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Temp:</span>
                                        <span class="font-medium ml-2">{{ $vital->temperature }}°C</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Heart Rate:</span>
                                        <span class="font-medium ml-2">{{ $vital->heart_rate }} bpm</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Weight:</span>
                                        <span class="font-medium ml-2">{{ $vital->weight }} kg</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">No visit history</p>
                    @endforelse
                </div>
            </div>

            <!-- Consultations Tab -->
            <div x-show="tab === 'consultations'">
                <div class="space-y-4">
                    @forelse($patient->consultations as $consultation)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ $consultation->created_at->format('F d, Y') }}</h3>
                                    <p class="text-sm text-gray-600">Dr. {{ $consultation->doctor->name }}</p>
                                </div>
                                <a href="{{ route('doctors.consultations.show', $consultation) }}" class="text-[#22c6ab] hover:underline text-sm">
                                    View Details
                                </a>
                            </div>
                            <div class="mt-3 space-y-2 text-sm">
                                <div>
                                    <span class="text-gray-600 font-medium">Complaint:</span>
                                    <p class="text-gray-900 mt-1">{{ $consultation->presenting_complaint ?? 'Not recorded' }}</p>
                                </div>
                                <div>
                                    <span class="text-gray-600 font-medium">Diagnosis:</span>
                                    <p class="text-gray-900 mt-1">{{ $consultation->diagnosis ?? 'Not recorded' }}</p>
                                </div>
                                @if($consultation->decision)
                                    <div>
                                        <span class="text-gray-600 font-medium">Decision:</span>
                                        <span class="ml-2 px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                            @if($consultation->decision === 'pharmacy') bg-[#22c6ab]/10 text-[#22c6ab]
                                            @elseif($consultation->decision === 'laboratory') bg-[#ffaa2a]/10 text-[#ffaa2a]
                                            @elseif($consultation->decision === 'admission') bg-[#ef6e6e]/10 text-[#ef6e6e]
                                            @else bg-gray-100 text-gray-800
                                            @endif">
                                            {{ ucfirst($consultation->decision) }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">No consultation history</p>
                    @endforelse
                </div>
            </div>

            <!-- Prescriptions Tab -->
            <div x-show="tab === 'prescriptions'">
                <div class="space-y-4">
                    @forelse($patient->prescriptions as $prescription)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ $prescription->medication_name }}</h3>
                                    <p class="text-sm text-gray-600">Prescribed by Dr. {{ $prescription->prescriber->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $prescription->created_at->format('F d, Y') }}</p>
                                </div>
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                    @if($prescription->status === 'pending') bg-[#ffaa2a]/10 text-[#ffaa2a]
                                    @elseif($prescription->status === 'dispensed') bg-[#22c6ab]/10 text-[#22c6ab]
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ ucfirst($prescription->status) }}
                                </span>
                            </div>
                            <div class="mt-3 grid grid-cols-2 md:grid-cols-3 gap-3 text-sm">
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
                                    <span class="font-medium ml-2">{{ $prescription->duration_days }} days</span>
                                </div>
                            </div>
                            @if($prescription->instructions)
                                <p class="mt-2 text-sm text-gray-600">{{ $prescription->instructions }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">No prescription history</p>
                    @endforelse
                </div>
            </div>

            <!-- Lab Results Tab -->
            <div x-show="tab === 'labs'">
                <div class="space-y-4">
                    @forelse($patient->labOrders as $labOrder)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ $labOrder->test_name }}</h3>
                                    <p class="text-sm text-gray-600">Ordered by Dr. {{ $labOrder->orderer->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $labOrder->created_at->format('F d, Y') }}</p>
                                </div>
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                    @if($labOrder->sample_status === 'ordered') bg-[#ffaa2a]/10 text-[#ffaa2a]
                                    @elseif($labOrder->sample_status === 'ready') bg-[#22c6ab]/10 text-[#22c6ab]
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ ucfirst($labOrder->sample_status) }}
                                </span>
                            </div>
                            @if($labOrder->test_description)
                                <p class="mt-2 text-sm text-gray-600">{{ $labOrder->test_description }}</p>
                            @endif
                            @if($labOrder->results)
                                <div class="mt-3 p-3 bg-gray-50 rounded-lg">
                                    <h4 class="text-sm font-medium text-gray-900 mb-2">Results:</h4>
                                    <pre class="text-xs text-gray-700 whitespace-pre-wrap">{{ $labOrder->results }}</pre>
                                    @if($labOrder->result_reviewed_by_doctor)
                                        <p class="mt-2 text-xs text-[#22c6ab]">✓ Reviewed by doctor</p>
                                    @else
                                        <p class="mt-2 text-xs text-[#ffaa2a]">⚠ Pending review</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">No lab results</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
