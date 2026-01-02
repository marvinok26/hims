@extends('layouts.admin')

@section('title', 'Dashboard')

@php
    $pageTitle = 'Dashboard';
    $breadcrumbs = [
        ['name' => 'Home', 'url' => route('dashboard')],
        ['name' => 'Dashboard', 'url' => '#']
    ];

    $totalPatients = \App\Models\Patient::count();
    $totalVisits = \App\Models\Visit::count();
    $todayVisits = \App\Models\Visit::whereDate('visit_date', today())->count();
    $totalRevenue = \App\Models\Visit::where('status', 'completed')->sum('amount_paid');
@endphp

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <!-- Patients -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex items-start justify-between mb-4">
            <div>
                <p class="text-sm text-gray-500 mb-2">Patients</p>
                <h3 class="text-4xl font-bold text-gray-900">{{ $totalPatients }}</h3>
            </div>
            <div class="w-14 h-14 bg-pink-50 rounded-full flex items-center justify-center">
                <svg class="w-7 h-7 text-[#ef6e6e]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </div>
        </div>
        <div class="flex items-center text-sm text-green-600">
            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd"></path>
            </svg>
            <span>+20% Increased</span>
        </div>
    </div>

    <!-- Appointments -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex items-start justify-between mb-4">
            <div>
                <p class="text-sm text-gray-500 mb-2">Appointments</p>
                <h3 class="text-4xl font-bold text-gray-900">{{ $totalVisits }}</h3>
            </div>
            <div class="w-14 h-14 bg-teal-50 rounded-full flex items-center justify-center">
                <svg class="w-7 h-7 text-[#22c6ab]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
            </div>
        </div>
        <div class="flex items-center text-sm text-red-600">
            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M12 13a1 1 0 100 2h5a1 1 0 001-1V9a1 1 0 10-2 0v2.586l-4.293-4.293a1 1 0 00-1.414 0L8 9.586 3.707 5.293a1 1 0 00-1.414 1.414l5 5a1 1 0 001.414 0L11 9.414 14.586 13H12z" clip-rule="evenodd"></path>
            </svg>
            <span>-15% Decreased</span>
        </div>
    </div>

    <!-- Total Revenue -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex items-start justify-between mb-4">
            <div>
                <p class="text-sm text-gray-500 mb-2">Total Revenue</p>
                <h3 class="text-4xl font-bold text-gray-900">KSh {{ number_format($totalRevenue, 0) }}</h3>
            </div>
            <div class="w-14 h-14 bg-orange-50 rounded-full flex items-center justify-center">
                <svg class="w-7 h-7 text-[#ffaa2a]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
        <div class="flex items-center text-sm text-green-600">
            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd"></path>
            </svg>
            <span>+10% Increased</span>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Appointments Year by Year -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-lg font-semibold text-[#ef6e6e] mb-4">Appointments Year by Year</h2>
        <div class="h-64 flex items-center justify-center border-2 border-dashed border-gray-200 rounded-lg">
            <p class="text-gray-400">Line Chart Placeholder</p>
        </div>
    </div>

    <!-- Patients Year by Year -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-lg font-semibold text-[#ef6e6e] mb-4">Patients Year by Year</h2>
        <div class="h-64 flex items-center justify-center border-2 border-dashed border-gray-200 rounded-lg">
            <p class="text-gray-400">Bar Chart Placeholder</p>
        </div>
    </div>
</div>

<!-- Appointments Table -->
<div class="bg-white rounded-lg shadow-sm p-6 mb-6">
    <h2 class="text-lg font-semibold text-[#ef6e6e] mb-4">Appointments</h2>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Doctor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Check-Up</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse(\App\Models\Visit::with('patient')->latest()->take(6)->get() as $visit)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $visit->patient->full_name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">Dr. Assigned</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ ucfirst($visit->payment_mode) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $visit->visit_date->format('m-d-Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $visit->visit_date->format('g:iA') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($visit->status == 'completed')
                            <span class="px-3 py-1 text-xs font-medium rounded-full bg-green-500 text-white">Completed</span>
                        @elseif($visit->status == 'pending')
                            <span class="px-3 py-1 text-xs font-medium rounded-full bg-[#ffaa2a] text-white">Pending</span>
                        @elseif($visit->status == 'in_progress')
                            <span class="px-3 py-1 text-xs font-medium rounded-full bg-[#22c6ab] text-white">In Progress</span>
                        @else
                            <span class="px-3 py-1 text-xs font-medium rounded-full bg-red-500 text-white">Cancelled</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">No appointments found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Bottom Widgets -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Appointments Status -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-lg font-semibold text-[#ef6e6e] mb-4">Appointments Status</h2>
        <div class="h-64 flex items-center justify-center">
            <div class="text-center">
                <p class="text-gray-400 mb-2">Donut Chart Placeholder</p>
                <p class="text-sm text-gray-500">Completed: {{ \App\Models\Visit::where('status', 'completed')->count() }}</p>
                <p class="text-sm text-gray-500">Pending: {{ \App\Models\Visit::where('status', 'pending')->count() }}</p>
                <p class="text-sm text-gray-500">In Progress: {{ \App\Models\Visit::where('status', 'in_progress')->count() }}</p>
            </div>
        </div>
    </div>

    <!-- Doctors Availability -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-lg font-semibold text-[#ef6e6e] mb-4">Doctors Availability</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Doctor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Speciality</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Availability</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse(\App\Models\User::where('role', 'doctor')->take(4)->get() as $doctor)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $doctor->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">General</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 text-xs font-medium rounded-full bg-green-500 text-white">Available</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-6 py-4 text-center text-gray-500">No doctors found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
