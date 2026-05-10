@extends('layouts.app')

@section('title', 'New Visit — ' . $patient->name)
@section('page-title', 'New Examination')
@section('page-subtitle', $patient->name . ' · ' . $patient->mrn)

@section('content')
<div class="mt-4 max-w-xl">

    {{-- Allergy warning --}}
    @if($patient->hasAllergies())
        <div class="mb-4 flex items-start gap-3 px-4 py-3 bg-red-50 border border-red-200 rounded-xl">
            <span class="text-red-500 text-xl">⚠</span>
            <div>
                <div class="text-sm font-semibold text-red-700">Patient has known allergies</div>
                <div class="text-sm text-red-600">{{ $patient->known_allergies }}</div>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="text-sm font-semibold text-gray-900">Open Examination Session</h2>
            <p class="text-xs text-gray-400 mt-0.5">You can fill in the full details on the next screen</p>
        </div>
        <form method="POST" action="{{ route('visits.store', $patient) }}" class="px-6 py-5 space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Chief Complaint <span class="text-gray-400 font-normal">(optional)</span></label>
                <textarea name="chief_complaint" rows="3"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"
                          placeholder="Patient's primary complaint in their own words…">{{ old('chief_complaint') }}</textarea>
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_follow_up" id="is_follow_up" value="1" {{ old('is_follow_up') ? 'checked' : '' }}
                       class="rounded border-gray-300 text-blue-600">
                <label for="is_follow_up" class="text-sm text-gray-700">This is a follow-up visit (returning with results)</label>
            </div>

            <div class="flex gap-3 pt-1">
                <button type="submit"
                        class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors">
                    Open Examination
                </button>
                <a href="{{ route('patients.show', $patient) }}"
                   class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
