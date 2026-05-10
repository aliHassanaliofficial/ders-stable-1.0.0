@extends('layouts.app')

@section('title', $patient->name)
@section('page-title', $patient->name)
@section('page-subtitle', $patient->mrn . ($patient->age ? ' · ' . $patient->age . ' years old' : ''))

@section('header-actions')
    <a href="{{ route('visits.create', $patient) }}"
       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        New Visit
    </a>
    <a href="{{ route('patients.edit', $patient) }}"
       class="px-3 py-1.5 bg-white border border-gray-300 hover:border-gray-400 text-gray-700 text-sm font-medium rounded-lg transition-colors">
        Edit
    </a>
@endsection

@section('content')
<div class="mt-4 space-y-5">

    {{-- Patient info card --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5 mb-5">
            <div>
                <div class="text-xs text-gray-400 uppercase font-medium mb-1">Gender</div>
                <div class="text-sm text-gray-900 capitalize">{{ $patient->gender ?? '—' }}</div>
            </div>
            <div>
                <div class="text-xs text-gray-400 uppercase font-medium mb-1">Date of Birth</div>
                <div class="text-sm text-gray-900">{{ $patient->date_of_birth?->format('M j, Y') ?? '—' }}</div>
            </div>
            <div>
                <div class="text-xs text-gray-400 uppercase font-medium mb-1">Blood Type</div>
                <div class="text-sm text-gray-900 font-semibold">{{ $patient->blood_type ?? '—' }}</div>
            </div>
            <div>
                <div class="text-xs text-gray-400 uppercase font-medium mb-1">Phone</div>
                <div class="text-sm text-gray-900">{{ $patient->phone ?? '—' }}</div>
            </div>
        </div>

        {{-- Allergies warning --}}
        @if($patient->hasAllergies())
            <div class="flex items-start gap-3 px-4 py-3 bg-red-50 border border-red-200 rounded-lg mb-4">
                <span class="text-red-500 text-lg leading-none mt-0.5">⚠</span>
                <div>
                    <div class="text-sm font-semibold text-red-700">Known Allergies</div>
                    <div class="text-sm text-red-600">{{ $patient->known_allergies }}</div>
                </div>
            </div>
        @endif

        {{-- Chronic conditions --}}
        @if($patient->chronic_conditions)
            <div class="flex items-start gap-3 px-4 py-3 bg-amber-50 border border-amber-200 rounded-lg">
                <span class="text-amber-500 text-lg leading-none mt-0.5">🩺</span>
                <div>
                    <div class="text-sm font-semibold text-amber-700">Chronic Conditions</div>
                    <div class="text-sm text-amber-600">{{ $patient->chronic_conditions }}</div>
                </div>
            </div>
        @endif
    </div>

    {{-- Visit timeline --}}
    <div>
        <h2 class="text-sm font-semibold text-gray-900 mb-3">Visit History</h2>

        @forelse($visits as $visit)
            <div class="bg-white rounded-xl border border-gray-200 mb-3 overflow-hidden" x-data="{ open: false }">

                {{-- Visit header --}}
                <div class="flex items-center gap-4 px-5 py-4 cursor-pointer hover:bg-gray-50 transition-colors"
                     @click="open=!open">

                    {{-- Date column --}}
                    <div class="text-center min-w-[44px]">
                        <div class="text-sm font-bold text-gray-900">{{ $visit->visited_at->format('d') }}</div>
                        <div class="text-xs text-gray-400 uppercase">{{ $visit->visited_at->format('M Y') }}</div>
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-sm font-semibold text-gray-900 truncate">
                                {{ $visit->diagnosis ?? 'No diagnosis recorded' }}
                            </span>
                            <span class="text-xs px-2 py-0.5 rounded-full badge-status-{{ $visit->status }}">
                                {{ $visit->status_label }}
                            </span>
                            @if($visit->is_follow_up)
                                <span class="text-xs px-2 py-0.5 bg-purple-100 text-purple-700 rounded-full">Follow-up</span>
                            @endif
                        </div>
                        <div class="flex items-center gap-3 mt-1">
                            @if($visit->medications->count())
                                <span class="text-xs text-gray-400">💊 {{ $visit->medications->count() }} medication(s)</span>
                            @endif
                            @if($visit->referrals->count())
                                <span class="text-xs text-gray-400">🔬 {{ $visit->referrals->count() }} referral(s)</span>
                            @endif
                            @if($visit->attachments->count())
                                <span class="text-xs text-gray-400">📎 {{ $visit->attachments->count() }} file(s)</span>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-2 flex-shrink-0">
                        @if($visit->isEditable())
                            <a href="{{ route('visits.edit', $visit) }}"
                               class="px-2.5 py-1.5 bg-blue-600 text-white text-xs font-medium rounded-lg hover:bg-blue-700 transition-colors"
                               @click.stop>
                                Continue
                            </a>
                        @else
                            <a href="{{ route('visits.show', $visit) }}"
                               class="px-2.5 py-1.5 bg-gray-100 text-gray-600 text-xs font-medium rounded-lg hover:bg-gray-200 transition-colors"
                               @click.stop>
                                View
                            </a>
                        @endif
                        <a href="{{ route('visits.print', $visit) }}" target="_blank"
                           class="px-2.5 py-1.5 bg-gray-100 text-gray-600 text-xs font-medium rounded-lg hover:bg-gray-200 transition-colors"
                           @click.stop title="Print prescription">🖨️</a>
                        <svg class="w-4 h-4 text-gray-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>

                {{-- Expanded detail --}}
                <div x-show="open" x-cloak class="border-t border-gray-100 px-5 py-4 bg-gray-50 space-y-4">
                    @if($visit->chief_complaint)
                        <div>
                            <div class="text-xs font-semibold text-gray-400 uppercase mb-1">Chief Complaint</div>
                            <p class="text-sm text-gray-700">{{ $visit->chief_complaint }}</p>
                        </div>
                    @endif

                    @if($visit->clinical_notes)
                        <div>
                            <div class="text-xs font-semibold text-gray-400 uppercase mb-1">Clinical Notes</div>
                            <p class="text-sm text-gray-700 whitespace-pre-line">{{ $visit->clinical_notes }}</p>
                        </div>
                    @endif

                    @if($visit->medications->count())
                        <div>
                            <div class="text-xs font-semibold text-gray-400 uppercase mb-2">Medications</div>
                            <div class="space-y-1.5">
                                @foreach($visit->medications as $med)
                                    <div class="flex items-center gap-2 text-sm">
                                        <span class="font-medium text-gray-900">{{ $med->name }}</span>
                                        @if($med->dosage) <span class="text-gray-500">{{ $med->dosage }}</span> @endif
                                        @if($med->frequency) <span class="text-blue-600">· {{ $med->frequency }}</span> @endif
                                        @if($med->duration) <span class="text-gray-400">for {{ $med->duration }}</span> @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($visit->follow_up_date)
                        <div>
                            <div class="text-xs font-semibold text-gray-400 uppercase mb-1">Follow-up</div>
                            <p class="text-sm text-gray-700">{{ $visit->follow_up_date->format('l, F j, Y') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl border border-gray-200 py-12 text-center">
                <p class="text-sm text-gray-400">No visits recorded yet.</p>
                <a href="{{ route('visits.create', $patient) }}" class="text-sm text-blue-600 hover:underline mt-1 inline-block">Start first visit</a>
            </div>
        @endforelse

        {{ $visits->links() }}
    </div>

</div>
@endsection
