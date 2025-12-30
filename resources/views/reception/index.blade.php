@extends('layouts.app')

@section('title', 'Patient List')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-semibold">Patient List</h1>
        <a href="{{ route('reception.create') }}" class="bg-[#22c6ab] text-white px-6 py-2 rounded-md hover:bg-[#22c6ab]/90 transition">
            Register New Patient
        </a>
    </div>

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
                                <a href="{{ route('reception.show', $patient) }}" class="text-[#22c6ab] hover:text-[#22c6ab]/80">View</a>
                                <a href="{{ route('reception.visit.create', $patient) }}" class="text-[#ffaa2a] hover:text-[#ffaa2a]/80">New Visit</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $patients->links() }}
        </div>
    @else
        <div class="bg-white shadow-md rounded-lg p-12 text-center">
            <p class="text-gray-500 mb-4">No patients registered yet.</p>
            <a href="{{ route('reception.create') }}" class="inline-block bg-[#22c6ab] text-white px-6 py-2 rounded-md hover:bg-[#22c6ab]/90 transition">
                Register First Patient
            </a>
        </div>
    @endif
</div>
@endsection
