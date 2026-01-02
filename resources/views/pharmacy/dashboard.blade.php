@extends('layouts.pharmacy')

@section('title', 'Dashboard')

@php
    $pageTitle = 'Pharmacy Dashboard';
    $breadcrumbs = [
        ['name' => 'Dashboard', 'url' => '#']
    ];
@endphp

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Medicines -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Total Medicines</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalMedicines }}</p>
                </div>
                <div class="w-12 h-12 bg-[#22c6ab]/10 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#22c6ab]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Low Stock -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Low Stock</p>
                    <p class="text-3xl font-bold text-[#ffaa2a]">{{ $lowStockCount }}</p>
                </div>
                <div class="w-12 h-12 bg-[#ffaa2a]/10 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#ffaa2a]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Out of Stock -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Out of Stock</p>
                    <p class="text-3xl font-bold text-[#ef6e6e]">{{ $outOfStockCount }}</p>
                </div>
                <div class="w-12 h-12 bg-[#ef6e6e]/10 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#ef6e6e]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Pending Prescriptions -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Pending Prescriptions</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $pendingPrescriptionsCount }}</p>
                </div>
                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Low Stock Alert -->
        <div class="bg-white rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900">Low Stock Alert</h2>
                    <a href="{{ route('pharmacy.stock.low-stock') }}" class="text-sm text-[#22c6ab] hover:text-[#22c6ab]/80">
                        View All
                    </a>
                </div>
            </div>
            <div class="p-6">
                @if($lowStockMedicines->isEmpty())
                    <p class="text-gray-500 text-center py-4">No low stock medicines</p>
                @else
                    <div class="space-y-3">
                        @foreach($lowStockMedicines as $medicine)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900">{{ $medicine->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $medicine->medicine_code }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#ffaa2a]/10 text-[#ffaa2a]">
                                        {{ $medicine->stock_quantity }} {{ $medicine->unit_of_measure }}
                                    </span>
                                    <p class="text-xs text-gray-500 mt-1">Reorder: {{ $medicine->reorder_level }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Near Expiry Alert -->
        <div class="bg-white rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900">Near Expiry (3 Months)</h2>
                    <a href="{{ route('pharmacy.stock.near-expiry') }}" class="text-sm text-[#22c6ab] hover:text-[#22c6ab]/80">
                        View All
                    </a>
                </div>
            </div>
            <div class="p-6">
                @if($nearExpiryMedicines->isEmpty())
                    <p class="text-gray-500 text-center py-4">No medicines near expiry</p>
                @else
                    <div class="space-y-3">
                        @foreach($nearExpiryMedicines as $medicine)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900">{{ $medicine->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $medicine->medicine_code }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#ef6e6e]/10 text-[#ef6e6e]">
                                        {{ $medicine->expiry_date->format('M d, Y') }}
                                    </span>
                                    <p class="text-xs text-gray-500 mt-1">{{ $medicine->expiry_date->diffForHumans() }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Prescriptions -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">Recent Prescriptions</h2>
                <a href="{{ route('pharmacy.prescriptions.index') }}" class="text-sm text-[#22c6ab] hover:text-[#22c6ab]/80">
                    View All
                </a>
            </div>
        </div>
        <div class="overflow-x-auto">
            @if($recentPrescriptions->isEmpty())
                <p class="text-gray-500 text-center py-8">No recent prescriptions</p>
            @else
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Medicine</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($recentPrescriptions as $prescription)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $prescription->patient->first_name }} {{ $prescription->patient->last_name }}</div>
                                        <div class="text-sm text-gray-500">{{ $prescription->patient->patient_number }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">{{ $prescription->medicine_name }}</div>
                                    @if($prescription->medicine)
                                        <div class="text-sm text-gray-500">{{ $prescription->medicine->medicine_code }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $prescription->quantity_dispensed }}/{{ $prescription->quantity_prescribed }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-[#ffaa2a]/10 text-[#ffaa2a]',
                                            'partial' => 'bg-gray-100 text-gray-800',
                                            'dispensed' => 'bg-[#22c6ab]/10 text-[#22c6ab]',
                                            'cancelled' => 'bg-[#ef6e6e]/10 text-[#ef6e6e]',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$prescription->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($prescription->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $prescription->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <a href="{{ route('pharmacy.prescriptions.show', $prescription) }}" class="text-[#22c6ab] hover:text-[#22c6ab]/80">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection
