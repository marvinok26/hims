@extends('layouts.' . ($portal ?? 'admin'))

@section('title', 'Appointments')

@php
    $pageTitle = 'Appointments';
    $breadcrumbs = [
        ['name' => 'Home', 'url' => $portal === 'reception' ? route('reception.dashboard') : ($portal === 'triage' ? route('triage.dashboard') : route('dashboard'))],
        ['name' => 'Appointments', 'url' => '#']
    ];
@endphp

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-semibold">Appointments</h1>
    </div>

    @if($appointments->count() > 0)
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Appointment ID
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Patient
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Patient ID
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Date & Time
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Payment Mode
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($appointments as $appointment)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $appointment->visit_id }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $appointment->patient->full_name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $appointment->patient->patient_id }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $appointment->visit_date->format('M d, Y H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 capitalize">
                                {{ $appointment->payment_mode }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($appointment->status == 'pending')
                                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-[#ffaa2a] text-white">Pending</span>
                                @elseif($appointment->status == 'in_progress')
                                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-[#22c6ab] text-white">In Progress</span>
                                @elseif($appointment->status == 'completed')
                                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-green-500 text-white">Completed</span>
                                @else
                                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-[#ef6e6e] text-white">{{ ucfirst($appointment->status) }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                @if($portal === 'reception')
                                    <a href="{{ route('reception.patients.show', $appointment->patient) }}" class="text-[#22c6ab] hover:text-[#22c6ab]/80">View Patient</a>
                                @elseif($portal === 'triage')
                                    <a href="{{ route('triage.patient.show', $appointment->patient) }}" class="text-[#22c6ab] hover:text-[#22c6ab]/80">View Patient</a>
                                @else
                                    <span class="text-gray-400">-</span>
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
                    onchange="window.location.href='{{ $portal === 'reception' ? route('reception.appointments.index') : ($portal === 'triage' ? route('triage.appointments.index') : route('appointments.index')) }}?per_page=' + this.value"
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
                @if ($appointments->onFirstPage())
                    <span class="px-3 py-1 text-sm text-gray-400 border border-gray-200 rounded-md cursor-not-allowed">Previous</span>
                @else
                    <a href="{{ $appointments->previousPageUrl() }}&per_page={{ request('per_page', 10) }}" class="px-3 py-1 text-sm text-gray-700 border border-gray-300 rounded-md hover:bg-[#22c6ab] hover:text-white transition">Previous</a>
                @endif

                @foreach ($appointments->getUrlRange(1, $appointments->lastPage()) as $page => $url)
                    @if ($page == $appointments->currentPage())
                        <span class="px-3 py-1 text-sm bg-[#22c6ab] text-white border border-[#22c6ab] rounded-md">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}&per_page={{ request('per_page', 10) }}" class="px-3 py-1 text-sm text-gray-700 border border-gray-300 rounded-md hover:bg-[#22c6ab] hover:text-white transition">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($appointments->hasMorePages())
                    <a href="{{ $appointments->nextPageUrl() }}&per_page={{ request('per_page', 10) }}" class="px-3 py-1 text-sm text-gray-700 border border-gray-300 rounded-md hover:bg-[#22c6ab] hover:text-white transition">Next</a>
                @else
                    <span class="px-3 py-1 text-sm text-gray-400 border border-gray-200 rounded-md cursor-not-allowed">Next</span>
                @endif
            </div>
        </div>
    @else
        <div class="bg-white shadow-md rounded-lg p-12 text-center">
            <p class="text-gray-500 mb-4">No appointments found.</p>
        </div>
    @endif
</div>
@endsection
