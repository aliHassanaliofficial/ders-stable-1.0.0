@extends('layouts.app')

@section('title', 'Visit — ' . $visit->patient->name)
@section('page-title', $visit->patient->name)
@section('page-subtitle', 'Visit #' . $visit->id . ' · ' . $visit->visited_at->format('l, F j, Y'))

@section('header-actions')
    <a href="{{ route('visits.print', $visit) }}" target="_blank"
       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-gray-300 hover:border-gray-400 text-gray-700 text-sm font-medium rounded-lg transition-colors">
        🖨️ Print Rx
    </a>
    @if($visit->isEditable())
        <a href="{{ route('visits.edit', $visit) }}"
           class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
            Edit Visit
        </a>
    @endif
    <a href="{{ route('patients.show', $visit->patient_id) }}"
       class="text-sm text-gray-500 hover:text-gray-700">← Patient</a>
@endsection

@section('content')
<div class="mt-4 max-w-3xl space-y-5">

    {{-- Patient alert bar --}}
    @if($visit->patient->hasAllergies())
        <div class="flex items-center gap-2 px-4 py-2.5 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
            <span>⚠</span> <strong>Allergies:</strong> {{ $visit->patient->known_allergies }}
        </div>
    @endif

    {{-- Visit summary card --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 space-y-5">

        {{-- Status + metadata --}}
        <div class="flex items-center gap-3 flex-wrap">
            <span class="text-xs px-2.5 py-1 rounded-full badge-status-{{ $visit->status }} font-medium">
                {{ $visit->status_label }}
            </span>
            @if($visit->is_follow_up)
                <span class="text-xs px-2.5 py-1 bg-purple-100 text-purple-700 rounded-full font-medium">Follow-up Visit</span>
            @endif
            <span class="text-xs text-gray-400">{{ $visit->visited_at->format('g:i A') }}</span>
        </div>

        @if($visit->chief_complaint)
            <div>
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Chief Complaint</div>
                <p class="text-sm text-gray-800">{{ $visit->chief_complaint }}</p>
            </div>
        @endif

        @if($visit->diagnosis)
            <div>
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Diagnosis</div>
                <p class="text-sm text-gray-800 font-medium">{{ $visit->diagnosis }}</p>
            </div>
        @endif

        @if($visit->clinical_notes)
            <div>
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Clinical Notes</div>
                <pre class="text-sm text-gray-700 whitespace-pre-wrap font-sans">{{ $visit->clinical_notes }}</pre>
            </div>
        @endif

        @if($visit->follow_up_date)
            <div class="inline-flex items-center gap-2 px-3 py-2 bg-blue-50 border border-blue-200 rounded-lg text-sm text-blue-700">
                📅 Follow-up: <strong>{{ $visit->follow_up_date->format('l, F j, Y') }}</strong>
                <span class="text-xs text-blue-400">({{ $visit->follow_up_date->diffForHumans() }})</span>
            </div>
        @endif
    </div>

    {{-- Medications --}}
    @if($visit->medications->isNotEmpty())
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-100">
                <h2 class="text-sm font-semibold text-gray-900">💊 Prescribed Medications</h2>
            </div>
            <div class="divide-y divide-gray-50">
                @foreach($visit->medications as $i => $med)
                    <div class="flex items-start gap-4 px-5 py-3">
                        <div class="w-6 h-6 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">
                            {{ $i + 1 }}
                        </div>
                        <div class="flex-1">
                            <div class="flex items-baseline gap-2 flex-wrap">
                                <span class="text-sm font-semibold text-gray-900">{{ $med->name }}</span>
                                @if($med->dosage) <span class="text-sm text-gray-500">{{ $med->dosage }}</span> @endif
                                @if($med->route)  <span class="text-xs text-gray-400 bg-gray-100 px-1.5 py-0.5 rounded">{{ $med->route }}</span> @endif
                            </div>
                            @if($med->frequency || $med->duration)
                                <div class="text-sm text-blue-600 mt-0.5">
                                    {{ $med->frequency }}
                                    @if($med->duration) · <span class="text-gray-500">for {{ $med->duration }}</span> @endif
                                </div>
                            @endif
                            @if($med->instructions)
                                <div class="text-xs text-gray-400 mt-1 italic">{{ $med->instructions }}</div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Referrals --}}
    @if($visit->referrals->isNotEmpty())
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-100">
                <h2 class="text-sm font-semibold text-gray-900">🔬 Referrals</h2>
            </div>
            <div class="divide-y divide-gray-50">
                @foreach($visit->referrals as $ref)
                    <div class="px-5 py-3">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-sm font-semibold text-gray-800">{{ $ref->type_icon }} {{ $ref->type_label }}</span>
                            <span class="text-xs px-2 py-0.5 rounded-full
                                {{ $ref->status === 'results_received' ? 'bg-green-100 text-green-700' : ($ref->status === 'completed' ? 'bg-gray-100 text-gray-600' : 'bg-yellow-100 text-yellow-700') }}">
                                {{ ucfirst(str_replace('_', ' ', $ref->status)) }}
                            </span>
                        </div>
                        @if($ref->description)
                            <p class="text-sm text-gray-600">{{ $ref->description }}</p>
                        @endif
                        @if($ref->destination)
                            <p class="text-xs text-gray-400 mt-1">→ {{ $ref->destination }}</p>
                        @endif
                        @if($ref->result_notes)
                            <div class="mt-2 px-3 py-2 bg-green-50 border border-green-200 rounded-lg text-xs text-green-700">
                                <strong>Results:</strong> {{ $ref->result_notes }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Attachments --}}
    @if($visit->attachments->isNotEmpty())
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-100">
                <h2 class="text-sm font-semibold text-gray-900">📎 Attachments</h2>
            </div>
            <div class="px-5 py-4 grid grid-cols-2 md:grid-cols-4 gap-3">
                @foreach($visit->attachments as $att)
                    <a href="{{ route('attachments.show', $att) }}" target="_blank"
                       class="border border-gray-200 rounded-lg overflow-hidden hover:border-blue-400 transition-colors">
                        @if($att->isImage())
                            <img src="{{ route('attachments.show', $att) }}"
                                 class="w-full h-20 object-cover bg-gray-100" alt="{{ $att->original_name }}">
                        @else
                            <div class="w-full h-20 bg-red-50 flex items-center justify-center text-3xl">📄</div>
                        @endif
                        <div class="px-2 py-1">
                            <div class="text-xs text-gray-600 truncate">{{ $att->original_name }}</div>
                            <div class="text-xs text-gray-400">{{ $att->formatted_size }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
