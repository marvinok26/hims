@extends('layouts.pharmacy')

@section('title', 'Add New Medicine')

@php
    $pageTitle = 'Add New Medicine';
    $breadcrumbs = [
        ['name' => 'Medicines', 'url' => route('pharmacy.medicines.index')],
        ['name' => 'Add New', 'url' => '#']
    ];
@endphp

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Medicine Information</h2>
        </div>

        <form method="POST" action="{{ route('pharmacy.medicines.store') }}" class="p-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Basic Information -->
                <div class="md:col-span-2">
                    <h3 class="text-md font-semibold text-gray-900 mb-4">Basic Information</h3>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Medicine Name <span class="text-[#ef6e6e]">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('name') border-[#ef6e6e] @enderror">
                    @error('name')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Generic Name
                    </label>
                    <input type="text" name="generic_name" value="{{ old('generic_name') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('generic_name') border-[#ef6e6e] @enderror">
                    @error('generic_name')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Brand Name
                    </label>
                    <input type="text" name="brand_name" value="{{ old('brand_name') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('brand_name') border-[#ef6e6e] @enderror">
                    @error('brand_name')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Category <span class="text-[#ef6e6e]">*</span>
                    </label>
                    <select name="category" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('category') border-[#ef6e6e] @enderror">
                        <option value="">Select Category</option>
                        @foreach(config('hospital.medicine_categories') as $key => $label)
                            <option value="{{ $key }}" {{ old('category') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('category')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Manufacturer
                    </label>
                    <input type="text" name="manufacturer" value="{{ old('manufacturer') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('manufacturer') border-[#ef6e6e] @enderror">
                    @error('manufacturer')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Dosage Form
                    </label>
                    <select name="dosage_form"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('dosage_form') border-[#ef6e6e] @enderror">
                        <option value="">Select Form</option>
                        @foreach(config('hospital.dosage_forms') as $key => $label)
                            <option value="{{ $key }}" {{ old('dosage_form') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('dosage_form')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Strength (e.g., 500mg, 10ml)
                    </label>
                    <input type="text" name="strength" value="{{ old('strength') }}"
                           placeholder="e.g., 500mg"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('strength') border-[#ef6e6e] @enderror">
                    @error('strength')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Description
                    </label>
                    <textarea name="description" rows="3"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('description') border-[#ef6e6e] @enderror">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Pricing & Stock -->
                <div class="md:col-span-2 mt-6">
                    <h3 class="text-md font-semibold text-gray-900 mb-4">Pricing & Stock</h3>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Unit Price (KSh) <span class="text-[#ef6e6e]">*</span>
                    </label>
                    <input type="number" step="0.01" name="unit_price" value="{{ old('unit_price') }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('unit_price') border-[#ef6e6e] @enderror">
                    @error('unit_price')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Unit of Measure <span class="text-[#ef6e6e]">*</span>
                    </label>
                    <select name="unit_of_measure" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('unit_of_measure') border-[#ef6e6e] @enderror">
                        @foreach(config('hospital.units_of_measure') as $key => $label)
                            <option value="{{ $key }}" {{ old('unit_of_measure', 'tablets') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('unit_of_measure')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Initial Stock Quantity <span class="text-[#ef6e6e]">*</span>
                    </label>
                    <input type="number" name="stock_quantity" value="{{ old('stock_quantity', 0) }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('stock_quantity') border-[#ef6e6e] @enderror">
                    @error('stock_quantity')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Reorder Level <span class="text-[#ef6e6e]">*</span>
                    </label>
                    <input type="number" name="reorder_level" value="{{ old('reorder_level', 10) }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('reorder_level') border-[#ef6e6e] @enderror">
                    @error('reorder_level')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Alert when stock falls below this level</p>
                </div>

                <!-- Batch & Expiry -->
                <div class="md:col-span-2 mt-6">
                    <h3 class="text-md font-semibold text-gray-900 mb-4">Batch & Expiry</h3>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Batch Number
                    </label>
                    <input type="text" name="batch_number" value="{{ old('batch_number') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('batch_number') border-[#ef6e6e] @enderror">
                    @error('batch_number')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Expiry Date
                    </label>
                    <input type="date" name="expiry_date" value="{{ old('expiry_date') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('expiry_date') border-[#ef6e6e] @enderror">
                    @error('expiry_date')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Storage Instructions
                    </label>
                    <textarea name="storage_instructions" rows="2"
                              placeholder="e.g., Store in a cool, dry place away from direct sunlight"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('storage_instructions') border-[#ef6e6e] @enderror">{{ old('storage_instructions') }}</textarea>
                    @error('storage_instructions')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Additional Settings -->
                <div class="md:col-span-2 mt-6">
                    <h3 class="text-md font-semibold text-gray-900 mb-4">Additional Settings</h3>
                </div>

                <div class="md:col-span-2">
                    <div class="flex items-center space-x-6">
                        <label class="flex items-center">
                            <input type="checkbox" name="requires_prescription" value="1" {{ old('requires_prescription', true) ? 'checked' : '' }}
                                   class="w-4 h-4 text-[#22c6ab] border-gray-300 rounded focus:ring-[#22c6ab]">
                            <span class="ml-2 text-sm text-gray-700">Requires Prescription</span>
                        </label>

                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                                   class="w-4 h-4 text-[#22c6ab] border-gray-300 rounded focus:ring-[#22c6ab]">
                            <span class="ml-2 text-sm text-gray-700">Active</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="mt-6 pt-6 border-t border-gray-200 flex items-center justify-end space-x-3">
                <a href="{{ route('pharmacy.medicines.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="bg-[#22c6ab] text-white px-6 py-2 rounded-lg hover:bg-[#22c6ab]/90 transition">
                    Add Medicine
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
