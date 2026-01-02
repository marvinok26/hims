@extends('layouts.doctors')

@section('title', 'Dashboard')

@php
    $pageTitle = 'Dashboard';
    $breadcrumbs = [
        ['name' => 'Dashboard', 'url' => '#']
    ];
@endphp

@section('content')
<div class="space-y-6">

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Patients Waiting</p>
                    <h3 class="text-3xl font-bold text-gray-900 mt-2">{{ $patientsWaiting }}</h3>
                </div>
                <div class="w-12 h-12 bg-[#ef6e6e]/10 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#ef6e6e]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Today's Consultations</p>
                    <h3 class="text-3xl font-bold text-gray-900 mt-2">{{ $todayConsultations }}</h3>
                </div>
                <div class="w-12 h-12 bg-[#22c6ab]/10 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#22c6ab]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Pending Lab Results</p>
                    <h3 class="text-3xl font-bold text-gray-900 mt-2">{{ $pendingLabResults }}</h3>
                </div>
                <div class="w-12 h-12 bg-[#ffaa2a]/10 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#ffaa2a]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('doctors.patients.index') }}" class="flex items-center space-x-3 p-4 rounded-lg border-2 border-[#22c6ab] text-[#22c6ab] hover:bg-[#22c6ab] hover:text-white transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <span class="font-medium">View Patients</span>
            </a>

            <a href="{{ route('doctors.consultations.index') }}" class="flex items-center space-x-3 p-4 rounded-lg border-2 border-gray-300 text-gray-700 hover:border-[#22c6ab] hover:text-[#22c6ab] transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span class="font-medium">View Consultations</span>
            </a>

            <a href="#" class="flex items-center space-x-3 p-4 rounded-lg border-2 border-gray-300 text-gray-700 hover:border-[#22c6ab] hover:text-[#22c6ab] transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
                <span class="font-medium">Lab Results</span>
            </a>
        </div>
    </div>

    <!-- Recent Consultations -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Recent Consultations</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Diagnosis</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Decision</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($recentConsultations as $consultation)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $consultation->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('doctors.patients.show', $consultation->patient) }}" class="text-[#22c6ab] hover:underline">
                                    {{ $consultation->patient->full_name }}
                                </a>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ Str::limit($consultation->diagnosis ?? 'No diagnosis recorded', 40) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($consultation->decision)
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                        @if($consultation->decision === 'pharmacy') bg-[#22c6ab]/10 text-[#22c6ab]
                                        @elseif($consultation->decision === 'laboratory') bg-[#ffaa2a]/10 text-[#ffaa2a]
                                        @elseif($consultation->decision === 'admission') bg-[#ef6e6e]/10 text-[#ef6e6e]
                                        @else bg-gray-100 text-gray-800
                                        @endif">
                                        {{ ucfirst($consultation->decision) }}
                                    </span>
                                @else
                                    <span class="text-gray-400 text-xs">No decision</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="{{ route('doctors.consultations.show', $consultation) }}" class="text-[#22c6ab] hover:underline">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">No recent consultations</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
