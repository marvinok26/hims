@extends('layouts.' . ($portal ?? 'admin'))

@section('title', 'Payments')

@php
    $pageTitle = 'Payments';
    $breadcrumbs = [
        ['name' => 'Home', 'url' => $portal === 'reception' ? route('reception.dashboard') : ($portal === 'triage' ? route('triage.dashboard') : route('dashboard'))],
        ['name' => 'Payments', 'url' => '#']
    ];

    $totalRevenue = $payments->sum('amount_paid');
@endphp

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-semibold">Payments</h1>
        <div class="bg-white shadow-sm rounded-lg px-6 py-3 border-l-4 border-[#22c6ab]">
            <p class="text-sm text-gray-600">Total Revenue</p>
            <p class="text-2xl font-bold text-gray-900">KSh {{ number_format($totalRevenue, 2) }}</p>
        </div>
    </div>

    @if($payments->count() > 0)
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Visit ID
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Patient
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Payment Mode
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Insurance Provider
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Amount Paid
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Date
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($payments as $payment)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $payment->visit_id }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $payment->patient->full_name }}</div>
                                <div class="text-xs text-gray-500">{{ $payment->patient->patient_id }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-medium rounded-full capitalize
                                    @if($payment->payment_mode == 'cash') bg-green-100 text-green-800
                                    @elseif($payment->payment_mode == 'mpesa') bg-[#22c6ab]/10 text-[#22c6ab]
                                    @else bg-blue-100 text-blue-800
                                    @endif">
                                    {{ $payment->payment_mode }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $payment->insurance_provider ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                KSh {{ number_format($payment->amount_paid, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $payment->visit_date->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($payment->status == 'completed')
                                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-green-500 text-white">Paid</span>
                                @else
                                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-[#ffaa2a] text-white">Pending</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Custom Pagination -->
        <div class="bg-white border-t border-gray-200 px-4 py-3 flex items-center justify-between sm:px-6 mt-4 rounded-b-lg">
            <div class="flex items-center">
                <label for="per_page" class="text-sm text-gray-700 mr-2">Show</label>
                <select
                    id="per_page"
                    name="per_page"
                    onchange="window.location.href='{{ $portal === 'reception' ? route('reception.payments.index') : route('payments.index') }}?per_page=' + this.value"
                    class="border border-gray-300 rounded-md text-sm py-1 px-2 focus:outline-none focus:ring-2 focus:ring-[#22c6ab] focus:border-transparent"
                >
                    <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                    <option value="25" {{ request('per_page', 10) == 25 ? 'selected' : '' }}>25</option>
                    <option value="50" {{ request('per_page', 10) == 50 ? 'selected' : '' }}>50</option>
                    <option value="100" {{ request('per_page', 10) == 100 ? 'selected' : '' }}>100</option>
                </select>
                <span class="text-sm text-gray-700 ml-2">entries</span>
            </div>

            <div class="flex items-center space-x-2">
                @if ($payments->onFirstPage())
                    <span class="px-3 py-1 text-sm text-gray-400 border border-gray-200 rounded-md cursor-not-allowed">Previous</span>
                @else
                    <a href="{{ $payments->previousPageUrl() }}&per_page={{ request('per_page', 10) }}" class="px-3 py-1 text-sm text-gray-700 border border-gray-300 rounded-md hover:bg-[#22c6ab] hover:text-white transition">Previous</a>
                @endif

                @foreach ($payments->getUrlRange(1, $payments->lastPage()) as $page => $url)
                    @if ($page == $payments->currentPage())
                        <span class="px-3 py-1 text-sm bg-[#22c6ab] text-white border border-[#22c6ab] rounded-md">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}&per_page={{ request('per_page', 10) }}" class="px-3 py-1 text-sm text-gray-700 border border-gray-300 rounded-md hover:bg-[#22c6ab] hover:text-white transition">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($payments->hasMorePages())
                    <a href="{{ $payments->nextPageUrl() }}&per_page={{ request('per_page', 10) }}" class="px-3 py-1 text-sm text-gray-700 border border-gray-300 rounded-md hover:bg-[#22c6ab] hover:text-white transition">Next</a>
                @else
                    <span class="px-3 py-1 text-sm text-gray-400 border border-gray-200 rounded-md cursor-not-allowed">Next</span>
                @endif
            </div>
        </div>
    @else
        <div class="bg-white shadow-md rounded-lg p-12 text-center">
            <p class="text-gray-500 mb-4">No payments found.</p>
        </div>
    @endif
</div>
@endsection
