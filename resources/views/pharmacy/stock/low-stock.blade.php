@extends('layouts.pharmacy')

@section('title', 'Low Stock Medicines')

@php
    $pageTitle = 'Low Stock Medicines';
    $breadcrumbs = [
        ['name' => 'Stock', 'url' => route('pharmacy.stock.index')],
        ['name' => 'Low Stock', 'url' => '#']
    ];
@endphp

@section('content')
<div class="space-y-6">
    <!-- Alert Banner -->
    @if($medicines->isNotEmpty())
        <div class="bg-[#ffaa2a]/10 border border-[#ffaa2a] rounded-lg p-4">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="w-5 h-5 text-[#ffaa2a]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-[#ffaa2a]">Low Stock Alert</h3>
                    <p class="mt-1 text-sm text-gray-700">{{ $medicines->total() }} medicine(s) are running low on stock and need reordering.</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Low Stock Medicines Table -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">Low Stock Medicines ({{ $medicines->total() }})</h2>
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
                    <h3 class="mt-2 text-sm font-medium text-gray-900">All Stock Levels Normal</h3>
                    <p class="mt-1 text-sm text-gray-500">No medicines are currently running low on stock.</p>
                </div>
            @else
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Code</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Medicine</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Current Stock</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reorder Level</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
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
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#ffaa2a]/10 text-[#ffaa2a]">
                                        {{ $medicine->stock_quantity }} {{ $medicine->unit_of_measure }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $medicine->reorder_level }} {{ $medicine->unit_of_measure }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    KSh {{ number_format($medicine->unit_price, 2) }}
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
