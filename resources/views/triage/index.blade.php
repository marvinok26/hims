@extends('layouts.triage')

@section('title', 'Triage - Patients Waiting')

@php
    $pageTitle = 'Triage';
    $breadcrumbs = [
        ['name' => 'Home', 'url' => route('dashboard')],
        ['name' => 'Triage', 'url' => '#']
    ];
@endphp

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-[#ffaa2a]">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Waiting</p>
                    <h3 class="text-3xl font-bold text-gray-900">{{ $patientsWaiting->total() }}</h3>
                </div>
                <div class="w-12 h-12 bg-[#ffaa2a]/10 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#ffaa2a]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-[#22c6ab]">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Processed Today</p>
                    <h3 class="text-3xl font-bold text-gray-900">{{ \App\Models\Vital::whereDate('created_at', today())->count() }}</h3>
                </div>
                <div class="w-12 h-12 bg-[#22c6ab]/10 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#22c6ab]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-[#ef6e6e]">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Critical Vitals</p>
                    <h3 class="text-3xl font-bold text-gray-900">0</h3>
                </div>
                <div class="w-12 h-12 bg-[#ef6e6e]/10 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#ef6e6e]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    @if($patientsWaiting->count() > 0)
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Patient ID
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Patient Name
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Visit ID
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Visit Date
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($patientsWaiting as $visit)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $visit->patient->patient_id }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $visit->patient->full_name }}</div>
                                <div class="text-xs text-gray-500">{{ $visit->patient->date_of_birth->age }} years, {{ ucfirst($visit->patient->gender) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $visit->visit_id }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $visit->visit_date->format('M d, Y H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($visit->status == 'pending')
                                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-[#ffaa2a] text-white">Pending</span>
                                @else
                                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-[#22c6ab] text-white">In Progress</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="{{ route('triage.patient.record', $visit->patient) }}" class="inline-flex items-center px-3 py-1 bg-[#22c6ab] text-white rounded-md hover:bg-[#22c6ab]/90 transition">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Record Vitals
                                </a>
                                <a href="{{ route('triage.patient.show', $visit->patient) }}" class="text-[#22c6ab] hover:text-[#22c6ab]/80">View History</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Custom Pagination -->
        <div class="bg-white border-t border-gray-200 px-4 py-3 flex items-center justify-between sm:px-6 mt-4 rounded-b-lg">
            <div class="flex items-center">
                <label for="per_page" class="text-sm text-gray-700 mr-2">Show</label>
                <select
                    id="per_page"
                    name="per_page"
                    onchange="window.location.href='{{ route('triage.queue.index') }}?per_page=' + this.value"
                    class="border border-gray-300 rounded-md text-sm py-1 px-2 focus:outline-none focus:ring-2 focus:ring-[#22c6ab] focus:border-transparent"
                >
                    <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                    <option value="25" {{ request('per_page', 10) == 25 ? 'selected' : '' }}>25</option>
                    <option value="50" {{ request('per_page', 10) == 50 ? 'selected' : '' }}>50</option>
                    <option value="100" {{ request('per_page', 10) == 100 ? 'selected' : '' }}>100</option>
                </select>
                <span class="text-sm text-gray-700 ml-2">entries</span>
            </div>

            <div class="flex items-center space-x-2">
                @if ($patientsWaiting->onFirstPage())
                    <span class="px-3 py-1 text-sm text-gray-400 border border-gray-200 rounded-md cursor-not-allowed">Previous</span>
                @else
                    <a href="{{ $patientsWaiting->previousPageUrl() }}&per_page={{ request('per_page', 10) }}" class="px-3 py-1 text-sm text-gray-700 border border-gray-300 rounded-md hover:bg-[#22c6ab] hover:text-white transition">Previous</a>
                @endif

                @foreach ($patientsWaiting->getUrlRange(1, $patientsWaiting->lastPage()) as $page => $url)
                    @if ($page == $patientsWaiting->currentPage())
                        <span class="px-3 py-1 text-sm bg-[#22c6ab] text-white border border-[#22c6ab] rounded-md">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}&per_page={{ request('per_page', 10) }}" class="px-3 py-1 text-sm text-gray-700 border border-gray-300 rounded-md hover:bg-[#22c6ab] hover:text-white transition">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($patientsWaiting->hasMorePages())
                    <a href="{{ $patientsWaiting->nextPageUrl() }}&per_page={{ request('per_page', 10) }}" class="px-3 py-1 text-sm text-gray-700 border border-gray-300 rounded-md hover:bg-[#22c6ab] hover:text-white transition">Next</a>
                @else
                    <span class="px-3 py-1 text-sm text-gray-400 border border-gray-200 rounded-md cursor-not-allowed">Next</span>
                @endif
            </div>
        </div>
    @else
        <div class="bg-white shadow-md rounded-lg p-12 text-center">
            <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">No Patients Waiting</h3>
            <p class="text-gray-500">All patients have been processed for triage</p>
        </div>
    @endif
</div>
@endsection
