@extends('layouts.print')

@section('content')

{{-- Screen-only preview banner (hidden when printing) --}}
<div class="no-print">
    🖨️ <strong>Print Preview</strong> — This area matches your pre-printed paper content zone.
    The print dialog will open automatically. Margins are set to zero — your paper header is above this line.
    <div style="margin-top:6px;">
        <a href="javascript:window.print()" style="color:#1d4ed8;text-decoration:underline;">Print again</a>
        &nbsp;·&nbsp;
        <a href="{{ route('visits.show', $visit) }}" style="color:#6b7280;">Back to visit</a>
    </div>
</div>

{{-- Patient header strip --}}
<div class="rx-patient-bar">
    <div>
        <div class="rx-patient-name">{{ $visit->patient->name }}</div>
        <div class="rx-patient-meta">
            {{ $visit->patient->mrn }}
            @if($visit->patient->age) · {{ $visit->patient->age }} yrs @endif
            · {{ ucfirst($visit->patient->gender ?? '') }}
            @if($visit->patient->blood_type) · Blood: {{ $visit->patient->blood_type }} @endif
        </div>
    </div>
    <div class="rx-date">
        <div style="font-size:13px;font-weight:600;color:#111827;">{{ $visit->visited_at->format('d / m / Y') }}</div>
        <div style="font-size:10px;margin-top:2px;">Visit #{{ $visit->id }}</div>
    </div>
</div>

{{-- Allergy warning (always show if present) --}}
@if($visit->patient->hasAllergies())
    <div style="margin-bottom:10px;padding:5px 10px;background:#fef2f2;border:1px solid #fecaca;border-radius:5px;font-size:11px;color:#b91c1c;">
        ⚠ <strong>Allergies:</strong> {{ $visit->patient->known_allergies }}
    </div>
@endif

{{-- Diagnosis --}}
@if($visit->diagnosis)
    <div class="rx-diagnosis">
        <div class="rx-label">Diagnosis</div>
        <div class="rx-value" style="font-size:14px;font-weight:600;">{{ $visit->diagnosis }}</div>
    </div>
@endif

{{-- Medications --}}
@if($visit->medications->isNotEmpty())
    <div style="margin-bottom:12px;">
        <div class="rx-section-title">Prescribed Medications</div>
        @foreach($visit->medications as $i => $med)
            <div class="rx-drug">
                <div>
                    <div style="display:flex;align-items:baseline;gap:8px;">
                        <span class="drug-number">{{ $i + 1 }}.</span>
                        <span class="drug-name">{{ $med->name }}</span>
                        @if($med->dosage)
                            <span style="font-size:12px;color:#4b5563;">{{ $med->dosage }}</span>
                        @endif
                        @if($med->route)
                            <span style="font-size:11px;color:#9ca3af;">({{ $med->route }})</span>
                        @endif
                    </div>
                    @if($med->instructions)
                        <div class="drug-detail" style="padding-left:20px;">{{ $med->instructions }}</div>
                    @endif
                </div>
                <div>
                    @if($med->frequency)
                        <div class="drug-schedule">{{ $med->frequency }}</div>
                    @endif
                    @if($med->duration)
                        <div class="drug-duration">{{ $med->duration }}</div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@else
    <div style="padding:10px 0;color:#9ca3af;font-size:12px;font-style:italic;">
        No medications prescribed for this visit.
    </div>
@endif

{{-- Referrals (if any pending) --}}
@if($visit->referrals->where('status','pending')->isNotEmpty())
    <div style="margin-bottom:12px;">
        <div class="rx-section-title">Required Tests / Referrals</div>
        @foreach($visit->referrals->where('status','pending') as $ref)
            <div style="display:flex;align-items:flex-start;gap:8px;padding:4px 0;font-size:12px;">
                <span>{{ $ref->type_icon }}</span>
                <div>
                    <strong>{{ $ref->type_label }}</strong>
                    @if($ref->description): {{ $ref->description }} @endif
                    @if($ref->destination)
                        <span style="color:#6b7280;">→ {{ $ref->destination }}</span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endif

{{-- Footer: follow-up + signature --}}
<div class="rx-footer">
    <div>
        <div class="rx-label">Follow-up Appointment</div>
        <div class="rx-value" style="font-size:14px;">
            @if($visit->follow_up_date)
                {{ $visit->follow_up_date->format('l, d/m/Y') }}
            @else
                As needed
            @endif
        </div>
    </div>
    <div>
        <div class="rx-label">Clinical Notes</div>
        <div style="font-size:11px;color:#6b7280;font-style:italic;max-width:180px;">
            @if($visit->clinical_notes)
                {{ \Illuminate\Support\Str::limit($visit->clinical_notes, 120) }}
            @else
                —
            @endif
        </div>
    </div>
    <div>
        <div class="rx-signature">Doctor's Signature & Stamp</div>
    </div>
</div>

@endsection
