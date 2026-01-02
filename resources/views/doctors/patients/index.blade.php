@extends('layouts.doctors')

@section('title', 'Patients Waiting for Consultation')

@php
    $pageTitle = 'Patients';
    $breadcrumbs = [
        ['name' => 'Patients', 'url' => '#']
    ];
@endphp

@section('content')
<div class="space-y-6">

    <!-- Patients List -->
    <div class="bg-white rounded-lg shadow">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Age/Gender</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Visit Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vitals</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($waitingPatients as $visit)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $visit->patient->patient_id }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('doctors.patients.show', $visit->patient) }}" class="text-[#22c6ab] hover:underline font-medium">
                                    {{ $visit->patient->full_name }}
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $visit->patient->date_of_birth->age }} years / {{ ucfirst($visit->patient->gender) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $visit->visit_date->format('M d, Y h:i A') }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                @if($visit->vitals->isNotEmpty())
                                    @php $vital = $visit->vitals->first(); @endphp
                                    <div class="space-y-1">
                                        <div>BP: {{ $vital->blood_pressure }}</div>
                                        <div>Temp: {{ $vital->temperature }}°C</div>
                                        <div>HR: {{ $vital->heart_rate }} bpm</div>
                                    </div>
                                @else
                                    <span class="text-gray-400">No vitals</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="{{ route('doctors.consultations.create', $visit) }}" class="bg-[#22c6ab] text-white px-4 py-2 rounded-lg hover:bg-[#22c6ab]/90 transition">
                                    Start Consultation
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                <p class="mt-2 text-gray-500">No patients waiting for consultation</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($waitingPatients->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-700">Show</span>
                    <select onchange="window.location.href='{{ route('doctors.patients.index') }}?per_page=' + this.value" class="border border-gray-300 rounded px-2 py-1 text-sm">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                    </select>
                    <span class="text-sm text-gray-700">entries</span>
                </div>

                <div>
                    {{ $waitingPatients->links() }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
