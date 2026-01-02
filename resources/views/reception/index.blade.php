@extends('layouts.reception')

@section('title', 'Patient List')

@php
    $pageTitle = 'Patients';
    $breadcrumbs = [
        ['name' => 'Patients', 'url' => route('reception.patients.index')],
        ['name' => 'All Patients', 'url' => '#']
    ];
@endphp

@section('content')
<div class="mb-4 flex justify-end">
    <a href="{{ route('reception.patients.create') }}" class="bg-[#22c6ab] text-white px-6 py-2 rounded-lg hover:bg-[#22c6ab]/90 transition">
        + Register New Patient
    </a>
</div>

<div class="max-w-7xl mx-auto">
    @if($patients->count() > 0)
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Patient ID
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Name
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Phone
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Gender
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Visits
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Last Visit
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($patients as $patient)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $patient->patient_id }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $patient->full_name }}</div>
                                <div class="text-sm text-gray-500">{{ $patient->date_of_birth->format('Y-m-d') }} ({{ $patient->date_of_birth->age }} years)</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $patient->full_phone }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 capitalize">
                                {{ $patient->gender }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-[#22c6ab]/10 text-[#22c6ab]">
                                    {{ $patient->visits->count() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($patient->visits->count() > 0)
                                    {{ $patient->visits->first()->visit_date->diffForHumans() }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="{{ route('reception.patients.show', $patient) }}" class="text-[#22c6ab] hover:text-[#22c6ab]/80">View</a>
                                <a href="{{ route('reception.visit.create', $patient) }}" class="text-[#ffaa2a] hover:text-[#ffaa2a]/80">New Visit</a>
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
                    onchange="window.location.href='{{ route('reception.patients.index') }}?per_page=' + this.value"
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
                @if ($patients->onFirstPage())
                    <span class="px-3 py-1 text-sm text-gray-400 border border-gray-200 rounded-md cursor-not-allowed">Previous</span>
                @else
                    <a href="{{ $patients->previousPageUrl() }}&per_page={{ request('per_page', 10) }}" class="px-3 py-1 text-sm text-gray-700 border border-gray-300 rounded-md hover:bg-[#22c6ab] hover:text-white transition">Previous</a>
                @endif

                @foreach ($patients->getUrlRange(1, $patients->lastPage()) as $page => $url)
                    @if ($page == $patients->currentPage())
                        <span class="px-3 py-1 text-sm bg-[#22c6ab] text-white border border-[#22c6ab] rounded-md">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}&per_page={{ request('per_page', 10) }}" class="px-3 py-1 text-sm text-gray-700 border border-gray-300 rounded-md hover:bg-[#22c6ab] hover:text-white transition">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($patients->hasMorePages())
                    <a href="{{ $patients->nextPageUrl() }}&per_page={{ request('per_page', 10) }}" class="px-3 py-1 text-sm text-gray-700 border border-gray-300 rounded-md hover:bg-[#22c6ab] hover:text-white transition">Next</a>
                @else
                    <span class="px-3 py-1 text-sm text-gray-400 border border-gray-200 rounded-md cursor-not-allowed">Next</span>
                @endif
            </div>
        </div>
    @else
        <div class="bg-white shadow-md rounded-lg p-12 text-center">
            <p class="text-gray-500 mb-4">No patients registered yet.</p>
            <a href="{{ route('reception.patients.create') }}" class="inline-block bg-[#22c6ab] text-white px-6 py-2 rounded-md hover:bg-[#22c6ab]/90 transition">
                Register First Patient
            </a>
        </div>
    @endif
</div>
@endsection
