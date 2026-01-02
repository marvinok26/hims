@extends('layouts.laboratory')

@section('title', 'Lab Test Details')

@php
    $pageTitle = 'Lab Test Details';
    $breadcrumbs = [
        ['name' => 'Test Catalog', 'url' => route('laboratory.tests.index')],
        ['name' => $labTest->test_name, 'url' => '#']
    ];
@endphp

@section('content')
<div class="space-y-6">
    <!-- Test Info Card -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">{{ $labTest->test_name }}</h2>
                <p class="text-sm text-gray-500">{{ $labTest->test_code }}</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('laboratory.tests.edit', $labTest) }}" class="bg-[#22c6ab] text-white px-4 py-2 rounded-lg hover:bg-[#22c6ab]/90 transition">
                    Edit Test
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
                            <dt class="text-xs text-gray-500">Test Name</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $labTest->test_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500">Test Code</dt>
                            <dd class="text-sm text-gray-900">{{ $labTest->test_code }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500">Category</dt>
                            <dd class="text-sm text-gray-900">{{ config('hospital.lab_test_categories')[$labTest->category] ?? $labTest->category }}</dd>
                        </div>
                        @if($labTest->description)
                        <div>
                            <dt class="text-xs text-gray-500">Description</dt>
                            <dd class="text-sm text-gray-900">{{ $labTest->description }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>

                <!-- Sample Information -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Sample Information</h3>
                    <dl class="space-y-2">
                        @if($labTest->sample_type)
                        <div>
                            <dt class="text-xs text-gray-500">Sample Type</dt>
                            <dd class="text-sm text-gray-900">{{ config('hospital.lab_sample_types')[$labTest->sample_type] ?? $labTest->sample_type }}</dd>
                        </div>
                        @endif
                        @if($labTest->sample_requirements)
                        <div>
                            <dt class="text-xs text-gray-500">Sample Requirements</dt>
                            <dd class="text-sm text-gray-900">{{ $labTest->sample_requirements }}</dd>
                        </div>
                        @endif
                        <div>
                            <dt class="text-xs text-gray-500">Fasting Required</dt>
                            <dd>
                                @if($labTest->requires_fasting)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#ffaa2a]/10 text-[#ffaa2a]">
                                        Yes
                                    </span>
                                @else
                                    <span class="text-sm text-gray-500">No</span>
                                @endif
                            </dd>
                        </div>
                        @if($labTest->turnaround_time)
                        <div>
                            <dt class="text-xs text-gray-500">Turnaround Time</dt>
                            <dd class="text-sm text-gray-900">{{ $labTest->turnaround_time }} hours</dd>
                        </div>
                        @endif
                    </dl>
                </div>

                <!-- Pricing -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Pricing</h3>
                    <dl class="space-y-2">
                        <div>
                            <dt class="text-xs text-gray-500">Price</dt>
                            <dd class="text-sm font-medium text-gray-900">KSh {{ number_format($labTest->price, 2) }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- Normal Range -->
                <div class="lg:col-span-3">
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Normal Range</h3>
                    <dl class="space-y-2">
                        @if($labTest->unit_of_measure)
                        <div>
                            <dt class="text-xs text-gray-500">Unit of Measure</dt>
                            <dd class="text-sm text-gray-900">{{ $labTest->unit_of_measure }}</dd>
                        </div>
                        @endif
                        <div>
                            <dt class="text-xs text-gray-500">Normal Range</dt>
                            <dd class="text-sm text-gray-900">{{ $labTest->normal_range }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- Instructions -->
                @if($labTest->preparation_instructions)
                <div class="lg:col-span-3">
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Preparation Instructions</h3>
                    <p class="text-sm text-gray-900">{{ $labTest->preparation_instructions }}</p>
                </div>
                @endif

                <!-- Status -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Status</h3>
                    <dl class="space-y-2">
                        <div>
                            <dt class="text-xs text-gray-500">Active Status</dt>
                            <dd>
                                @if($labTest->is_active)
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
                            <dd class="text-sm text-gray-900">{{ $labTest->created_at->format('M d, Y H:i') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500">Last Updated</dt>
                            <dd class="text-sm text-gray-900">{{ $labTest->updated_at->format('M d, Y H:i') }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Audit Log -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Audit Log</h2>
            <p class="text-sm text-gray-500">Complete history of all changes made to this test</p>
        </div>
        <div class="p-6">
            @if($labTest->auditLogs->isEmpty())
                <p class="text-gray-500 text-center py-4">No audit logs found</p>
            @else
                <div class="space-y-4">
                    @foreach($labTest->auditLogs as $log)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-start justify-between mb-2">
                                <div>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($log->action == 'created') bg-[#22c6ab]/10 text-[#22c6ab]
                                        @elseif($log->action == 'updated') bg-gray-100 text-gray-800
                                        @elseif($log->action == 'deleted') bg-[#ef6e6e]/10 text-[#ef6e6e]
                                        @elseif($log->action == 'restored') bg-[#22c6ab]/10 text-[#22c6ab]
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
