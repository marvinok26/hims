@extends('layouts.doctors')

@section('title', 'Edit Consultation')

@php
    $pageTitle = 'Edit Consultation - ' . $consultation->patient->full_name;
    $breadcrumbs = [
        ['name' => 'Consultations', 'url' => route('doctors.consultations.index')],
        ['name' => $consultation->patient->full_name, 'url' => route('doctors.consultations.show', $consultation)],
        ['name' => 'Edit', 'url' => '#']
    ];
@endphp

@section('content')
<div class="space-y-6">
    <!-- Patient Info -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
            <div>
                <span class="text-gray-600">Patient:</span>
                <span class="font-medium text-gray-900 ml-2">{{ $consultation->patient->full_name }}</span>
            </div>
            <div>
                <span class="text-gray-600">Patient ID:</span>
                <span class="font-medium text-gray-900 ml-2">{{ $consultation->patient->patient_id }}</span>
            </div>
            <div>
                <span class="text-gray-600">Date:</span>
                <span class="font-medium text-gray-900 ml-2">{{ $consultation->created_at->format('M d, Y') }}</span>
            </div>
            <div>
                <span class="text-gray-600">Visit:</span>
                <span class="font-medium text-gray-900 ml-2">{{ $consultation->visit->visit_id }}</span>
            </div>
        </div>
    </div>

    <!-- Vitals Summary -->
    @if($consultation->visit->vitals->isNotEmpty())
        @php $vital = $consultation->visit->vitals->first(); @endphp
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Current Vitals</h3>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <p class="text-xs text-gray-600">Blood Pressure</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $vital->blood_pressure }}</p>
                </div>
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <p class="text-xs text-gray-600">Temperature</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $vital->temperature }}°C</p>
                </div>
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <p class="text-xs text-gray-600">Heart Rate</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $vital->heart_rate }} bpm</p>
                </div>
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <p class="text-xs text-gray-600">Weight</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $vital->weight }} kg</p>
                </div>
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <p class="text-xs text-gray-600">Height</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $vital->height }} cm</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Consultation Form -->
    <form action="{{ route('doctors.consultations.update', $consultation) }}" method="POST" class="bg-white rounded-lg shadow p-6 space-y-6">
        @csrf
        @method('PATCH')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label for="presenting_complaint" class="block text-sm font-medium text-gray-700 mb-2">
                    Presenting Complaint
                </label>
                <textarea id="presenting_complaint" name="presenting_complaint" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]" placeholder="Chief complaint...">{{ old('presenting_complaint', $consultation->presenting_complaint) }}</textarea>
                @error('presenting_complaint')
                    <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label for="history_of_presenting_complaint" class="block text-sm font-medium text-gray-700 mb-2">
                    History of Presenting Complaint
                </label>
                <textarea id="history_of_presenting_complaint" name="history_of_presenting_complaint" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]" placeholder="Detailed history...">{{ old('history_of_presenting_complaint', $consultation->history_of_presenting_complaint) }}</textarea>
                @error('history_of_presenting_complaint')
                    <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="past_medical_history" class="block text-sm font-medium text-gray-700 mb-2">
                    Past Medical History
                </label>
                <textarea id="past_medical_history" name="past_medical_history" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]" placeholder="Previous medical conditions...">{{ old('past_medical_history', $consultation->past_medical_history) }}</textarea>
                @error('past_medical_history')
                    <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="previous_medications" class="block text-sm font-medium text-gray-700 mb-2">
                    Previous Medications
                </label>
                <textarea id="previous_medications" name="previous_medications" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]" placeholder="Current or recent medications...">{{ old('previous_medications', $consultation->previous_medications) }}</textarea>
                @error('previous_medications')
                    <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label for="examination_findings" class="block text-sm font-medium text-gray-700 mb-2">
                    Examination Findings
                </label>
                <textarea id="examination_findings" name="examination_findings" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]" placeholder="Physical examination findings...">{{ old('examination_findings', $consultation->examination_findings) }}</textarea>
                @error('examination_findings')
                    <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="diagnosis" class="block text-sm font-medium text-gray-700 mb-2">
                    Diagnosis <span class="text-[#ef6e6e]">*</span>
                </label>
                <textarea id="diagnosis" name="diagnosis" rows="3" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]" placeholder="Primary and differential diagnosis...">{{ old('diagnosis', $consultation->diagnosis) }}</textarea>
                @error('diagnosis')
                    <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="treatment_plan" class="block text-sm font-medium text-gray-700 mb-2">
                    Treatment Plan
                </label>
                <textarea id="treatment_plan" name="treatment_plan" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]" placeholder="Treatment and management plan...">{{ old('treatment_plan', $consultation->treatment_plan) }}</textarea>
                @error('treatment_plan')
                    <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label for="clinical_notes" class="block text-sm font-medium text-gray-700 mb-2">
                    Clinical Notes
                </label>
                <textarea id="clinical_notes" name="clinical_notes" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]" placeholder="Additional clinical notes...">{{ old('clinical_notes', $consultation->clinical_notes) }}</textarea>
                @error('clinical_notes')
                    <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="decision" class="block text-sm font-medium text-gray-700 mb-2">
                    Decision <span class="text-[#ef6e6e]">*</span>
                </label>
                <select id="decision" name="decision" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]">
                    <option value="">Select Decision</option>
                    <option value="pharmacy" {{ old('decision', $consultation->decision) == 'pharmacy' ? 'selected' : '' }}>Pharmacy</option>
                    <option value="laboratory" {{ old('decision', $consultation->decision) == 'laboratory' ? 'selected' : '' }}>Laboratory</option>
                    <option value="admission" {{ old('decision', $consultation->decision) == 'admission' ? 'selected' : '' }}>Admission</option>
                    <option value="discharge" {{ old('decision', $consultation->decision) == 'discharge' ? 'selected' : '' }}>Discharge</option>
                    <option value="refer" {{ old('decision', $consultation->decision) == 'refer' ? 'selected' : '' }}>Refer</option>
                </select>
                @error('decision')
                    <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="decision_notes" class="block text-sm font-medium text-gray-700 mb-2">
                    Decision Notes
                </label>
                <textarea id="decision_notes" name="decision_notes" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]" placeholder="Notes about the decision...">{{ old('decision_notes', $consultation->decision_notes) }}</textarea>
                @error('decision_notes')
                    <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex justify-end space-x-4 pt-4 border-t">
            <a href="{{ route('doctors.consultations.show', $consultation) }}" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2 bg-[#22c6ab] text-white rounded-lg hover:bg-[#22c6ab]/90 transition">
                Update Consultation
            </button>
        </div>
    </form>
</div>
@endsection
