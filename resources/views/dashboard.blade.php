@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Good ' . (now()->hour < 12 ? 'morning' : (now()->hour < 17 ? 'afternoon' : 'evening')) . ', ' . (optional(auth()->user())->name ?? 'Doctor'))

@section('header-actions')
    <a href="{{ route('patients.create') }}"
       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        New Patient
    </a>
@endsection

@section('content')

{{-- Stats row --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-4 mb-6">
    @foreach([
        ['label' => 'Total Patients',    'value' => $stats['total_patients'],  'color' => 'blue',   'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
        ['label' => 'Today\'s Visits',   'value' => $stats['today_visits'],    'color' => 'green',  'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
        ['label' => 'Pending Results',   'value' => $stats['pending_results'], 'color' => 'yellow', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['label' => 'Follow-ups (14d)', 'value' => $stats['follow_ups_soon'], 'color' => 'purple', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
    ] as $stat)
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <div class="flex items-center justify-between mb-3">
            <div class="w-9 h-9 bg-{{ $stat['color'] }}-100 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 text-{{ $stat['color'] }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $stat['icon'] }}"/>
                </svg>
            </div>
        </div>
        <div class="text-2xl font-bold text-gray-900">{{ $stat['value'] }}</div>
        <div class="text-xs text-gray-500 mt-0.5">{{ $stat['label'] }}</div>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- Today's visits --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-sm font-semibold text-gray-900">Today's Visits</h2>
            <span class="text-xs text-gray-400">{{ today()->format('D, M j') }}</span>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($todayVisits as $visit)
                <a href="{{ route('visits.edit', $visit) }}" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 transition-colors">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-700 font-semibold text-xs flex-shrink-0">
                        {{ strtoupper(substr(optional($visit->patient)->name ?? '??', 0, 2)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="text-sm font-medium text-gray-900 truncate">{{ optional($visit->patient)->name ?? 'Deleted Patient' }}</div>
                        <div class="text-xs text-gray-400">{{ $visit->visited_at->format('g:i A') }}</div>
                    </div>
                    <span class="text-xs px-2 py-0.5 rounded-full badge-status-{{ $visit->status }}">
                        {{ $visit->status_label }}
                    </span>
                </a>
            @empty
                <div class="px-4 py-8 text-center text-sm text-gray-400">
                    No visits today yet.<br>
                    <a href="{{ route('patients.index') }}" class="text-blue-600 hover:underline">Find a patient</a> to start.
                </div>
            @endforelse
        </div>
    </div>

    {{-- Pending lab results --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-100">
            <h2 class="text-sm font-semibold text-gray-900">Awaiting Lab Results</h2>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($pendingResults as $visit)
                <a href="{{ route('visits.edit', $visit) }}" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 transition-colors">
                    <div class="w-2 h-2 bg-yellow-400 rounded-full flex-shrink-0"></div>
                    <div class="min-w-0 flex-1">
                        <div class="text-sm font-medium text-gray-900 truncate">{{ optional($visit->patient)->name ?? 'Deleted Patient' }}</div>
                        <div class="text-xs text-gray-400">Visit {{ $visit->visited_at->diffForHumans() }}</div>
                    </div>
                </a>
            @empty
                <div class="px-4 py-8 text-center text-sm text-gray-400">No pending results</div>
            @endforelse
        </div>
    </div>

    {{-- Upcoming follow-ups --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-100">
            <h2 class="text-sm font-semibold text-gray-900">Upcoming Follow-ups</h2>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($upcomingFollowUps as $visit)
                <a href="{{ route('patients.show', $visit->patient_id) }}" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 transition-colors">
                    <div class="text-center min-w-[36px]">
                        <div class="text-xs font-bold text-blue-600">{{ $visit->follow_up_date->format('d') }}</div>
                        <div class="text-xs text-gray-400 uppercase">{{ $visit->follow_up_date->format('M') }}</div>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="text-sm font-medium text-gray-900 truncate">{{ optional($visit->patient)->name ?? 'Deleted Patient' }}</div>
                        <div class="text-xs text-gray-400">{{ $visit->follow_up_date->diffForHumans() }}</div>
                    </div>
                </a>
            @empty
                <div class="px-4 py-8 text-center text-sm text-gray-400">No upcoming follow-ups</div>
            @endforelse
        </div>
    </div>

</div>

@endsection
