@extends('layouts.triage')

@section('title', 'Vitals History')

@php
    $pageTitle = $patient->full_name . ' - ' . $patient->patient_id;
    $breadcrumbs = [
        ['name' => 'Triage', 'url' => route('triage.queue.index')],
        ['name' => 'Vitals History', 'url' => '#']
    ];
@endphp

@section('content')
<div class="mb-4 flex justify-end">
    <a href="{{ route('triage.patient.record', $patient) }}" class="px-4 py-2 bg-[#22c6ab] text-white rounded-lg hover:bg-[#22c6ab]/90 transition">
        + Record New Vitals
    </a>
</div>

<div class="max-w-7xl mx-auto">

    @if($vitals->count() > 0)
        <div class="space-y-4">
            @foreach($vitals as $vital)
                <div class="bg-white shadow-md rounded-lg p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-sm text-gray-500">
                                Recorded on {{ $vital->created_at->format('M d, Y \a\t H:i') }}
                            </p>
                            <p class="text-sm text-gray-500">
                                By: {{ $vital->recorder->name }}
                                @if($vital->visit)
                                    | Visit: {{ $vital->visit->visit_id }}
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        <!-- Blood Pressure -->
                        @if($vital->blood_pressure)
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center mb-2">
                                    <div class="w-10 h-10 bg-[#ef6e6e]/10 rounded-full flex items-center justify-center mr-3">
                                        <svg class="w-5 h-5 text-[#ef6e6e]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-600 uppercase">Blood Pressure</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $vital->blood_pressure }} <span class="text-xs text-gray-500">mmHg</span></p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Heart Rate -->
                        @if($vital->heart_rate)
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center mb-2">
                                    <div class="w-10 h-10 bg-[#22c6ab]/10 rounded-full flex items-center justify-center mr-3">
                                        <svg class="w-5 h-5 text-[#22c6ab]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-600 uppercase">Heart Rate</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $vital->heart_rate }} <span class="text-xs text-gray-500">bpm</span></p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Temperature -->
                        @if($vital->temperature)
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center mb-2">
                                    <div class="w-10 h-10 bg-[#ffaa2a]/10 rounded-full flex items-center justify-center mr-3">
                                        <svg class="w-5 h-5 text-[#ffaa2a]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-600 uppercase">Temperature</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $vital->temperature }} <span class="text-xs text-gray-500">°C</span></p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Respiratory Rate -->
                        @if($vital->respiratory_rate)
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center mb-2">
                                    <div class="w-10 h-10 bg-[#22c6ab]/10 rounded-full flex items-center justify-center mr-3">
                                        <svg class="w-5 h-5 text-[#22c6ab]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-600 uppercase">Respiratory Rate</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $vital->respiratory_rate }} <span class="text-xs text-gray-500">/min</span></p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Oxygen Saturation -->
                        @if($vital->oxygen_saturation)
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center mb-2">
                                    <div class="w-10 h-10 bg-[#22c6ab]/10 rounded-full flex items-center justify-center mr-3">
                                        <svg class="w-5 h-5 text-[#22c6ab]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-600 uppercase">SpO2</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $vital->oxygen_saturation }} <span class="text-xs text-gray-500">%</span></p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Weight -->
                        @if($vital->weight)
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center mb-2">
                                    <div class="w-10 h-10 bg-[#ffaa2a]/10 rounded-full flex items-center justify-center mr-3">
                                        <svg class="w-5 h-5 text-[#ffaa2a]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-600 uppercase">Weight</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $vital->weight }} <span class="text-xs text-gray-500">kg</span></p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Height -->
                        @if($vital->height)
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center mb-2">
                                    <div class="w-10 h-10 bg-[#ef6e6e]/10 rounded-full flex items-center justify-center mr-3">
                                        <svg class="w-5 h-5 text-[#ef6e6e]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-600 uppercase">Height</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $vital->height }} <span class="text-xs text-gray-500">cm</span></p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- BMI -->
                        @if($vital->bmi)
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center mb-2">
                                    <div class="w-10 h-10 bg-[#22c6ab]/10 rounded-full flex items-center justify-center mr-3">
                                        <svg class="w-5 h-5 text-[#22c6ab]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-600 uppercase">BMI</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $vital->bmi }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    @if($vital->notes)
                        <div class="mt-4 p-3 bg-gray-50 rounded">
                            <p class="text-sm text-gray-600 font-medium">Notes:</p>
                            <p class="text-sm text-gray-800 mt-1">{{ $vital->notes }}</p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $vitals->links() }}
        </div>
    @else
        <div class="bg-white shadow-md rounded-lg p-12 text-center">
            <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">No Vitals Recorded</h3>
            <p class="text-gray-500 mb-4">This patient has no vital signs recorded yet</p>
            <a href="{{ route('triage.patient.record', $patient) }}" class="inline-block px-4 py-2 bg-[#22c6ab] text-white rounded-md hover:bg-[#22c6ab]/90 transition">
                Record First Vitals
            </a>
        </div>
    @endif
</div>
@endsection
