@extends('layouts.pharmacy')

@section('title', 'Pending Prescriptions')

@php
    $pageTitle = 'Pending Prescriptions';
    $breadcrumbs = [
        ['name' => 'Prescriptions', 'url' => route('pharmacy.prescriptions.index')],
        ['name' => 'Pending', 'url' => '#']
    ];
@endphp

@section('content')
<div class="space-y-6">
    <!-- Alert Banner -->
    @if($prescriptions->isNotEmpty())
        <div class="bg-[#22c6ab]/10 border border-[#22c6ab] rounded-lg p-4">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="w-5 h-5 text-[#22c6ab]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-[#22c6ab]">Pending Prescriptions</h3>
                    <p class="mt-1 text-sm text-gray-700">{{ $prescriptions->total() }} prescription(s) are waiting to be dispensed.</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Pending Prescriptions Table -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">Pending Prescriptions ({{ $prescriptions->total() }})</h2>
            <a href="{{ route('pharmacy.prescriptions.index') }}" class="text-sm text-[#22c6ab] hover:text-[#22c6ab]/80">
                View All Prescriptions
            </a>
        </div>

        <div class="overflow-x-auto">
            @if($prescriptions->isEmpty())
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No Pending Prescriptions</h3>
                    <p class="mt-1 text-sm text-gray-500">All prescriptions have been dispensed.</p>
                </div>
            @else
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Medicine</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prescriber</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($prescriptions as $prescription)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $prescription->created_at->format('M d, Y') }}
                                    <div class="text-xs text-gray-500">{{ $prescription->created_at->format('H:i') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ $prescription->patient->first_name }} {{ $prescription->patient->last_name }}
                                    </div>
                                    <div class="text-sm text-gray-500">{{ $prescription->patient->patient_number }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $prescription->medicine_name }}</div>
                                    @if($prescription->medicine)
                                        <div class="text-sm text-gray-500">{{ $prescription->medicine->medicine_code }}</div>
                                    @endif
                                    @if($prescription->dosage || $prescription->frequency)
                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ $prescription->dosage }}{{ $prescription->dosage && $prescription->frequency ? ' - ' : '' }}{{ $prescription->frequency }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $prescription->quantity_prescribed }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">{{ $prescription->prescriber->name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($prescription->medicine)
                                        @if($prescription->medicine->stock_quantity >= $prescription->quantity_prescribed)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#22c6ab]/10 text-[#22c6ab]">
                                                In Stock ({{ $prescription->medicine->stock_quantity }})
                                            </span>
                                        @elseif($prescription->medicine->stock_quantity > 0)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#ffaa2a]/10 text-[#ffaa2a]">
                                                Partial ({{ $prescription->medicine->stock_quantity }})
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#ef6e6e]/10 text-[#ef6e6e]">
                                                Out of Stock
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-xs text-gray-500">Not in inventory</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <a href="{{ route('pharmacy.prescriptions.show', $prescription) }}" class="text-[#22c6ab] hover:text-[#22c6ab]/80">
                                        Dispense
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <!-- Pagination -->
        @if($prescriptions->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $prescriptions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
