@extends('layouts.laboratory')

@section('title', 'Edit Lab Test')

@php
    $pageTitle = 'Edit Lab Test';
    $breadcrumbs = [
        ['name' => 'Test Catalog', 'url' => route('laboratory.tests.index')],
        ['name' => $labTest->test_name, 'url' => route('laboratory.tests.show', $labTest)],
        ['name' => 'Edit', 'url' => '#']
    ];
@endphp

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Edit Lab Test - {{ $labTest->test_code }}</h2>
        </div>

        <form method="POST" action="{{ route('laboratory.tests.update', $labTest) }}" class="p-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Basic Information -->
                <div class="md:col-span-2">
                    <h3 class="text-md font-semibold text-gray-900 mb-4">Basic Information</h3>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Test Name <span class="text-[#ef6e6e]">*</span>
                    </label>
                    <input type="text" name="test_name" value="{{ old('test_name', $labTest->test_name) }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('test_name') border-[#ef6e6e] @enderror">
                    @error('test_name')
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
                        @foreach($categories as $key => $label)
                            <option value="{{ $key }}" {{ old('category', $labTest->category) == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('category')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Description
                    </label>
                    <textarea name="description" rows="3"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('description') border-[#ef6e6e] @enderror">{{ old('description', $labTest->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Pricing and Sample -->
                <div class="md:col-span-2 mt-4">
                    <h3 class="text-md font-semibold text-gray-900 mb-4">Pricing & Sample Information</h3>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Price (KSh) <span class="text-[#ef6e6e]">*</span>
                    </label>
                    <input type="number" name="price" value="{{ old('price', $labTest->price) }}" step="0.01" min="0" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('price') border-[#ef6e6e] @enderror">
                    @error('price')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Sample Type
                    </label>
                    <select name="sample_type"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('sample_type') border-[#ef6e6e] @enderror">
                        <option value="">Select Sample Type</option>
                        @foreach($sampleTypes as $key => $label)
                            <option value="{{ $key }}" {{ old('sample_type', $labTest->sample_type) == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('sample_type')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Turnaround Time (hours)
                    </label>
                    <input type="number" name="turnaround_time" value="{{ old('turnaround_time', $labTest->turnaround_time) }}" min="0"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('turnaround_time') border-[#ef6e6e] @enderror">
                    @error('turnaround_time')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="requires_fasting" value="1" {{ old('requires_fasting', $labTest->requires_fasting) ? 'checked' : '' }}
                               class="w-4 h-4 text-[#22c6ab] border-gray-300 rounded focus:ring-[#22c6ab]">
                        <span class="text-sm font-medium text-gray-700">Requires Fasting</span>
                    </label>
                </div>

                <!-- Normal Range -->
                <div class="md:col-span-2 mt-4">
                    <h3 class="text-md font-semibold text-gray-900 mb-4">Normal Range</h3>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Unit of Measure
                    </label>
                    <input type="text" name="unit_of_measure" value="{{ old('unit_of_measure', $labTest->unit_of_measure) }}" placeholder="e.g., mg/dL, mmol/L, %"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('unit_of_measure') border-[#ef6e6e] @enderror">
                    @error('unit_of_measure')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Normal Range Min
                        </label>
                        <input type="text" name="normal_range_min" value="{{ old('normal_range_min', $labTest->normal_range_min) }}" placeholder="e.g., 70"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('normal_range_min') border-[#ef6e6e] @enderror">
                        @error('normal_range_min')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Normal Range Max
                        </label>
                        <input type="text" name="normal_range_max" value="{{ old('normal_range_max', $labTest->normal_range_max) }}" placeholder="e.g., 100"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('normal_range_max') border-[#ef6e6e] @enderror">
                        @error('normal_range_max')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Normal Range Text
                    </label>
                    <textarea name="normal_range_text" rows="2" placeholder="For complex ranges, e.g., WBC: 4-11, RBC: 4.5-5.5, etc."
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('normal_range_text') border-[#ef6e6e] @enderror">{{ old('normal_range_text', $labTest->normal_range_text) }}</textarea>
                    @error('normal_range_text')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Use this field for complex ranges with multiple parameters</p>
                </div>

                <!-- Instructions -->
                <div class="md:col-span-2 mt-4">
                    <h3 class="text-md font-semibold text-gray-900 mb-4">Sample & Preparation Instructions</h3>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Preparation Instructions
                    </label>
                    <textarea name="preparation_instructions" rows="3" placeholder="e.g., Fast for 8-12 hours before test..."
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('preparation_instructions') border-[#ef6e6e] @enderror">{{ old('preparation_instructions', $labTest->preparation_instructions) }}</textarea>
                    @error('preparation_instructions')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Sample Requirements
                    </label>
                    <textarea name="sample_requirements" rows="2" placeholder="e.g., 3ml EDTA blood, collected in purple top tube..."
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('sample_requirements') border-[#ef6e6e] @enderror">{{ old('sample_requirements', $labTest->sample_requirements) }}</textarea>
                    @error('sample_requirements')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div class="md:col-span-2 mt-4">
                    <h3 class="text-md font-semibold text-gray-900 mb-4">Status</h3>
                </div>

                <div>
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $labTest->is_active) ? 'checked' : '' }}
                               class="w-4 h-4 text-[#22c6ab] border-gray-300 rounded focus:ring-[#22c6ab]">
                        <span class="text-sm font-medium text-gray-700">Test is Active</span>
                    </label>
                    <p class="mt-1 text-xs text-gray-500">Inactive tests won't be available for new orders</p>
                </div>
            </div>

            <div class="flex items-center justify-end space-x-3 mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('laboratory.tests.show', $labTest) }}" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-[#22c6ab] text-white rounded-lg hover:bg-[#22c6ab]/90 transition">
                    Update Lab Test
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
