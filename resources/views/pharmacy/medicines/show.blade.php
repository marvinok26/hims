@extends('layouts.pharmacy')

@section('title', 'Medicine Details')

@php
    $pageTitle = 'Medicine Details';
    $breadcrumbs = [
        ['name' => 'Medicines', 'url' => route('pharmacy.medicines.index')],
        ['name' => $medicine->name, 'url' => '#']
    ];
@endphp

@section('content')
<div class="space-y-6">
    <!-- Medicine Info Card -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">{{ $medicine->name }}</h2>
                <p class="text-sm text-gray-500">{{ $medicine->medicine_code }}</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('pharmacy.medicines.edit', $medicine) }}" class="bg-[#22c6ab] text-white px-4 py-2 rounded-lg hover:bg-[#22c6ab]/90 transition">
                    Edit Medicine
                </a>
            </div>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Basic Information -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Basic Information</h3>
                    <dl class="space-y-2">
                        <div>
                            <dt class="text-xs text-gray-500">Medicine Name</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $medicine->name }}</dd>
                        </div>
                        @if($medicine->generic_name)
                        <div>
                            <dt class="text-xs text-gray-500">Generic Name</dt>
                            <dd class="text-sm text-gray-900">{{ $medicine->generic_name }}</dd>
                        </div>
                        @endif
                        @if($medicine->brand_name)
                        <div>
                            <dt class="text-xs text-gray-500">Brand Name</dt>
                            <dd class="text-sm text-gray-900">{{ $medicine->brand_name }}</dd>
                        </div>
                        @endif
                        <div>
                            <dt class="text-xs text-gray-500">Category</dt>
                            <dd class="text-sm text-gray-900">{{ config('hospital.medicine_categories')[$medicine->category] ?? $medicine->category }}</dd>
                        </div>
                        @if($medicine->manufacturer)
                        <div>
                            <dt class="text-xs text-gray-500">Manufacturer</dt>
                            <dd class="text-sm text-gray-900">{{ $medicine->manufacturer }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>

                <!-- Dosage & Form -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Dosage & Form</h3>
                    <dl class="space-y-2">
                        @if($medicine->dosage_form)
                        <div>
                            <dt class="text-xs text-gray-500">Dosage Form</dt>
                            <dd class="text-sm text-gray-900">{{ config('hospital.dosage_forms')[$medicine->dosage_form] ?? $medicine->dosage_form }}</dd>
                        </div>
                        @endif
                        @if($medicine->strength)
                        <div>
                            <dt class="text-xs text-gray-500">Strength</dt>
                            <dd class="text-sm text-gray-900">{{ $medicine->strength }}</dd>
                        </div>
                        @endif
                        <div>
                            <dt class="text-xs text-gray-500">Unit of Measure</dt>
                            <dd class="text-sm text-gray-900">{{ config('hospital.units_of_measure')[$medicine->unit_of_measure] ?? $medicine->unit_of_measure }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500">Requires Prescription</dt>
                            <dd class="text-sm text-gray-900">{{ $medicine->requires_prescription ? 'Yes' : 'No' }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- Stock & Pricing -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Stock & Pricing</h3>
                    <dl class="space-y-2">
                        <div>
                            <dt class="text-xs text-gray-500">Unit Price</dt>
                            <dd class="text-sm font-medium text-gray-900">KSh {{ number_format($medicine->unit_price, 2) }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500">Current Stock</dt>
                            <dd>
                                @if($medicine->isOutOfStock())
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#ef6e6e]/10 text-[#ef6e6e]">
                                        Out of Stock
                                    </span>
                                @elseif($medicine->isLowStock())
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#ffaa2a]/10 text-[#ffaa2a]">
                                        {{ $medicine->stock_quantity }} {{ $medicine->unit_of_measure }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#22c6ab]/10 text-[#22c6ab]">
                                        {{ $medicine->stock_quantity }} {{ $medicine->unit_of_measure }}
                                    </span>
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500">Reorder Level</dt>
                            <dd class="text-sm text-gray-900">{{ $medicine->reorder_level }} {{ $medicine->unit_of_measure }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- Batch & Expiry -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Batch & Expiry</h3>
                    <dl class="space-y-2">
                        @if($medicine->batch_number)
                        <div>
                            <dt class="text-xs text-gray-500">Batch Number</dt>
                            <dd class="text-sm text-gray-900">{{ $medicine->batch_number }}</dd>
                        </div>
                        @endif
                        @if($medicine->expiry_date)
                        <div>
                            <dt class="text-xs text-gray-500">Expiry Date</dt>
                            <dd>
                                @if($medicine->isExpired())
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#ef6e6e]/10 text-[#ef6e6e]">
                                        Expired ({{ $medicine->expiry_date->format('M d, Y') }})
                                    </span>
                                @elseif($medicine->isNearExpiry())
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#ffaa2a]/10 text-[#ffaa2a]">
                                        {{ $medicine->expiry_date->format('M d, Y') }} ({{ $medicine->expiry_date->diffForHumans() }})
                                    </span>
                                @else
                                    <span class="text-sm text-gray-900">{{ $medicine->expiry_date->format('M d, Y') }}</span>
                                @endif
                            </dd>
                        </div>
                        @endif
                    </dl>
                </div>

                <!-- Status -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Status</h3>
                    <dl class="space-y-2">
                        <div>
                            <dt class="text-xs text-gray-500">Active Status</dt>
                            <dd>
                                @if($medicine->is_active)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#22c6ab]/10 text-[#22c6ab]">
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        Inactive
                                    </span>
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500">Created</dt>
                            <dd class="text-sm text-gray-900">{{ $medicine->created_at->format('M d, Y H:i') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500">Last Updated</dt>
                            <dd class="text-sm text-gray-900">{{ $medicine->updated_at->format('M d, Y H:i') }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- Additional Information -->
                @if($medicine->description || $medicine->storage_instructions)
                <div class="lg:col-span-3">
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Additional Information</h3>
                    <dl class="space-y-2">
                        @if($medicine->description)
                        <div>
                            <dt class="text-xs text-gray-500">Description</dt>
                            <dd class="text-sm text-gray-900">{{ $medicine->description }}</dd>
                        </div>
                        @endif
                        @if($medicine->storage_instructions)
                        <div>
                            <dt class="text-xs text-gray-500">Storage Instructions</dt>
                            <dd class="text-sm text-gray-900">{{ $medicine->storage_instructions }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Stock Adjustment -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Stock Adjustment</h2>
        </div>
        <div class="p-6">
            <form method="POST" action="{{ route('pharmacy.stock.adjust', $medicine) }}" class="max-w-2xl">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Adjustment Type</label>
                        <select name="adjustment_type" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]">
                            <option value="increase">Increase</option>
                            <option value="decrease">Decrease</option>
                            <option value="set">Set to</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                        <input type="number" name="quantity" min="0" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full bg-[#22c6ab] text-white px-4 py-2 rounded-lg hover:bg-[#22c6ab]/90 transition">
                            Adjust Stock
                        </button>
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Reason</label>
                    <textarea name="reason" rows="2" required
                              placeholder="e.g., Received new stock, Damaged goods, Stock count correction..."
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]"></textarea>
                </div>
            </form>
        </div>
    </div>

    <!-- Audit Log -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Audit Log</h2>
            <p class="text-sm text-gray-500">Complete history of all changes made to this medicine</p>
        </div>
        <div class="p-6">
            @if($auditLogs->isEmpty())
                <p class="text-gray-500 text-center py-4">No audit logs found</p>
            @else
                <div class="space-y-4">
                    @foreach($auditLogs as $log)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-start justify-between mb-2">
                                <div>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($log->action == 'created') bg-[#22c6ab]/10 text-[#22c6ab]
                                        @elseif($log->action == 'updated') bg-gray-100 text-gray-800
                                        @elseif($log->action == 'deleted') bg-[#ef6e6e]/10 text-[#ef6e6e]
                                        @elseif($log->action == 'stock_adjusted') bg-[#ffaa2a]/10 text-[#ffaa2a]
                                        @elseif($log->action == 'dispensed' || $log->action == 'partial_dispensed') bg-[#22c6ab]/10 text-[#22c6ab]
                                        @else bg-gray-100 text-gray-800
                                        @endif">
                                        {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                                    </span>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-900">{{ $log->user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $log->created_at->format('M d, Y H:i') }}</p>
                                </div>
                            </div>

                            @if($log->old_values || $log->new_values)
                                <div class="mt-3 bg-gray-50 rounded-lg p-3">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                                        @if($log->old_values)
                                            <div>
                                                <p class="font-medium text-gray-900 mb-2">Before:</p>
                                                <dl class="space-y-1">
                                                    @foreach($log->old_values as $key => $value)
                                                        <div class="flex justify-between">
                                                            <dt class="text-gray-500">{{ ucfirst(str_replace('_', ' ', $key)) }}:</dt>
                                                            <dd class="text-gray-900 font-medium">{{ is_array($value) ? json_encode($value) : $value }}</dd>
                                                        </div>
                                                    @endforeach
                                                </dl>
                                            </div>
                                        @endif
                                        @if($log->new_values)
                                            <div>
                                                <p class="font-medium text-gray-900 mb-2">After:</p>
                                                <dl class="space-y-1">
                                                    @foreach($log->new_values as $key => $value)
                                                        <div class="flex justify-between">
                                                            <dt class="text-gray-500">{{ ucfirst(str_replace('_', ' ', $key)) }}:</dt>
                                                            <dd class="text-gray-900 font-medium">{{ is_array($value) ? json_encode($value) : $value }}</dd>
                                                        </div>
                                                    @endforeach
                                                </dl>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if($log->notes)
                                <div class="mt-2">
                                    <p class="text-sm text-gray-600"><strong>Notes:</strong> {{ $log->notes }}</p>
                                </div>
                            @endif

                            @if($log->ip_address)
                                <div class="mt-2">
                                    <p class="text-xs text-gray-500">IP: {{ $log->ip_address }}</p>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
