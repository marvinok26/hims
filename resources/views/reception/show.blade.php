@extends('layouts.reception')

@section('title', 'Patient Details')

@php
    $pageTitle = $patient->full_name . ' - ' . $patient->patient_id;
    $breadcrumbs = [
        ['name' => 'Patients', 'url' => route('reception.patients.index')],
        ['name' => 'Patient Details', 'url' => '#']
    ];
@endphp

@section('content')
<div class="mb-4 flex justify-end">
    <a href="{{ route('reception.visit.create', $patient) }}" class="px-4 py-2 bg-[#22c6ab] text-white rounded-lg hover:bg-[#22c6ab]/90 transition">
        + New Visit
    </a>
</div>

<div class="max-w-7xl mx-auto">

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1">
            <div class="bg-white shadow-md rounded-lg p-6">
                <h2 class="text-xl font-semibold mb-4">Personal Information</h2>
                <dl class="space-y-3">
                    <div>
                        <dt class="text-sm text-gray-600">Full Name</dt>
                        <dd class="text-base font-medium">{{ $patient->full_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-600">Date of Birth</dt>
                        <dd class="text-base font-medium">{{ $patient->date_of_birth->format('F d, Y') }} ({{ $patient->date_of_birth->age }} years)</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-600">Gender</dt>
                        <dd class="text-base font-medium capitalize">{{ $patient->gender }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-600">Phone</dt>
                        <dd class="text-base font-medium">{{ $patient->full_phone }}</dd>
                    </div>
                    @if($patient->email)
                        <div>
                            <dt class="text-sm text-gray-600">Email</dt>
                            <dd class="text-base font-medium">{{ $patient->email }}</dd>
                        </div>
                    @endif
                    @if($patient->address)
                        <div>
                            <dt class="text-sm text-gray-600">Address</dt>
                            <dd class="text-base font-medium">{{ $patient->address }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            @if($patient->emergency_contact_name)
                <div class="bg-white shadow-md rounded-lg p-6 mt-6">
                    <h2 class="text-xl font-semibold mb-4">Emergency Contact</h2>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-sm text-gray-600">Name</dt>
                            <dd class="text-base font-medium">{{ $patient->emergency_contact_name }}</dd>
                        </div>
                        @if($patient->emergency_contact_phone)
                            <div>
                                <dt class="text-sm text-gray-600">Phone</dt>
                                <dd class="text-base font-medium">{{ $patient->emergency_contact_country_code }}{{ $patient->emergency_contact_phone }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            @endif
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white shadow-md rounded-lg p-6">
                <h2 class="text-xl font-semibold mb-4">Visit History</h2>

                @if($patient->visits->count() > 0)
                    <div class="space-y-4">
                        @foreach($patient->visits as $visit)
                            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-3 mb-2">
                                            <h3 class="font-semibold text-lg">{{ $visit->visit_id }}</h3>
                                            <span class="px-2 py-1 text-xs rounded-full
                                                @if($visit->status == 'pending') bg-[#ffaa2a]/10 text-[#ffaa2a]
                                                @elseif($visit->status == 'in_progress') bg-[#22c6ab]/10 text-[#22c6ab]
                                                @elseif($visit->status == 'completed') bg-[#22c6ab]/10 text-[#22c6ab]
                                                @else bg-gray-100 text-gray-800
                                                @endif">
                                                {{ ucfirst(str_replace('_', ' ', $visit->status)) }}
                                            </span>
                                        </div>
                                        <div class="grid grid-cols-2 gap-3 text-sm">
                                            <div>
                                                <span class="text-gray-600">Date:</span>
                                                <span class="font-medium">{{ $visit->visit_date->format('M d, Y H:i') }}</span>
                                            </div>
                                            <div>
                                                <span class="text-gray-600">Payment:</span>
                                                <span class="font-medium capitalize">{{ $visit->payment_mode }}</span>
                                            </div>
                                            @if($visit->payment_mode == 'insurance')
                                                <div>
                                                    <span class="text-gray-600">Insurance:</span>
                                                    <span class="font-medium">{{ $visit->insurance_provider }}</span>
                                                </div>
                                                <div>
                                                    <span class="text-gray-600">Policy #:</span>
                                                    <span class="font-medium">{{ $visit->insurance_number }}</span>
                                                </div>
                                            @endif
                                            <div>
                                                <span class="text-gray-600">Amount Paid:</span>
                                                <span class="font-medium">KES {{ number_format($visit->amount_paid, 2) }}</span>
                                            </div>
                                        </div>
                                        @if($visit->notes)
                                            <div class="mt-3 p-3 bg-gray-50 rounded text-sm">
                                                <span class="text-gray-600 font-medium">Notes:</span>
                                                <p class="mt-1">{{ $visit->notes }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <p class="text-gray-500 mb-4">No visits recorded yet.</p>
                        <a href="{{ route('reception.visit.create', $patient) }}" class="inline-block px-4 py-2 bg-[#22c6ab] text-white rounded-md hover:bg-[#22c6ab]/90 transition">
                            Create First Visit
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Prescriptions Section -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Prescriptions</h2>

            @if($patient->prescriptions->count() > 0)
                <div class="space-y-4">
                    @foreach($patient->prescriptions->sortByDesc('created_at') as $prescription)
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-2">
                                        <h3 class="font-semibold text-lg">{{ $prescription->medicine_name }}</h3>
                                        @php
                                            $statusColors = [
                                                'pending' => 'bg-[#ffaa2a]/10 text-[#ffaa2a]',
                                                'partial' => 'bg-gray-100 text-gray-800',
                                                'dispensed' => 'bg-[#22c6ab]/10 text-[#22c6ab]',
                                                'cancelled' => 'bg-[#ef6e6e]/10 text-[#ef6e6e]',
                                            ];
                                        @endphp
                                        <span class="px-2 py-1 text-xs rounded-full {{ $statusColors[$prescription->status] ?? 'bg-gray-100 text-gray-800' }}">
                                            {{ ucfirst($prescription->status) }}
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
                                        <div>
                                            <span class="text-gray-600">Date:</span>
                                            <span class="font-medium">{{ $prescription->created_at->format('M d, Y') }}</span>
                                        </div>
                                        <div>
                                            <span class="text-gray-600">Quantity:</span>
                                            <span class="font-medium">{{ $prescription->quantity_dispensed }}/{{ $prescription->quantity_prescribed }}</span>
                                        </div>
                                        @if($prescription->medicine)
                                            <div>
                                                <span class="text-gray-600">Unit Price:</span>
                                                <span class="font-medium">KSh {{ number_format($prescription->medicine->unit_price, 2) }}</span>
                                            </div>
                                            <div>
                                                <span class="text-gray-600">Total Cost:</span>
                                                <span class="font-medium">KSh {{ number_format($prescription->medicine->unit_price * $prescription->quantity_prescribed, 2) }}</span>
                                            </div>
                                        @endif
                                    </div>

                                    @if($prescription->visit)
                                        <div class="mt-3 grid grid-cols-2 gap-3 text-sm">
                                            <div>
                                                <span class="text-gray-600">Visit:</span>
                                                <span class="font-medium">{{ $prescription->visit->visit_id }}</span>
                                            </div>
                                            <div>
                                                <span class="text-gray-600">Payment Mode:</span>
                                                <span class="font-medium capitalize">{{ $prescription->visit->payment_mode }}</span>
                                            </div>
                                            @if($prescription->visit->payment_mode == 'insurance')
                                                <div>
                                                    <span class="text-gray-600">Insurance:</span>
                                                    <span class="font-medium">{{ $prescription->visit->insurance_provider }}</span>
                                                </div>
                                                <div>
                                                    <span class="text-gray-600">Policy #:</span>
                                                    <span class="font-medium">{{ $prescription->visit->insurance_number }}</span>
                                                </div>
                                            @endif
                                        </div>
                                    @endif

                                    <!-- Payment/Dispensing Status -->
                                    <div class="mt-3 p-3 rounded-lg
                                        @if($prescription->status === 'dispensed') bg-[#22c6ab]/10
                                        @elseif($prescription->status === 'partial') bg-[#ffaa2a]/10
                                        @elseif($prescription->status === 'pending' && $prescription->visit && $prescription->visit->payment_mode === 'insurance') bg-gray-50
                                        @else bg-[#ffaa2a]/10
                                        @endif">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                @if($prescription->status === 'dispensed')
                                                    <p class="text-sm font-medium text-[#22c6ab]">✓ Dispensed & Paid</p>
                                                    <p class="text-xs text-gray-600 mt-1">
                                                        Dispensed on {{ $prescription->dispensed_at->format('M d, Y H:i') }}
                                                    </p>
                                                @elseif($prescription->status === 'partial')
                                                    <p class="text-sm font-medium text-[#ffaa2a]">Partially Dispensed</p>
                                                    <p class="text-xs text-gray-600 mt-1">
                                                        {{ $prescription->quantity_dispensed }} of {{ $prescription->quantity_prescribed }} dispensed
                                                    </p>
                                                @elseif($prescription->status === 'pending')
                                                    @if($prescription->visit && $prescription->visit->payment_mode === 'insurance')
                                                        <p class="text-sm font-medium text-gray-700">Awaiting Insurance Approval</p>
                                                        <p class="text-xs text-gray-600 mt-1">
                                                            Insurance claim submitted to {{ $prescription->visit->insurance_provider }}
                                                        </p>
                                                    @else
                                                        <p class="text-sm font-medium text-[#ffaa2a]">Awaiting Dispensing</p>
                                                        <p class="text-xs text-gray-600 mt-1">
                                                            Payment required before dispensing
                                                        </p>
                                                    @endif
                                                @else
                                                    <p class="text-sm font-medium text-gray-700">{{ ucfirst($prescription->status) }}</p>
                                                @endif
                                            </div>
                                            @if($prescription->medicine && $prescription->status === 'pending')
                                                @if($prescription->medicine->stock_quantity >= $prescription->quantity_prescribed)
                                                    <span class="text-xs text-[#22c6ab]">Stock Available</span>
                                                @elseif($prescription->medicine->stock_quantity > 0)
                                                    <span class="text-xs text-[#ffaa2a]">Partial Stock ({{ $prescription->medicine->stock_quantity }})</span>
                                                @else
                                                    <span class="text-xs text-[#ef6e6e]">Out of Stock</span>
                                                @endif
                                            @endif
                                        </div>
                                    </div>

                                    @if($prescription->instructions)
                                        <div class="mt-3 p-3 bg-gray-50 rounded text-sm">
                                            <span class="text-gray-600 font-medium">Instructions:</span>
                                            <p class="mt-1">{{ $prescription->instructions }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <p class="text-gray-500">No prescriptions recorded yet.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
