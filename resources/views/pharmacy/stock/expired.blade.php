@extends('layouts.pharmacy')

@section('title', 'Expired Medicines')

@php
    $pageTitle = 'Expired Medicines';
    $breadcrumbs = [
        ['name' => 'Stock', 'url' => route('pharmacy.stock.index')],
        ['name' => 'Expired', 'url' => '#']
    ];
@endphp

@section('content')
<div class="space-y-6">
    <!-- Alert Banner -->
    @if($medicines->isNotEmpty())
        <div class="bg-[#ef6e6e]/10 border border-[#ef6e6e] rounded-lg p-4">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="w-5 h-5 text-[#ef6e6e]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-[#ef6e6e]">Expired Medicines Alert</h3>
                    <p class="mt-1 text-sm text-gray-700">{{ $medicines->total() }} medicine(s) have expired and should be removed from stock.</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Expired Medicines Table -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">Expired Medicines ({{ $medicines->total() }})</h2>
            <a href="{{ route('pharmacy.stock.index') }}" class="text-sm text-[#22c6ab] hover:text-[#22c6ab]/80">
                View All Stock
            </a>
        </div>

        <div class="overflow-x-auto">
            @if($medicines->isEmpty())
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No Expired Medicines</h3>
                    <p class="mt-1 text-sm text-gray-500">All medicines in stock are within their expiry dates.</p>
                </div>
            @else
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Code</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Medicine</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expiry Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Batch</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($medicines as $medicine)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-medium text-gray-900">{{ $medicine->medicine_code }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $medicine->name }}</div>
                                    @if($medicine->generic_name)
                                        <div class="text-sm text-gray-500">{{ $medicine->generic_name }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ config('hospital.medicine_categories')[$medicine->category] ?? $medicine->category }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#ef6e6e]/10 text-[#ef6e6e]">
                                        {{ $medicine->expiry_date->format('M d, Y') }}
                                    </span>
                                    <div class="text-xs text-gray-500 mt-1">{{ $medicine->expiry_date->diffForHumans() }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $medicine->stock_quantity }} {{ $medicine->unit_of_measure }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $medicine->batch_number ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <a href="{{ route('pharmacy.medicines.show', $medicine) }}" class="text-[#22c6ab] hover:text-[#22c6ab]/80">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <!-- Pagination -->
        @if($medicines->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $medicines->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
