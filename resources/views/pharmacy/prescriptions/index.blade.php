@extends('layouts.pharmacy')

@section('title', 'All Prescriptions')

@php
    $pageTitle = 'All Prescriptions';
    $breadcrumbs = [
        ['name' => 'Prescriptions', 'url' => '#']
    ];
@endphp

@section('content')
<div class="space-y-6">
    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="GET" action="{{ route('pharmacy.prescriptions.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Search Patient</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Patient name or number..."
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="partial" {{ request('status') == 'partial' ? 'selected' : '' }}>Partial</option>
                    <option value="dispensed" {{ request('status') == 'dispensed' ? 'selected' : '' }}>Dispensed</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <div class="flex items-end space-x-2">
                <button type="submit" class="flex-1 bg-[#22c6ab] text-white px-4 py-2 rounded-lg hover:bg-[#22c6ab]/90 transition">
                    Filter
                </button>
                <a href="{{ route('pharmacy.prescriptions.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                    Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Prescriptions Table -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">All Prescriptions ({{ $prescriptions->total() }})</h2>
            <a href="{{ route('pharmacy.prescriptions.pending') }}" class="text-sm text-[#22c6ab] hover:text-[#22c6ab]/80">
                View Pending Only
            </a>
        </div>

        <div class="overflow-x-auto">
            @if($prescriptions->isEmpty())
                <p class="text-gray-500 text-center py-8">No prescriptions found</p>
            @else
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Medicine</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prescriber</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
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
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $prescription->quantity_dispensed }}/{{ $prescription->quantity_prescribed }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">{{ $prescription->prescriber->name }}</div>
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

        <!-- Pagination -->
        @if($prescriptions->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $prescriptions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
