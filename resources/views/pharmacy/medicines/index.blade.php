@extends('layouts.pharmacy')

@section('title', 'Medicines')

@php
    $pageTitle = 'Medicine Inventory';
    $breadcrumbs = [
        ['name' => 'Medicines', 'url' => '#']
    ];
@endphp

@section('content')
<div class="space-y-6">
    <!-- Filters and Search -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="GET" action="{{ route('pharmacy.medicines.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Name, code, or generic name..."
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                <select name="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]">
                    <option value="">All Categories</option>
                    @foreach(config('hospital.medicine_categories') as $key => $label)
                        <option value="{{ $key }}" {{ request('category') == $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="flex items-end space-x-2">
                <button type="submit" class="flex-1 bg-[#22c6ab] text-white px-4 py-2 rounded-lg hover:bg-[#22c6ab]/90 transition">
                    Filter
                </button>
                <a href="{{ route('pharmacy.medicines.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                    Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Medicines Table -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">All Medicines ({{ $medicines->total() }})</h2>
            <a href="{{ route('pharmacy.medicines.create') }}" class="bg-[#22c6ab] text-white px-4 py-2 rounded-lg hover:bg-[#22c6ab]/90 transition">
                Add New Medicine
            </a>
        </div>

        <div class="overflow-x-auto">
            @if($medicines->isEmpty())
                <p class="text-gray-500 text-center py-8">No medicines found</p>
            @else
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Code</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Medicine</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expiry</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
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
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $medicine->name }}</div>
                                        @if($medicine->generic_name)
                                            <div class="text-sm text-gray-500">{{ $medicine->generic_name }}</div>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ config('hospital.medicine_categories')[$medicine->category] ?? $medicine->category }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($medicine->isOutOfStock())
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#ef6e6e]/10 text-[#ef6e6e]">
                                            Out of Stock
                                        </span>
                                    @elseif($medicine->isLowStock())
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#ffaa2a]/10 text-[#ffaa2a]">
                                            {{ $medicine->stock_quantity }} {{ $medicine->unit_of_measure }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#22c6ab]/10 text-[#22c6ab]">
                                            {{ $medicine->stock_quantity }} {{ $medicine->unit_of_measure }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    KSh {{ number_format($medicine->unit_price, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($medicine->expiry_date)
                                        @if($medicine->isExpired())
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#ef6e6e]/10 text-[#ef6e6e]">
                                                Expired
                                            </span>
                                        @elseif($medicine->isNearExpiry())
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#ffaa2a]/10 text-[#ffaa2a]">
                                                {{ $medicine->expiry_date->format('M d, Y') }}
                                            </span>
                                        @else
                                            <span class="text-sm text-gray-500">{{ $medicine->expiry_date->format('M d, Y') }}</span>
                                        @endif
                                    @else
                                        <span class="text-sm text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($medicine->is_active)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#22c6ab]/10 text-[#22c6ab]">
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            Inactive
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex items-center space-x-3">
                                        <a href="{{ route('pharmacy.medicines.show', $medicine) }}" class="text-[#22c6ab] hover:text-[#22c6ab]/80">
                                            View
                                        </a>
                                        <a href="{{ route('pharmacy.medicines.edit', $medicine) }}" class="text-gray-600 hover:text-gray-900">
                                            Edit
                                        </a>
                                    </div>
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
