@extends('layouts.reception')

@section('title', 'Register New Patient')

@php
    $pageTitle = 'Register New Patient';
    $breadcrumbs = [
        ['name' => 'Patients', 'url' => route('reception.patients.index')],
        ['name' => 'Register New Patient', 'url' => '#']
    ];
@endphp

@section('content')
<div class="max-w-4xl mx-auto">
    <form action="{{ route('reception.patients.store') }}" method="POST" class="bg-white shadow-md rounded-lg p-6">
        @csrf

        <div class="space-y-6">
            <div class="border-b pb-4">
                <h2 class="text-xl font-semibold mb-4">Personal Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">
                            First Name <span class="text-[#ef6e6e]">*</span>
                        </label>
                        <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('first_name') border-[#ef6e6e] @enderror">
                        @error('first_name')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">
                            Last Name <span class="text-[#ef6e6e]">*</span>
                        </label>
                        <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('last_name') border-[#ef6e6e] @enderror">
                        @error('last_name')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="date_of_birth" class="block text-sm font-medium text-gray-700 mb-1">
                            Date of Birth <span class="text-[#ef6e6e]">*</span>
                        </label>
                        <input type="date" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth') }}" required max="{{ date('Y-m-d') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('date_of_birth') border-[#ef6e6e] @enderror">
                        @error('date_of_birth')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="gender" class="block text-sm font-medium text-gray-700 mb-1">
                            Gender <span class="text-[#ef6e6e]">*</span>
                        </label>
                        <select name="gender" id="gender" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('gender') border-[#ef6e6e] @enderror">
                            <option value="">Select Gender</option>
                            @foreach($genderOptions as $value => $label)
                                <option value="{{ $value }}" {{ old('gender') == $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('gender')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="border-b pb-4">
                <h2 class="text-xl font-semibold mb-4">Contact Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="phone_number" class="block text-sm font-medium text-gray-700 mb-1">
                            Phone Number <span class="text-[#ef6e6e]">*</span>
                        </label>
                        <div class="flex gap-2">
                            <select name="country_code" id="country_code" required
                                class="w-32 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab]">
                                <option value="+254" {{ old('country_code', '+254') == '+254' ? 'selected' : '' }}>+254 (KE)</option>
                                <option value="+255" {{ old('country_code') == '+255' ? 'selected' : '' }}>+255 (TZ)</option>
                                <option value="+256" {{ old('country_code') == '+256' ? 'selected' : '' }}>+256 (UG)</option>
                                <option value="+250" {{ old('country_code') == '+250' ? 'selected' : '' }}>+250 (RW)</option>
                                <option value="+1" {{ old('country_code') == '+1' ? 'selected' : '' }}>+1 (US/CA)</option>
                                <option value="+44" {{ old('country_code') == '+44' ? 'selected' : '' }}>+44 (UK)</option>
                            </select>
                            <input type="tel" name="phone_number" id="phone_number" value="{{ old('phone_number') }}" required
                                placeholder="712345678"
                                class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('phone_number') border-[#ef6e6e] @enderror">
                        </div>
                        @error('phone_number')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                        @error('country_code')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                            Email Address
                        </label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                            placeholder="patient@example.com"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('email') border-[#ef6e6e] @enderror">
                        @error('email')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-1">
                            Address
                        </label>
                        <textarea name="address" id="address" rows="2"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('address') border-[#ef6e6e] @enderror">{{ old('address') }}</textarea>
                        @error('address')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="border-b pb-4">
                <h2 class="text-xl font-semibold mb-4">Emergency Contact</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="emergency_contact_name" class="block text-sm font-medium text-gray-700 mb-1">
                            Emergency Contact Name
                        </label>
                        <input type="text" name="emergency_contact_name" id="emergency_contact_name" value="{{ old('emergency_contact_name') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('emergency_contact_name') border-[#ef6e6e] @enderror">
                        @error('emergency_contact_name')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="emergency_contact_phone" class="block text-sm font-medium text-gray-700 mb-1">
                            Emergency Contact Phone
                        </label>
                        <div class="flex gap-2">
                            <select name="emergency_contact_country_code" id="emergency_contact_country_code"
                                class="w-32 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab]">
                                <option value="+254" {{ old('emergency_contact_country_code', '+254') == '+254' ? 'selected' : '' }}>+254 (KE)</option>
                                <option value="+255" {{ old('emergency_contact_country_code') == '+255' ? 'selected' : '' }}>+255 (TZ)</option>
                                <option value="+256" {{ old('emergency_contact_country_code') == '+256' ? 'selected' : '' }}>+256 (UG)</option>
                                <option value="+250" {{ old('emergency_contact_country_code') == '+250' ? 'selected' : '' }}>+250 (RW)</option>
                                <option value="+1" {{ old('emergency_contact_country_code') == '+1' ? 'selected' : '' }}>+1 (US/CA)</option>
                                <option value="+44" {{ old('emergency_contact_country_code') == '+44' ? 'selected' : '' }}>+44 (UK)</option>
                            </select>
                            <input type="tel" name="emergency_contact_phone" id="emergency_contact_phone" value="{{ old('emergency_contact_phone') }}"
                                placeholder="712345678"
                                class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('emergency_contact_phone') border-[#ef6e6e] @enderror">
                        </div>
                        @error('emergency_contact_phone')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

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
                    Notes
                </label>
                <textarea name="notes" id="notes" rows="3"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('notes') border-[#ef6e6e] @enderror">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('reception.patients.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2 bg-[#22c6ab] text-white rounded-md hover:bg-[#22c6ab]/90 transition">
                Register Patient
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
