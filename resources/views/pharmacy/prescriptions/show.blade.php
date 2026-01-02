@extends('layouts.pharmacy')

@section('title', 'Prescription Details')

@php
    $pageTitle = 'Prescription Details';
    $breadcrumbs = [
        ['name' => 'Prescriptions', 'url' => route('pharmacy.prescriptions.index')],
        ['name' => 'Prescription #' . $prescription->id, 'url' => '#']
    ];
@endphp

@section('content')
<div class="space-y-6">
    <!-- Prescription Info Card -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">Prescription #{{ $prescription->id }}</h2>
                    <p class="text-sm text-gray-500">Created {{ $prescription->created_at->format('M d, Y H:i') }}</p>
                </div>
                <div>
                    @php
                        $statusColors = [
                            'pending' => 'bg-[#ffaa2a]/10 text-[#ffaa2a]',
                            'partial' => 'bg-gray-100 text-gray-800',
                            'dispensed' => 'bg-[#22c6ab]/10 text-[#22c6ab]',
                            'cancelled' => 'bg-[#ef6e6e]/10 text-[#ef6e6e]',
                        ];
                    @endphp
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $statusColors[$prescription->status] ?? 'bg-gray-100 text-gray-800' }}">
                        {{ ucfirst($prescription->status) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Patient Information -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Patient Information</h3>
                    <dl class="space-y-2">
                        <div>
                            <dt class="text-xs text-gray-500">Name</dt>
                            <dd class="text-sm font-medium text-gray-900">
                                {{ $prescription->patient->first_name }} {{ $prescription->patient->last_name }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500">Patient Number</dt>
                            <dd class="text-sm text-gray-900">{{ $prescription->patient->patient_number }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500">Phone</dt>
                            <dd class="text-sm text-gray-900">{{ $prescription->patient->phone_number }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- Prescription Details -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Prescription Details</h3>
                    <dl class="space-y-2">
                        @if($prescription->visit)
                        <div>
                            <dt class="text-xs text-gray-500">Visit</dt>
                            <dd class="text-sm text-gray-900">{{ $prescription->visit->created_at->format('M d, Y') }}</dd>
                        </div>
                        @endif
                        <div>
                            <dt class="text-xs text-gray-500">Prescribed By</dt>
                            <dd class="text-sm text-gray-900">{{ $prescription->prescriber->name }}</dd>
                        </div>
                        @if($prescription->dispensed_at)
                        <div>
                            <dt class="text-xs text-gray-500">Dispensed By</dt>
                            <dd class="text-sm text-gray-900">{{ $prescription->dispenser->name ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500">Dispensed At</dt>
                            <dd class="text-sm text-gray-900">{{ $prescription->dispensed_at->format('M d, Y H:i') }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>

                <!-- Medicine Information -->
                <div class="md:col-span-2 pt-4 border-t border-gray-200">
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Medicine Information</h3>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <dt class="text-xs text-gray-500">Medicine Name</dt>
                                <dd class="text-sm font-medium text-gray-900">{{ $prescription->medicine_name }}</dd>
                                @if($prescription->medicine)
                                    <dd class="text-sm text-gray-500">{{ $prescription->medicine->medicine_code }}</dd>
                                @endif
                            </div>
                            @if($prescription->dosage)
                            <div>
                                <dt class="text-xs text-gray-500">Dosage</dt>
                                <dd class="text-sm text-gray-900">{{ $prescription->dosage }}</dd>
                            </div>
                            @endif
                            @if($prescription->frequency)
                            <div>
                                <dt class="text-xs text-gray-500">Frequency</dt>
                                <dd class="text-sm text-gray-900">{{ $prescription->frequency }}</dd>
                            </div>
                            @endif
                            @if($prescription->duration)
                            <div>
                                <dt class="text-xs text-gray-500">Duration</dt>
                                <dd class="text-sm text-gray-900">{{ $prescription->duration }}</dd>
                            </div>
                            @endif
                            <div>
                                <dt class="text-xs text-gray-500">Quantity Prescribed</dt>
                                <dd class="text-sm font-medium text-gray-900">{{ $prescription->quantity_prescribed }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-gray-500">Quantity Dispensed</dt>
                                <dd class="text-sm font-medium text-gray-900">{{ $prescription->quantity_dispensed }}</dd>
                            </div>
                            @if($prescription->medicine)
                            <div>
                                <dt class="text-xs text-gray-500">Stock Available</dt>
                                <dd>
                                    @if($prescription->medicine->stock_quantity >= $prescription->quantity_prescribed)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#22c6ab]/10 text-[#22c6ab]">
                                            {{ $prescription->medicine->stock_quantity }} {{ $prescription->medicine->unit_of_measure }}
                                        </span>
                                    @elseif($prescription->medicine->stock_quantity > 0)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#ffaa2a]/10 text-[#ffaa2a]">
                                            {{ $prescription->medicine->stock_quantity }} {{ $prescription->medicine->unit_of_measure }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#ef6e6e]/10 text-[#ef6e6e]">
                                            Out of Stock
                                        </span>
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs text-gray-500">Unit Price</dt>
                                <dd class="text-sm text-gray-900">KSh {{ number_format($prescription->medicine->unit_price, 2) }}</dd>
                            </div>
                            @endif
                        </div>
                        @if($prescription->instructions)
                        <div class="mt-4">
                            <dt class="text-xs text-gray-500">Instructions</dt>
                            <dd class="text-sm text-gray-900">{{ $prescription->instructions }}</dd>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dispense Actions -->
    @if($prescription->status !== 'dispensed' && $prescription->status !== 'cancelled')
        <div class="bg-white rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Dispense Prescription</h2>
            </div>

            <div class="p-6">
                @if(!$prescription->medicine)
                    <div class="bg-[#ffaa2a]/10 border border-[#ffaa2a] rounded-lg p-4">
                        <p class="text-sm text-gray-700">This medicine is not in the inventory system. Please add it first before dispensing.</p>
                    </div>
                @elseif($prescription->medicine->stock_quantity <= 0)
                    <div class="bg-[#ef6e6e]/10 border border-[#ef6e6e] rounded-lg p-4">
                        <p class="text-sm text-gray-700">This medicine is out of stock. Cannot dispense.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Full Dispense -->
                        @if($prescription->medicine->stock_quantity >= ($prescription->quantity_prescribed - $prescription->quantity_dispensed))
                        <div class="border border-gray-200 rounded-lg p-6">
                            <h3 class="text-md font-semibold text-gray-900 mb-4">Full Dispense</h3>
                            <p class="text-sm text-gray-600 mb-4">
                                Dispense remaining {{ $prescription->quantity_prescribed - $prescription->quantity_dispensed }} units
                            </p>
                            <form method="POST" action="{{ route('pharmacy.prescriptions.dispense', $prescription) }}">
                                @csrf
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes (Optional)</label>
                                    <textarea name="notes" rows="2"
                                              placeholder="Any additional notes..."
                                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]"></textarea>
                                </div>
                                <button type="submit" class="w-full bg-[#22c6ab] text-white px-4 py-2 rounded-lg hover:bg-[#22c6ab]/90 transition">
                                    Dispense Full Quantity
                                </button>
                            </form>
                        </div>
                        @endif

                        <!-- Partial Dispense -->
                        <div class="border border-gray-200 rounded-lg p-6">
                            <h3 class="text-md font-semibold text-gray-900 mb-4">Partial Dispense</h3>
                            <p class="text-sm text-gray-600 mb-4">
                                Dispense partial quantity (Max: {{ min($prescription->medicine->stock_quantity, $prescription->quantity_prescribed - $prescription->quantity_dispensed) }})
                            </p>
                            <form method="POST" action="{{ route('pharmacy.prescriptions.partial-dispense', $prescription) }}">
                                @csrf
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                                    <input type="number" name="quantity" min="1"
                                           max="{{ min($prescription->medicine->stock_quantity, $prescription->quantity_prescribed - $prescription->quantity_dispensed) }}"
                                           required
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]">
                                </div>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes (Optional)</label>
                                    <textarea name="notes" rows="2"
                                              placeholder="Reason for partial dispense..."
                                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]"></textarea>
                                </div>
                                <button type="submit" class="w-full bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                                    Dispense Partial Quantity
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
