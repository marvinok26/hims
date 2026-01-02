@extends('layouts.laboratory')

@section('title', 'Dashboard')

@php
    $pageTitle = 'Laboratory Dashboard';
    $breadcrumbs = [
        ['name' => 'Dashboard', 'url' => '#']
    ];
@endphp

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Tests -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Total Lab Tests</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalTests }}</p>
                </div>
                <div class="w-12 h-12 bg-[#22c6ab]/10 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#22c6ab]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Pending Samples -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Pending Samples</p>
                    <p class="text-3xl font-bold text-[#ffaa2a]">{{ $pendingSamplesCount }}</p>
                </div>
                <div class="w-12 h-12 bg-[#ffaa2a]/10 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#ffaa2a]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Processing -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Processing</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $processingSamplesCount }}</p>
                </div>
                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Results Ready -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Results Ready</p>
                    <p class="text-3xl font-bold text-[#22c6ab]">{{ $resultsReadyCount }}</p>
                </div>
                <div class="w-12 h-12 bg-[#22c6ab]/10 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#22c6ab]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Pending Sample Collection -->
        <div class="bg-white rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900">Pending Sample Collection</h2>
                    <a href="{{ route('laboratory.samples.index', ['status' => 'ordered']) }}" class="text-sm text-[#22c6ab] hover:text-[#22c6ab]/80">
                        View All
                    </a>
                </div>
            </div>
            <div class="p-6">
                @if($pendingSamples->isEmpty())
                    <p class="text-gray-500 text-center py-4">No pending samples</p>
                @else
                    <div class="space-y-3">
                        @foreach($pendingSamples as $order)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900">{{ $order->patient->first_name }} {{ $order->patient->last_name }}</p>
                                    <p class="text-sm text-gray-500">{{ $order->patient->patient_number }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium text-gray-900">{{ $order->test_name }}</p>
                                    @if($order->labTest)
                                        <p class="text-xs text-gray-500">{{ $order->labTest->test_code }}</p>
                                    @endif
                                    <p class="text-xs text-gray-500 mt-1">{{ $order->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Processing Samples -->
        <div class="bg-white rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900">Samples Being Processed</h2>
                    <a href="{{ route('laboratory.results.index', ['status' => 'processing']) }}" class="text-sm text-[#22c6ab] hover:text-[#22c6ab]/80">
                        View All
                    </a>
                </div>
            </div>
            <div class="p-6">
                @if($processingSamples->isEmpty())
                    <p class="text-gray-500 text-center py-4">No samples being processed</p>
                @else
                    <div class="space-y-3">
                        @foreach($processingSamples as $order)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900">{{ $order->patient->first_name }} {{ $order->patient->last_name }}</p>
                                    <p class="text-sm text-gray-500">{{ $order->patient->patient_number }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium text-gray-900">{{ $order->test_name }}</p>
                                    @php
                                        $statusColors = [
                                            'collected' => 'bg-gray-100 text-gray-800',
                                            'processing' => 'bg-[#ffaa2a]/10 text-[#ffaa2a]',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $statusColors[$order->sample_status] ?? 'bg-gray-100 text-gray-800' }} mt-1">
                                        {{ ucfirst(str_replace('_', ' ', $order->sample_status)) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Results -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">Recent Results</h2>
                <a href="{{ route('laboratory.results.index', ['status' => 'ready']) }}" class="text-sm text-[#22c6ab] hover:text-[#22c6ab]/80">
                    View All
                </a>
            </div>
        </div>
        <div class="overflow-x-auto">
            @if($recentResults->isEmpty())
                <p class="text-gray-500 text-center py-8">No recent results</p>
            @else
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Test</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Result</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Completed</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($recentResults as $order)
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
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">
                                        @if($order->results)
                                            <span class="text-gray-500">View full report</span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @if($order->result_entered_at)
                                        {{ $order->result_entered_at->format('M d, Y H:i') }}
                                    @else
                                        {{ $order->updated_at->format('M d, Y H:i') }}
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <a href="{{ route('laboratory.results.show', $order) }}" class="text-[#22c6ab] hover:text-[#22c6ab]/80">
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
