@extends('layouts.laboratory')

@section('title', 'Sample Details')

@php
    $pageTitle = 'Sample Collection Details';
    $breadcrumbs = [
        ['name' => 'Sample Collection', 'url' => route('laboratory.samples.index')],
        ['name' => 'Details', 'url' => '#']
    ];
@endphp

@section('content')
<div class="space-y-6">
    <!-- Sample Info Card -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">Lab Order #{{ $labOrder->id }}</h2>
                    <p class="text-sm text-gray-500">{{ $labOrder->test_name }}</p>
                </div>
                <div>
                    @php
                        $statusColors = [
                            'ordered' => 'bg-[#ffaa2a]/10 text-[#ffaa2a]',
                            'collected' => 'bg-gray-100 text-gray-800',
                            'processing' => 'bg-[#22c6ab]/10 text-[#22c6ab]',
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
                            <dt class="text-xs text-gray-500">Sample Type</dt>
                            <dd class="text-sm text-gray-900">
                                {{ config('hospital.lab_sample_types')[$labOrder->labTest->sample_type] ?? $labOrder->labTest->sample_type ?? '-' }}
                            </dd>
                        </div>
                        @if($labOrder->labTest->sample_requirements)
                        <div>
                            <dt class="text-xs text-gray-500">Sample Requirements</dt>
                            <dd class="text-sm text-gray-900">{{ $labOrder->labTest->sample_requirements }}</dd>
                        </div>
                        @endif
                        @if($labOrder->labTest->requires_fasting)
                        <div>
                            <dt class="text-xs text-gray-500">Fasting Required</dt>
                            <dd>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#ffaa2a]/10 text-[#ffaa2a]">
                                    Yes
                                </span>
                            </dd>
                        </div>
                        @endif
                        @endif
                    </dl>
                </div>

                <!-- Order Information -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Order Information</h3>
                    <dl class="space-y-2">
                        <div>
                            <dt class="text-xs text-gray-500">Ordered By</dt>
                            <dd class="text-sm text-gray-900">{{ $labOrder->consultation?->doctor->name ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500">Ordered At</dt>
                            <dd class="text-sm text-gray-900">{{ $labOrder->created_at->format('M d, Y H:i') }}</dd>
                        </div>
                        @if($labOrder->priority)
                        <div>
                            <dt class="text-xs text-gray-500">Priority</dt>
                            <dd>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $labOrder->priority == 'urgent' ? 'bg-[#ef6e6e]/10 text-[#ef6e6e]' : 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst($labOrder->priority) }}
                                </span>
                            </dd>
                        </div>
                        @endif
                    </dl>
                </div>

                <!-- Notes -->
                @if($labOrder->notes)
                <div class="lg:col-span-3">
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Notes</h3>
                    <p class="text-sm text-gray-900 whitespace-pre-line">{{ $labOrder->notes }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Sample Collection Form -->
    @if($labOrder->sample_status == 'ordered')
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Collect Sample</h2>
        </div>
        <div class="p-6">
            <form method="POST" action="{{ route('laboratory.samples.collect', $labOrder) }}">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Sample Collected At <span class="text-[#ef6e6e]">*</span>
                        </label>
                        <input type="datetime-local" name="sample_collected_at" value="{{ old('sample_collected_at', now()->format('Y-m-d\TH:i')) }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('sample_collected_at') border-[#ef6e6e] @enderror">
                        @error('sample_collected_at')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="flex items-center justify-end space-x-3 mt-6 pt-6 border-t border-gray-200">
                    <a href="{{ route('laboratory.samples.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2 bg-[#22c6ab] text-white rounded-lg hover:bg-[#22c6ab]/90 transition">
                        Mark as Collected
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Start Processing Form -->
    @if($labOrder->sample_status == 'collected')
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Start Processing</h2>
        </div>
        <div class="p-6">
            <form method="POST" action="{{ route('laboratory.samples.process', $labOrder) }}">
                @csrf

                <div class="bg-[#22c6ab]/10 border border-[#22c6ab]/20 rounded-lg p-4 mb-6">
                    <p class="text-sm text-gray-900">
                        Mark this sample as being processed. You can enter results once processing is complete.
                    </p>
                </div>

                <div class="flex items-center justify-end space-x-3">
                    <a href="{{ route('laboratory.samples.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2 bg-[#22c6ab] text-white rounded-lg hover:bg-[#22c6ab]/90 transition">
                        Start Processing
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Processing Info -->
    @if(in_array($labOrder->sample_status, ['processing', 'ready']))
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Sample Processing Information</h2>
        </div>
        <div class="p-6">
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @if($labOrder->sample_collected_at)
                <div>
                    <dt class="text-xs text-gray-500 mb-1">Sample Collected At</dt>
                    <dd class="text-sm text-gray-900">{{ $labOrder->sample_collected_at->format('M d, Y H:i') }}</dd>
                </div>
                @endif
                @if($labOrder->collector)
                <div>
                    <dt class="text-xs text-gray-500 mb-1">Collected By</dt>
                    <dd class="text-sm text-gray-900">{{ $labOrder->collector->name }}</dd>
                </div>
                @endif
            </dl>

            @if($labOrder->sample_status != 'ready')
            <div class="mt-6 pt-6 border-t border-gray-200">
                <a href="{{ route('laboratory.results.enter', $labOrder) }}" class="inline-flex items-center px-6 py-2 bg-[#22c6ab] text-white rounded-lg hover:bg-[#22c6ab]/90 transition">
                    Enter Results
                </a>
            </div>
            @endif
        </div>
    </div>
    @endif
</div>
@endsection
