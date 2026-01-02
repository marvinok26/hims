@extends('layouts.laboratory')

@section('title', 'Enter Results')

@php
    $pageTitle = 'Enter Lab Results';
    $breadcrumbs = [
        ['name' => 'Results', 'url' => route('laboratory.results.index')],
        ['name' => 'Enter Results', 'url' => '#']
    ];
@endphp

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Patient & Test Info -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Lab Order #{{ $labOrder->id }}</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Patient Info -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Patient</h3>
                    <dl class="space-y-2">
                        <div>
                            <dt class="text-xs text-gray-500">Name</dt>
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

                <!-- Test Info -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Test</h3>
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
                        @if($labOrder->labTest->unit_of_measure)
                        <div>
                            <dt class="text-xs text-gray-500">Unit of Measure</dt>
                            <dd class="text-sm text-gray-900">{{ $labOrder->labTest->unit_of_measure }}</dd>
                        </div>
                        @endif
                        @endif
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Result Entry Form -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Enter Results</h2>
        </div>
        <form method="POST" action="{{ route('laboratory.results.save', $labOrder) }}" class="p-6">
            @csrf

            <div class="space-y-6">
                <!-- Full Result Text -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Lab Results <span class="text-[#ef6e6e]">*</span>
                    </label>
                    <textarea name="results" rows="12" required placeholder="Enter the complete test results here...&#10;&#10;For complex tests with multiple parameters, include all values and interpretations.&#10;&#10;Example for CBC:&#10;WBC: 7.5 x10³/µL (Normal: 4-11)&#10;RBC: 4.8 x10⁶/µL (Normal: 4.5-5.5)&#10;Hemoglobin: 13.5 g/dL&#10;...&#10;&#10;Interpretation: All parameters within normal limits"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('results') border-[#ef6e6e] @enderror">{{ old('results', $labOrder->results) }}</textarea>
                    @error('results')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Include complete results, all parameters, normal ranges, and clinical interpretation</p>
                </div>
            </div>

            <div class="flex items-center justify-end space-x-3 mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('laboratory.results.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                    Save Draft
                </button>
            </div>
        </form>
    </div>

    <!-- Mark as Complete -->
    @if($labOrder->results)
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Mark Results as Complete</h2>
        </div>
        <form method="POST" action="{{ route('laboratory.results.complete', $labOrder) }}" class="p-6">
            @csrf

            <div class="space-y-6">
                <div class="bg-[#22c6ab]/10 border border-[#22c6ab]/20 rounded-lg p-4">
                    <p class="text-sm text-gray-900">
                        Once marked as complete, the results will be available to the doctor and marked as ready for pickup.
                    </p>
                </div>
            </div>

            <div class="flex items-center justify-end mt-6 pt-6 border-t border-gray-200">
                <button type="submit" class="px-6 py-2 bg-[#22c6ab] text-white rounded-lg hover:bg-[#22c6ab]/90 transition">
                    Mark as Complete
                </button>
            </div>
        </form>
    </div>
    @endif
</div>
@endsection
