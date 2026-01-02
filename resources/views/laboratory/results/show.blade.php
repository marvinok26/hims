@extends('layouts.laboratory')

@section('title', 'Result Details')

@php
    $pageTitle = 'Lab Result Details';
    $breadcrumbs = [
        ['name' => 'Results', 'url' => route('laboratory.results.index')],
        ['name' => 'Details', 'url' => '#']
    ];
@endphp

@section('content')
<div class="space-y-6">
    <!-- Result Info Card -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">Lab Result #{{ $labOrder->id }}</h2>
                    <p class="text-sm text-gray-500">{{ $labOrder->test_name }}</p>
                </div>
                <div>
                    @php
                        $statusColors = [
                            'ordered' => 'bg-[#ffaa2a]/10 text-[#ffaa2a]',
                            'collected' => 'bg-gray-100 text-gray-800',
                            'processing' => 'bg-[#ffaa2a]/10 text-[#ffaa2a]',
                            'ready' => 'bg-[#22c6ab]/10 text-[#22c6ab]',
                        ];
                    @endphp
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $statusColors[$labOrder->sample_status] ?? 'bg-gray-100 text-gray-800' }}">
                        {{ ucfirst(str_replace('_', ' ', config('hospital.lab_sample_status')[$labOrder->sample_status] ?? $labOrder->sample_status)) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Patient Information -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Patient Information</h3>
                    <dl class="space-y-2">
                        <div>
                            <dt class="text-xs text-gray-500">Patient Name</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $labOrder->patient->first_name }} {{ $labOrder->patient->last_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500">Patient Number</dt>
                            <dd class="text-sm text-gray-900">{{ $labOrder->patient->patient_number }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500">Age/Gender</dt>
                            <dd class="text-sm text-gray-900">{{ $labOrder->patient->date_of_birth?->age ?? 'N/A' }} / {{ ucfirst($labOrder->patient->gender) }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- Test Information -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Test Information</h3>
                    <dl class="space-y-2">
                        <div>
                            <dt class="text-xs text-gray-500">Test Name</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $labOrder->test_name }}</dd>
                        </div>
                        @if($labOrder->labTest)
                        <div>
                            <dt class="text-xs text-gray-500">Test Code</dt>
                            <dd class="text-sm text-gray-900">{{ $labOrder->labTest->test_code }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500">Normal Range</dt>
                            <dd class="text-sm text-gray-900">{{ $labOrder->labTest->normal_range }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>

                <!-- Result Information -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Result Status</h3>
                    <dl class="space-y-2">
                        @if($labOrder->result_entered_at)
                        <div>
                            <dt class="text-xs text-gray-500">Completed At</dt>
                            <dd class="text-sm text-gray-900">{{ $labOrder->result_entered_at->format('M d, Y H:i') }}</dd>
                        </div>
                        @endif
                        @if($labOrder->resultEnteredBy)
                        <div>
                            <dt class="text-xs text-gray-500">Completed By</dt>
                            <dd class="text-sm text-gray-900">{{ $labOrder->resultEnteredBy->name }}</dd>
                        </div>
                        @endif
                        <div>
                            <dt class="text-xs text-gray-500">Reviewed by Doctor</dt>
                            <dd>
                                @if($labOrder->result_reviewed_by_doctor)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#22c6ab]/10 text-[#22c6ab]">
                                        Reviewed
                                    </span>
                                @else
                                    <span class="text-sm text-gray-500">Pending Review</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>

                <!-- Full Result -->
                @if($labOrder->results)
                <div class="lg:col-span-3">
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Laboratory Results</h3>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-sm text-gray-900 whitespace-pre-line">{{ $labOrder->results }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    @if($labOrder->sample_status == 'processing' && !$labOrder->results)
    <div class="bg-white rounded-lg shadow-sm p-6">
        <a href="{{ route('laboratory.results.enter', $labOrder) }}" class="inline-flex items-center px-6 py-2 bg-[#22c6ab] text-white rounded-lg hover:bg-[#22c6ab]/90 transition">
            Enter Results
        </a>
    </div>
    @endif
</div>
@endsection
