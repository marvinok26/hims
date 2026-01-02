@extends('layouts.' . ($portal ?? 'admin'))

@section('title', 'Doctors')

@php
    $pageTitle = 'Doctors';
    $breadcrumbs = [
        ['name' => 'Home', 'url' => $portal === 'reception' ? route('reception.dashboard') : ($portal === 'triage' ? route('triage.dashboard') : route('dashboard'))],
        ['name' => 'Doctors', 'url' => '#']
    ];
@endphp

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-semibold">Doctors</h1>
    </div>

    @if($doctors->count() > 0)
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Name
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Email
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Role
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Speciality
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($doctors as $doctor)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 bg-[#22c6ab] rounded-full flex items-center justify-center text-white font-semibold">
                                        {{ substr($doctor->name, 0, 1) }}
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $doctor->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $doctor->email }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 capitalize">
                                {{ str_replace('_', ' ', $doctor->role) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                General Medicine
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 text-xs font-medium rounded-full bg-green-500 text-white">Available</span>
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
                    onchange="window.location.href='{{ $portal === 'triage' ? route('triage.doctors.index') : route('doctors.index') }}?per_page=' + this.value"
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
                @if ($doctors->onFirstPage())
                    <span class="px-3 py-1 text-sm text-gray-400 border border-gray-200 rounded-md cursor-not-allowed">Previous</span>
                @else
                    <a href="{{ $doctors->previousPageUrl() }}&per_page={{ request('per_page', 10) }}" class="px-3 py-1 text-sm text-gray-700 border border-gray-300 rounded-md hover:bg-[#22c6ab] hover:text-white transition">Previous</a>
                @endif

                @foreach ($doctors->getUrlRange(1, $doctors->lastPage()) as $page => $url)
                    @if ($page == $doctors->currentPage())
                        <span class="px-3 py-1 text-sm bg-[#22c6ab] text-white border border-[#22c6ab] rounded-md">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}&per_page={{ request('per_page', 10) }}" class="px-3 py-1 text-sm text-gray-700 border border-gray-300 rounded-md hover:bg-[#22c6ab] hover:text-white transition">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($doctors->hasMorePages())
                    <a href="{{ $doctors->nextPageUrl() }}&per_page={{ request('per_page', 10) }}" class="px-3 py-1 text-sm text-gray-700 border border-gray-300 rounded-md hover:bg-[#22c6ab] hover:text-white transition">Next</a>
                @else
                    <span class="px-3 py-1 text-sm text-gray-400 border border-gray-200 rounded-md cursor-not-allowed">Next</span>
                @endif
            </div>
        </div>
    @else
        <div class="bg-white shadow-md rounded-lg p-12 text-center">
            <p class="text-gray-500 mb-4">No doctors found.</p>
        </div>
    @endif
</div>
@endsection
