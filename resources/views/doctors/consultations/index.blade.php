@extends('layouts.doctors')

@section('title', 'My Consultations')

@php
    $pageTitle = 'Consultations';
    $breadcrumbs = [
        ['name' => 'Consultations', 'url' => '#']
    ];
@endphp

@section('content')
<div class="space-y-6">

    <!-- Consultations List -->
    <div class="bg-white rounded-lg shadow">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Complaint</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Diagnosis</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Decision</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($consultations as $consultation)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $consultation->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('doctors.patients.show', $consultation->patient) }}" class="text-[#22c6ab] hover:underline font-medium">
                                    {{ $consultation->patient->full_name }}
                                </a>
                                <p class="text-xs text-gray-500">{{ $consultation->patient->patient_id }}</p>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ Str::limit($consultation->presenting_complaint ?? 'Not recorded', 40) }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ Str::limit($consultation->diagnosis ?? 'Not recorded', 40) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($consultation->decision)
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                        @if($consultation->decision === 'pharmacy') bg-[#22c6ab]/10 text-[#22c6ab]
                                        @elseif($consultation->decision === 'laboratory') bg-[#ffaa2a]/10 text-[#ffaa2a]
                                        @elseif($consultation->decision === 'admission') bg-[#ef6e6e]/10 text-[#ef6e6e]
                                        @else bg-gray-100 text-gray-800
                                        @endif">
                                        {{ ucfirst($consultation->decision) }}
                                    </span>
                                @else
                                    <span class="text-gray-400 text-xs">No decision</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="{{ route('doctors.consultations.show', $consultation) }}" class="text-[#22c6ab] hover:underline mr-3">
                                    View
                                </a>
                                <a href="{{ route('doctors.consultations.edit', $consultation) }}" class="text-gray-600 hover:underline">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <p class="mt-2 text-gray-500">No consultations found</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($consultations->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-700">Show</span>
                    <select onchange="window.location.href='{{ route('doctors.consultations.index') }}?per_page=' + this.value" class="border border-gray-300 rounded px-2 py-1 text-sm">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                    </select>
                    <span class="text-sm text-gray-700">entries</span>
                </div>

                <div>
                    {{ $consultations->links() }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
