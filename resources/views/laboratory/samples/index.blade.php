@extends('layouts.laboratory')

@section('title', 'Sample Collection')

@php
    $pageTitle = 'Sample Collection';
    $breadcrumbs = [
        ['name' => 'Sample Collection', 'url' => '#']
    ];
@endphp

@section('content')
<div class="space-y-6">
    <!-- Status Tabs -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="border-b border-gray-200">
            <nav class="flex -mb-px">
                <a href="{{ route('laboratory.samples.index', ['status' => 'ordered']) }}"
                   class="px-6 py-4 border-b-2 font-medium text-sm {{ $status == 'ordered' ? 'border-[#22c6ab] text-[#22c6ab]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    Pending Collection
                </a>
                <a href="{{ route('laboratory.samples.index', ['status' => 'collected']) }}"
                   class="px-6 py-4 border-b-2 font-medium text-sm {{ $status == 'collected' ? 'border-[#22c6ab] text-[#22c6ab]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    Collected
                </a>
                <a href="{{ route('laboratory.samples.index', ['status' => 'processing']) }}"
                   class="px-6 py-4 border-b-2 font-medium text-sm {{ $status == 'processing' ? 'border-[#22c6ab] text-[#22c6ab]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    Processing
                </a>
                <a href="{{ route('laboratory.samples.index', ['status' => 'all']) }}"
                   class="px-6 py-4 border-b-2 font-medium text-sm {{ $status == 'all' ? 'border-[#22c6ab] text-[#22c6ab]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    All
                </a>
            </nav>
        </div>

        <!-- Search -->
        <div class="p-6">
            <form method="GET" action="{{ route('laboratory.samples.index') }}" class="flex items-center space-x-4">
                <input type="hidden" name="status" value="{{ $status }}">
                <div class="flex-1">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Search by patient name or number..."
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]">
                </div>
                <button type="submit" class="bg-[#22c6ab] text-white px-6 py-2 rounded-lg hover:bg-[#22c6ab]/90 transition">
                    Search
                </button>
                <a href="{{ route('laboratory.samples.index', ['status' => $status]) }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                    Clear
                </a>
            </form>
        </div>
    </div>

    <!-- Samples Table -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">
                @if($status == 'ordered') Pending Sample Collection
                @elseif($status == 'collected') Collected Samples
                @elseif($status == 'processing') Processing Samples
                @else All Samples
                @endif
                ({{ $labOrders->total() }})
            </h2>
        </div>

        <div class="overflow-x-auto">
            @if($labOrders->isEmpty())
                <p class="text-gray-500 text-center py-8">No samples found</p>
            @else
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Test</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sample Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ordered</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($labOrders as $order)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $order->patient->first_name }} {{ $order->patient->last_name }}</div>
                                        <div class="text-sm text-gray-500">{{ $order->patient->patient_number }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">{{ $order->test_name }}</div>
                                    @if($order->labTest)
                                        <div class="text-sm text-gray-500">{{ $order->labTest->test_code }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @if($order->labTest && $order->labTest->sample_type)
                                        {{ config('hospital.lab_sample_types')[$order->labTest->sample_type] ?? $order->labTest->sample_type }}
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $order->created_at->format('M d, Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusColors = [
                                            'ordered' => 'bg-[#ffaa2a]/10 text-[#ffaa2a]',
                                            'collected' => 'bg-gray-100 text-gray-800',
                                            'processing' => 'bg-[#22c6ab]/10 text-[#22c6ab]',
                                            'ready' => 'bg-[#22c6ab]/10 text-[#22c6ab]',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$order->sample_status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst(str_replace('_', ' ', config('hospital.lab_sample_status')[$order->sample_status] ?? $order->sample_status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <a href="{{ route('laboratory.samples.show', $order) }}" class="text-[#22c6ab] hover:text-[#22c6ab]/80">
                                        View Details
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <!-- Pagination -->
        @if($labOrders->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $labOrders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
