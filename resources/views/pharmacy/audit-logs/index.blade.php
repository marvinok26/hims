@extends('layouts.pharmacy')

@section('title', 'Audit Logs')

@php
    $pageTitle = 'Audit Logs';
    $breadcrumbs = [
        ['name' => 'Audit Logs', 'url' => '#']
    ];
@endphp

@section('content')
<div class="space-y-6">
    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="GET" action="{{ route('pharmacy.audit-logs.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Search Medicine</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Medicine name or code..."
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Action</label>
                <select name="action" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]">
                    <option value="">All Actions</option>
                    <option value="created" {{ request('action') == 'created' ? 'selected' : '' }}>Created</option>
                    <option value="updated" {{ request('action') == 'updated' ? 'selected' : '' }}>Updated</option>
                    <option value="deleted" {{ request('action') == 'deleted' ? 'selected' : '' }}>Deleted</option>
                    <option value="stock_adjusted" {{ request('action') == 'stock_adjusted' ? 'selected' : '' }}>Stock Adjusted</option>
                    <option value="dispensed" {{ request('action') == 'dispensed' ? 'selected' : '' }}>Dispensed</option>
                    <option value="partial_dispensed" {{ request('action') == 'partial_dispensed' ? 'selected' : '' }}>Partial Dispensed</option>
                </select>
            </div>

            <div class="flex items-end space-x-2">
                <button type="submit" class="flex-1 bg-[#22c6ab] text-white px-4 py-2 rounded-lg hover:bg-[#22c6ab]/90 transition">
                    Filter
                </button>
                <a href="{{ route('pharmacy.audit-logs.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                    Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Audit Logs -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Audit Logs ({{ $auditLogs->total() }})</h2>
            <p class="text-sm text-gray-500">Complete history of all medicine inventory changes</p>
        </div>

        <div class="p-6">
            @if($auditLogs->isEmpty())
                <p class="text-gray-500 text-center py-8">No audit logs found</p>
            @else
                <div class="space-y-4">
                    @foreach($auditLogs as $log)
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-2">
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
                                        <h3 class="text-sm font-semibold text-gray-900">
                                            {{ $log->medicine->name ?? 'Medicine Deleted' }}
                                        </h3>
                                        @if($log->medicine)
                                            <span class="text-xs text-gray-500">{{ $log->medicine->medicine_code }}</span>
                                        @endif
                                    </div>
                                    <div class="flex items-center space-x-4 text-sm text-gray-500">
                                        <span>
                                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                            {{ $log->user->name }}
                                        </span>
                                        <span>
                                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            {{ $log->created_at->format('M d, Y H:i') }}
                                        </span>
                                        @if($log->ip_address)
                                        <span>
                                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                                            </svg>
                                            {{ $log->ip_address }}
                                        </span>
                                        @endif
                                    </div>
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
                                <div class="mt-3 bg-gray-50 rounded-lg p-3">
                                    <p class="text-sm text-gray-900"><strong>Notes:</strong> {{ $log->notes }}</p>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Pagination -->
        @if($auditLogs->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $auditLogs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
