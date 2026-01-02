@extends('layouts.triage')

@section('title', 'Record Vitals')

@php
    $pageTitle = 'Record Vitals - ' . $patient->full_name;
    $breadcrumbs = [
        ['name' => 'Triage', 'url' => route('triage.queue.index')],
        ['name' => 'Record Vitals', 'url' => '#']
    ];
@endphp

@section('content')
<div class="max-w-4xl mx-auto">
    <form action="{{ route('triage.patient.store', $patient) }}" method="POST" class="bg-white shadow-md rounded-lg p-6">
        @csrf

        @if($visit)
            <input type="hidden" name="visit_id" value="{{ $visit->id }}">
        @endif

        <div class="space-y-6">
            <!-- Blood Pressure Section -->
            <div class="border-b pb-4">
                <h2 class="text-xl font-semibold mb-4 text-[#22c6ab]">Blood Pressure</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="blood_pressure_systolic" class="block text-sm font-medium text-gray-700 mb-1">
                            Systolic (mmHg)
                        </label>
                        <input type="number" name="blood_pressure_systolic" id="blood_pressure_systolic"
                            value="{{ old('blood_pressure_systolic') }}" min="0" max="300" step="1"
                            placeholder="120"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('blood_pressure_systolic') border-[#ef6e6e] @enderror">
                        @error('blood_pressure_systolic')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="blood_pressure_diastolic" class="block text-sm font-medium text-gray-700 mb-1">
                            Diastolic (mmHg)
                        </label>
                        <input type="number" name="blood_pressure_diastolic" id="blood_pressure_diastolic"
                            value="{{ old('blood_pressure_diastolic') }}" min="0" max="200" step="1"
                            placeholder="80"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('blood_pressure_diastolic') border-[#ef6e6e] @enderror">
                        @error('blood_pressure_diastolic')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Vital Signs Section -->
            <div class="border-b pb-4">
                <h2 class="text-xl font-semibold mb-4 text-[#22c6ab]">Vital Signs</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="heart_rate" class="block text-sm font-medium text-gray-700 mb-1">
                            Heart Rate (bpm)
                        </label>
                        <input type="number" name="heart_rate" id="heart_rate"
                            value="{{ old('heart_rate') }}" min="0" max="300" step="1"
                            placeholder="72"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('heart_rate') border-[#ef6e6e] @enderror">
                        @error('heart_rate')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="temperature" class="block text-sm font-medium text-gray-700 mb-1">
                            Temperature (°C)
                        </label>
                        <input type="number" name="temperature" id="temperature"
                            value="{{ old('temperature') }}" min="30" max="45" step="0.1"
                            placeholder="37.0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('temperature') border-[#ef6e6e] @enderror">
                        @error('temperature')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="respiratory_rate" class="block text-sm font-medium text-gray-700 mb-1">
                            Respiratory Rate (breaths/min)
                        </label>
                        <input type="number" name="respiratory_rate" id="respiratory_rate"
                            value="{{ old('respiratory_rate') }}" min="0" max="100" step="1"
                            placeholder="16"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('respiratory_rate') border-[#ef6e6e] @enderror">
                        @error('respiratory_rate')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="oxygen_saturation" class="block text-sm font-medium text-gray-700 mb-1">
                            Oxygen Saturation (SpO2 %)
                        </label>
                        <input type="number" name="oxygen_saturation" id="oxygen_saturation"
                            value="{{ old('oxygen_saturation') }}" min="0" max="100" step="1"
                            placeholder="98"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('oxygen_saturation') border-[#ef6e6e] @enderror">
                        @error('oxygen_saturation')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Body Measurements Section -->
            <div class="border-b pb-4">
                <h2 class="text-xl font-semibold mb-4 text-[#22c6ab]">Body Measurements</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="weight" class="block text-sm font-medium text-gray-700 mb-1">
                            Weight (kg)
                        </label>
                        <input type="number" name="weight" id="weight"
                            value="{{ old('weight') }}" min="0" max="500" step="0.01"
                            placeholder="70.5"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('weight') border-[#ef6e6e] @enderror">
                        @error('weight')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="height" class="block text-sm font-medium text-gray-700 mb-1">
                            Height (cm)
                        </label>
                        <input type="number" name="height" id="height"
                            value="{{ old('height') }}" min="0" max="300" step="0.01"
                            placeholder="170"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('height') border-[#ef6e6e] @enderror">
                        @error('height')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <p class="text-sm text-gray-500 mt-2">BMI will be calculated automatically</p>
            </div>

            <!-- Notes Section -->
            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">
                    Notes
                </label>
                <textarea name="notes" id="notes" rows="3"
                    placeholder="Any additional observations or notes..."
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('notes') border-[#ef6e6e] @enderror">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('triage.queue.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2 bg-[#22c6ab] text-white rounded-md hover:bg-[#22c6ab]/90 transition">
                Save Vitals
            </button>
        </div>
    </form>
</div>
@endsection
