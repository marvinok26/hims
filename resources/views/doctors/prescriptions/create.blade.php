@extends('layouts.doctors')

@section('title', 'Add Prescription')

@php
    $pageTitle = 'Add Prescription';
    $breadcrumbs = [
        ['name' => 'Consultations', 'url' => route('doctors.consultations.index')],
        ['name' => 'Consultation', 'url' => route('doctors.consultations.show', $consultation)],
        ['name' => 'Add Prescription', 'url' => '#']
    ];
@endphp

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">New Prescription</h2>
            <p class="text-sm text-gray-500 mt-1">
                Patient: {{ $consultation->patient->first_name }} {{ $consultation->patient->last_name }} ({{ $consultation->patient->patient_number }})
            </p>
        </div>

        <form method="POST" action="{{ route('doctors.prescriptions.store') }}" class="p-6" x-data="prescriptionForm()">
            @csrf
            <input type="hidden" name="consultation_id" value="{{ $consultation->id }}">
            <input type="hidden" name="medicine_id" x-model="selectedMedicine ? selectedMedicine.id : ''">

            <div class="space-y-6">
                <!-- Medicine Search -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Medicine <span class="text-[#ef6e6e]">*</span>
                    </label>
                    <div class="relative">
                        <input
                            type="text"
                            x-model="searchQuery"
                            @input.debounce.300ms="searchMedicines()"
                            @focus="showResults = true"
                            placeholder="Search by medicine name, generic name, or code..."
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]">

                        <!-- Search Results Dropdown -->
                        <div
                            x-show="showResults && searchResults.length > 0"
                            @click.away="showResults = false"
                            class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-96 overflow-y-auto">
                            <template x-for="medicine in searchResults" :key="medicine.id">
                                <div
                                    @click="selectMedicine(medicine)"
                                    class="p-4 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-0">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <h4 class="text-sm font-semibold text-gray-900" x-text="medicine.name"></h4>
                                            <p class="text-xs text-gray-500" x-text="medicine.generic_name"></p>
                                            <p class="text-xs text-gray-400" x-text="medicine.medicine_code"></p>
                                            <template x-if="medicine.strength || medicine.dosage_form">
                                                <p class="text-xs text-gray-600 mt-1">
                                                    <span x-text="medicine.strength"></span>
                                                    <span x-show="medicine.strength && medicine.dosage_form"> - </span>
                                                    <span x-text="medicine.dosage_form"></span>
                                                </p>
                                            </template>
                                        </div>
                                        <div class="ml-4 text-right">
                                            <template x-if="medicine.is_out_of_stock">
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-[#ef6e6e]/10 text-[#ef6e6e]">
                                                    Out of Stock
                                                </span>
                                            </template>
                                            <template x-if="!medicine.is_out_of_stock && medicine.is_low_stock">
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-[#ffaa2a]/10 text-[#ffaa2a]">
                                                    Low Stock (<span x-text="medicine.stock_quantity"></span>)
                                                </span>
                                            </template>
                                            <template x-if="!medicine.is_out_of_stock && !medicine.is_low_stock">
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-[#22c6ab]/10 text-[#22c6ab]">
                                                    In Stock (<span x-text="medicine.stock_quantity"></span>)
                                                </span>
                                            </template>
                                            <p class="text-xs text-gray-500 mt-1">KSh <span x-text="medicine.unit_price"></span></p>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Selected Medicine Display -->
                        <div x-show="selectedMedicine" class="mt-3 p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h4 class="text-sm font-semibold text-gray-900" x-text="selectedMedicine ? selectedMedicine.name : ''"></h4>
                                    <p class="text-xs text-gray-500" x-text="selectedMedicine ? selectedMedicine.generic_name : ''"></p>
                                    <p class="text-xs text-gray-400" x-text="selectedMedicine ? selectedMedicine.medicine_code : ''"></p>
                                </div>
                                <button type="button" @click="clearMedicine()" class="text-[#ef6e6e] hover:text-[#ef6e6e]/80 text-sm">
                                    Clear
                                </button>
                            </div>
                            <div class="mt-3 grid grid-cols-3 gap-4 text-xs">
                                <div>
                                    <span class="text-gray-600">Stock:</span>
                                    <span class="ml-2 font-medium" x-text="selectedMedicine ? selectedMedicine.stock_quantity + ' ' + selectedMedicine.unit_of_measure : ''"></span>
                                </div>
                                <div>
                                    <span class="text-gray-600">Price:</span>
                                    <span class="ml-2 font-medium">KSh <span x-text="selectedMedicine ? selectedMedicine.unit_price : ''"></span></span>
                                </div>
                                <div>
                                    <span class="text-gray-600">Status:</span>
                                    <template x-if="selectedMedicine && selectedMedicine.is_in_stock">
                                        <span class="ml-2 font-medium text-[#22c6ab]">Available</span>
                                    </template>
                                    <template x-if="selectedMedicine && !selectedMedicine.is_in_stock">
                                        <span class="ml-2 font-medium text-[#ef6e6e]">Out of Stock</span>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Manual Entry -->
                    <div class="mt-3">
                        <label class="flex items-center">
                            <input type="checkbox" x-model="manualEntry" class="w-4 h-4 text-[#22c6ab] border-gray-300 rounded focus:ring-[#22c6ab]">
                            <span class="ml-2 text-sm text-gray-700">Enter medicine manually (not in inventory)</span>
                        </label>
                    </div>

                    <div x-show="manualEntry" class="mt-3">
                        <input
                            type="text"
                            name="medicine_name"
                            x-model="manualMedicineName"
                            placeholder="Enter medicine name..."
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]">
                    </div>

                    <input type="hidden" name="medicine_name" :value="selectedMedicine ? selectedMedicine.name : manualMedicineName">
                    @error('medicine_name')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Prescription Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Dosage <span class="text-[#ef6e6e]">*</span>
                        </label>
                        <input type="text" name="dosage" value="{{ old('dosage') }}" required
                               placeholder="e.g., 500mg"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('dosage') border-[#ef6e6e] @enderror">
                        @error('dosage')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Frequency <span class="text-[#ef6e6e]">*</span>
                        </label>
                        <input type="text" name="frequency" value="{{ old('frequency') }}" required
                               placeholder="e.g., Twice daily"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('frequency') border-[#ef6e6e] @enderror">
                        @error('frequency')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Duration <span class="text-[#ef6e6e]">*</span>
                        </label>
                        <input type="text" name="duration" value="{{ old('duration') }}" required
                               placeholder="e.g., 7 days"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('duration') border-[#ef6e6e] @enderror">
                        @error('duration')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Quantity <span class="text-[#ef6e6e]">*</span>
                        </label>
                        <input type="number" name="quantity_prescribed" value="{{ old('quantity_prescribed') }}" required min="1"
                               placeholder="e.g., 14"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('quantity_prescribed') border-[#ef6e6e] @enderror">
                        @error('quantity_prescribed')
                            <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Instructions
                    </label>
                    <textarea name="instructions" rows="3"
                              placeholder="e.g., Take with food, Complete the full course..."
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab] @error('instructions') border-[#ef6e6e] @enderror">{{ old('instructions') }}</textarea>
                    @error('instructions')
                        <p class="mt-1 text-sm text-[#ef6e6e]">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Form Actions -->
            <div class="mt-6 pt-6 border-t border-gray-200 flex items-center justify-end space-x-3">
                <a href="{{ route('doctors.consultations.show', $consultation) }}" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="bg-[#22c6ab] text-white px-6 py-2 rounded-lg hover:bg-[#22c6ab]/90 transition">
                    Add Prescription
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function prescriptionForm() {
    return {
        searchQuery: '',
        searchResults: [],
        showResults: false,
        selectedMedicine: null,
        manualEntry: false,
        manualMedicineName: '',

        async searchMedicines() {
            if (this.searchQuery.length < 2) {
                this.searchResults = [];
                return;
            }

            try {
                const response = await fetch(`{{ route('doctors.prescriptions.search-medicines') }}?query=${encodeURIComponent(this.searchQuery)}`);
                this.searchResults = await response.json();
            } catch (error) {
                console.error('Error searching medicines:', error);
            }
        },

        selectMedicine(medicine) {
            this.selectedMedicine = medicine;
            this.searchQuery = medicine.name;
            this.showResults = false;
            this.manualEntry = false;
            this.manualMedicineName = '';
        },

        clearMedicine() {
            this.selectedMedicine = null;
            this.searchQuery = '';
            this.searchResults = [];
        }
    };
}
</script>
@endsection
