@extends('layouts.app')

@section('title', 'Patients')
@section('page-title', 'Patients')
@section('page-subtitle', 'Search and manage your patient records')

@section('header-actions')
    {{-- ClinicOS Import --}}
    <div x-data="{ open: false }" class="relative">
        <button @click="open=!open"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-gray-300 hover:border-gray-400 text-gray-700 text-sm font-medium rounded-lg transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
            Import MRN
        </button>
        <div x-show="open" @click.outside="open=false" x-cloak
             class="absolute right-0 top-10 z-10 bg-white border border-gray-200 rounded-xl shadow-lg p-4 w-72">
            <p class="text-xs text-gray-500 mb-2">Enter a ClinicOS MRN to import patient data:</p>
            <form method="POST" action="{{ route('patients.import') }}" class="flex gap-2">
                @csrf
                <input type="text" name="mrn" placeholder="MRN-2024-00001"
                       class="flex-1 px-2.5 py-1.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button class="px-3 py-1.5 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">Import</button>
            </form>
        </div>
    </div>
    <a href="{{ route('patients.create') }}"
       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        New Patient
    </a>
@endsection

@section('content')
<div class="mt-4">

    {{-- Search bar --}}
    <form method="GET" action="{{ route('patients.index') }}" class="mb-4">
        <div class="relative max-w-md">
            <input type="text" name="q" value="{{ $search }}" placeholder="Search by name, MRN, or phone…"
                   class="w-full pl-9 pr-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white">
            <svg class="absolute left-3 top-3 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
            </svg>
            @if($search)
                <a href="{{ route('patients.index') }}" class="absolute right-3 top-3 text-gray-400 hover:text-gray-600">✕</a>
            @endif
        </div>
    </form>

    {{-- Patient list --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        @forelse($patients as $patient)
            <div class="flex items-center gap-4 px-5 py-4 border-b border-gray-50 last:border-0 hover:bg-gray-50 transition-colors">

                {{-- Avatar --}}
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-semibold text-sm flex-shrink-0
                    {{ $patient->gender === 'female' ? 'bg-pink-100 text-pink-700' : 'bg-blue-100 text-blue-700' }}">
                    {{ strtoupper(substr($patient->name, 0, 2)) }}
                </div>

                {{-- Info --}}
                <div class="flex-1 min-w-0">
                    <a href="{{ route('patients.show', $patient) }}"
                       class="text-sm font-semibold text-gray-900 hover:text-blue-600 transition-colors">
                        {{ $patient->name }}
                    </a>
                    <div class="flex items-center gap-3 mt-0.5 flex-wrap">
                        <span class="text-xs text-gray-400">{{ $patient->mrn }}</span>
                        @if($patient->age)
                            <span class="text-xs text-gray-400">{{ $patient->age }} yrs</span>
                        @endif
                        @if($patient->phone)
                            <span class="text-xs text-gray-400">{{ $patient->phone }}</span>
                        @endif
                        @if($patient->hasAllergies())
                            <span class="text-xs px-1.5 py-0.5 bg-red-100 text-red-600 rounded font-medium">⚠ Allergies</span>
                        @endif
                    </div>
                </div>

                {{-- Latest visit --}}
                <div class="text-right hidden md:block">
                    @if($patient->latestVisit)
                        <div class="text-xs text-gray-500">Last visit</div>
                        <div class="text-xs font-medium text-gray-700">{{ $patient->latestVisit->visited_at->format('M j, Y') }}</div>
                    @else
                        <div class="text-xs text-gray-400">No visits yet</div>
                    @endif
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-1.5 flex-shrink-0">
                    <a href="{{ route('visits.create', $patient) }}"
                       class="px-2.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition-colors">
                        New Visit
                    </a>
                    <a href="{{ route('patients.show', $patient) }}"
                       class="px-2.5 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-medium rounded-lg transition-colors">
                        View
                    </a>
                </div>
            </div>
        @empty
            <div class="py-16 text-center">
                <svg class="w-10 h-10 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                @if($search)
                    <p class="text-sm text-gray-500">No patients found for "<strong>{{ $search }}</strong>"</p>
                    <a href="{{ route('patients.index') }}" class="text-sm text-blue-600 hover:underline mt-1 inline-block">Clear search</a>
                @else
                    <p class="text-sm text-gray-500">No patients yet.</p>
                    <a href="{{ route('patients.create') }}" class="text-sm text-blue-600 hover:underline mt-1 inline-block">Create your first patient</a>
                @endif
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $patients->links() }}
    </div>

</div>
@endsection
