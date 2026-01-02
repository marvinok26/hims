@extends('layouts.reception')

@section('title', 'New Visit')

@php
    $pageTitle = 'Create New Visit';
    $breadcrumbs = [
        ['name' => 'Patients', 'url' => route('reception.patients.index')],
        ['name' => $patient->full_name, 'url' => route('reception.patients.show', $patient)],
        ['name' => 'New Visit', 'url' => '#']
    ];
@endphp

@section('content')
<div class="max-w-4xl mx-auto">
    <form action="{{ route('reception.visit.store', $patient) }}" method="POST" class="bg-white shadow-md rounded-lg p-6">
        @csrf

        <div class="space-y-6">
            <div class="border-b pb-4">
                <h2 class="text-xl font-semibold mb-4">Payment Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="payment_mode" class="block text-sm font-medium text-gray-700 mb-1">
                            Payment Mode <span class="text-[#ef6e6e]">*</span>
                        </label>
                        <select name="payment_mode" id="payment_mode" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('payment_mode') border-[#ef6e6e] @enderror"
                            onchange="toggleInsuranceFields()">
                            <option value="">Select Payment Mode</option>
                            <option value="cash" {{ old('payment_mode') == 'cash' ? 'selected' : '' }}>Cash</option>
                            <option value="mpesa" {{ old('payment_mode') == 'mpesa' ? 'selected' : '' }}>M-Pesa</option>
                            <option value="insurance" {{ old('payment_mode') == 'insurance' ? 'selected' : '' }}>Insurance</option>
                        </select>
                        @error('payment_mode')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="amount_paid" class="block text-sm font-medium text-gray-700 mb-1">
                            Amount Paid (KES)
                        </label>
                        <input type="number" name="amount_paid" id="amount_paid" value="{{ old('amount_paid', 0) }}" min="0" step="0.01"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('amount_paid') border-[#ef6e6e] @enderror">
                        @error('amount_paid')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div id="insurance_fields" class="mt-4 space-y-4 {{ old('payment_mode') == 'insurance' ? '' : 'hidden' }}">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="insurance_provider" class="block text-sm font-medium text-gray-700 mb-1">
                                Insurance Provider <span class="text-[#ef6e6e]">*</span>
                            </label>
                            <input type="text" name="insurance_provider" id="insurance_provider" value="{{ old('insurance_provider') }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('insurance_provider') border-[#ef6e6e] @enderror">
                            @error('insurance_provider')
                                <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="insurance_number" class="block text-sm font-medium text-gray-700 mb-1">
                                Insurance Number <span class="text-[#ef6e6e]">*</span>
                            </label>
                            <input type="text" name="insurance_number" id="insurance_number" value="{{ old('insurance_number') }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('insurance_number') border-[#ef6e6e] @enderror">
                            @error('insurance_number')
                                <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="insurance_member_name" class="block text-sm font-medium text-gray-700 mb-1">
                                Insurance Member Name <span class="text-[#ef6e6e]">*</span>
                            </label>
                            <input type="text" name="insurance_member_name" id="insurance_member_name" value="{{ old('insurance_member_name') }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('insurance_member_name') border-[#ef6e6e] @enderror">
                            @error('insurance_member_name')
                                <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">
                    Visit Notes
                </label>
                <textarea name="notes" id="notes" rows="4"
                    placeholder="Enter any notes about this visit..."
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('notes') border-[#ef6e6e] @enderror">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('reception.patients.show', $patient) }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2 bg-[#22c6ab] text-white rounded-md hover:bg-[#22c6ab]/90 transition">
                Create Visit
            </button>
        </div>
    </form>
</div>

<script>
function toggleInsuranceFields() {
    const paymentMode = document.getElementById('payment_mode').value;
    const insuranceFields = document.getElementById('insurance_fields');
    const insuranceInputs = insuranceFields.querySelectorAll('input');

    if (paymentMode === 'insurance') {
        insuranceFields.classList.remove('hidden');
        insuranceInputs.forEach(input => input.required = true);
    } else {
        insuranceFields.classList.add('hidden');
        insuranceInputs.forEach(input => input.required = false);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    toggleInsuranceFields();
});
</script>
@endsection
