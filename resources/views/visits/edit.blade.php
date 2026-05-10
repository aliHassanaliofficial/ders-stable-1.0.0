@extends('layouts.app')

@section('title', 'Exam — ' . $visit->patient->name)
@section('page-title', $visit->patient->name)
@section('page-subtitle', $visit->patient->mrn . ' · Visit #' . $visit->id . ' · ' . $visit->visited_at->format('M j, Y'))

@section('header-actions')
    <a href="{{ route('visits.print', $visit) }}" target="_blank"
       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-gray-300 hover:border-gray-400 text-gray-700 text-sm font-medium rounded-lg transition-colors">
        🖨️ Print Rx
    </a>
    <a href="{{ route('patients.show', $visit->patient_id) }}"
       class="text-sm text-gray-500 hover:text-gray-700">← Patient</a>
@endsection

@section('content')
<div class="mt-4" x-data="examWorkspace()" x-init="init()">

    {{-- Patient allergy banner --}}
    @if($visit->patient->hasAllergies())
        <div class="mb-4 flex items-center gap-2 px-4 py-2.5 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
            <span>⚠</span>
            <strong>Allergies:</strong> {{ $visit->patient->known_allergies }}
        </div>
    @endif

    @if($visit->patient->chronic_conditions)
        <div class="mb-4 flex items-center gap-2 px-4 py-2.5 bg-amber-50 border border-amber-200 rounded-xl text-sm text-amber-700">
            <span>🩺</span>
            <strong>Chronic:</strong> {{ $visit->patient->chronic_conditions }}
        </div>
    @endif

    {{-- Auto-save status --}}
    <div class="mb-4 flex items-center gap-2 text-xs text-gray-400">
        <span x-show="saving" class="text-blue-500">⟳ Saving…</span>
        <span x-show="saved && !saving" class="text-green-600">✓ Saved <span x-text="savedAt"></span></span>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-5">

        {{-- Left column: clinical fields --}}
        <div class="xl:col-span-2 space-y-4">

            {{-- Main visit form --}}
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-gray-900">Examination Details</h2>
                    <span class="text-xs px-2 py-0.5 rounded-full badge-status-{{ $visit->status }}">{{ $visit->status_label }}</span>
                </div>
                <form method="POST" action="{{ route('visits.update', $visit) }}" class="px-5 py-4 space-y-4">
                    @csrf @method('PUT')

                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Chief Complaint</label>
                        <textarea name="chief_complaint" rows="2" x-ref="chiefComplaint"
                                  @blur="autoSave()"
                                  class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"
                                  placeholder="Patient's own description of the problem…">{{ old('chief_complaint', $visit->chief_complaint) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Diagnosis</label>
                        <textarea name="diagnosis" rows="2" x-ref="diagnosis"
                                  @blur="autoSave()"
                                  class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"
                                  placeholder="Clinical diagnosis…">{{ old('diagnosis', $visit->diagnosis) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Clinical Notes</label>
                        <textarea name="clinical_notes" rows="4" x-ref="clinicalNotes"
                                  @blur="autoSave()"
                                  class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-y font-mono"
                                  placeholder="BP: / mmHg, HR: bpm, Temp: °C&#10;Examination findings…">{{ old('clinical_notes', $visit->clinical_notes) }}</textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Follow-up Date</label>
                            <input type="date" name="follow_up_date" x-ref="followUpDate"
                                   value="{{ old('follow_up_date', $visit->follow_up_date?->format('Y-m-d')) }}"
                                   @change="autoSave()"
                                   class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Visit Status</label>
                            <select name="status" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="open" {{ $visit->status === 'open' ? 'selected' : '' }}>Open</option>
                                <option value="pending_results" {{ $visit->status === 'pending_results' ? 'selected' : '' }}>Pending Results</option>
                                <option value="completed" {{ $visit->status === 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex gap-2 pt-1">
                        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors">
                            Save Details
                        </button>
                        <form method="POST" action="{{ route('visits.complete', $visit) }}" class="inline">
                            @csrf
                            <button type="submit" onclick="return confirm('Mark this visit as completed?')"
                                    class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-lg transition-colors">
                                ✓ Complete Visit
                            </button>
                        </form>
                        <form method="POST" action="{{ route('visits.pending', $visit) }}" class="inline">
                            @csrf
                            <button type="submit"
                                    class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-medium rounded-lg transition-colors">
                                ⏳ Pending Results
                            </button>
                        </form>
                    </div>
                </form>
            </div>

            {{-- Medications section --}}
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-5 py-3 border-b border-gray-100">
                    <h2 class="text-sm font-semibold text-gray-900">💊 Prescription / Medications</h2>
                </div>
                <div class="px-5 py-3">

                    {{-- Existing medications --}}
                    <div id="med-list" class="space-y-2 mb-4">
                        @foreach($visit->medications as $med)
                            <div class="flex items-start gap-2 p-3 bg-gray-50 rounded-lg" data-id="{{ $med->id }}">
                                <div class="cursor-grab text-gray-300 mt-0.5 drag-handle">⠿</div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="text-sm font-semibold text-gray-900">{{ $med->name }}</span>
                                        @if($med->dosage) <span class="text-xs text-gray-500">{{ $med->dosage }}</span> @endif
                                        @if($med->route) <span class="text-xs text-gray-400">· {{ $med->route }}</span> @endif
                                        @if($med->frequency) <span class="text-xs text-blue-600 font-medium">· {{ $med->frequency }}</span> @endif
                                        @if($med->duration) <span class="text-xs text-gray-400">for {{ $med->duration }}</span> @endif
                                    </div>
                                    @if($med->instructions)
                                        <div class="text-xs text-gray-400 mt-0.5">{{ $med->instructions }}</div>
                                    @endif
                                </div>
                                <form method="POST" action="{{ route('medications.destroy', $med) }}" class="flex-shrink-0">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Remove this medication?')"
                                            class="text-gray-300 hover:text-red-500 transition-colors text-sm">✕</button>
                                </form>
                            </div>
                        @endforeach
                        @if($visit->medications->isEmpty())
                            <p class="text-xs text-gray-400 py-2">No medications added yet.</p>
                        @endif
                    </div>

                    {{-- Add medication form --}}
                    <details class="mt-2">
                        <summary class="cursor-pointer text-sm text-blue-600 hover:text-blue-700 font-medium select-none">
                            + Add Medication
                        </summary>
                        <form method="POST" action="{{ route('medications.store', $visit) }}" class="mt-3 grid grid-cols-2 md:grid-cols-3 gap-3">
                            @csrf
                            <div class="col-span-2 md:col-span-3">
                                <input type="text" name="name" placeholder="Medication name *" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <input type="text" name="dosage" placeholder="Dosage (e.g. 500mg)"
                                   class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <select name="route" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Route</option>
                                @foreach(['oral','IV','IM','topical','inhaled','sublingual','rectal','nasal','ophthalmic'] as $r)
                                    <option>{{ $r }}</option>
                                @endforeach
                            </select>
                            <input type="text" name="frequency" placeholder="Frequency (e.g. Twice daily)"
                                   class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <input type="text" name="duration" placeholder="Duration (e.g. 7 days)"
                                   class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <div class="col-span-2">
                                <input type="text" name="instructions" placeholder="Special instructions (take with food, avoid sunlight…)"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <button type="submit" class="col-span-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                                Add
                            </button>
                        </form>
                    </details>
                </div>
            </div>

            {{-- Attachments --}}
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-5 py-3 border-b border-gray-100">
                    <h2 class="text-sm font-semibold text-gray-900">📎 Files & Attachments</h2>
                </div>
                <div class="px-5 py-3">
                    @if($visit->attachments->isNotEmpty())
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-4">
                            @foreach($visit->attachments as $att)
                                <div class="border border-gray-200 rounded-lg overflow-hidden">
                                    <a href="{{ route('attachments.show', $att) }}" target="_blank"
                                       class="block">
                                        @if($att->isImage())
                                            <img src="{{ route('attachments.show', $att) }}"
                                                 class="w-full h-24 object-cover bg-gray-100" alt="{{ $att->original_name }}">
                                        @else
                                            <div class="w-full h-24 bg-red-50 flex items-center justify-center text-2xl">📄</div>
                                        @endif
                                    </a>
                                    <div class="px-2 py-1.5">
                                        <div class="text-xs font-medium text-gray-700 truncate">{{ $att->original_name }}</div>
                                        <div class="flex items-center justify-between mt-0.5">
                                            <span class="text-xs text-gray-400">{{ $att->formatted_size }}</span>
                                            <form method="POST" action="{{ route('attachments.destroy', $att) }}">
                                                @csrf @method('DELETE')
                                                <button class="text-xs text-red-400 hover:text-red-600">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('attachments.store', $visit) }}" enctype="multipart/form-data"
                          class="border-2 border-dashed border-gray-200 rounded-lg p-4">
                        @csrf
                        <div class="grid grid-cols-2 gap-3 mb-3">
                            <div>
                                <label class="text-xs text-gray-500 mb-1 block">File Type</label>
                                <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="lab_result">Lab Result</option>
                                    <option value="xray">X-Ray</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-xs text-gray-500 mb-1 block">Caption (optional)</label>
                                <input type="text" name="caption" placeholder="e.g. Chest X-Ray AP view"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <input type="file" name="file" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf" required
                               class="block w-full text-sm text-gray-500 mb-3
                                      file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border-0
                                      file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700
                                      hover:file:bg-blue-100">
                        <button type="submit" class="px-4 py-2 bg-gray-700 hover:bg-gray-800 text-white text-sm font-medium rounded-lg transition-colors">
                            Upload File
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Right column: referrals --}}
        <div class="space-y-4">
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-5 py-3 border-b border-gray-100">
                    <h2 class="text-sm font-semibold text-gray-900">🔬 Referrals</h2>
                </div>
                <div class="px-5 py-3 space-y-3">
                    @foreach($visit->referrals as $ref)
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-xs font-semibold text-gray-700">{{ $ref->type_icon }} {{ $ref->type_label }}</span>
                                <span class="text-xs px-1.5 py-0.5 rounded-full
                                    {{ $ref->status === 'results_received' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ ucfirst(str_replace('_', ' ', $ref->status)) }}
                                </span>
                            </div>
                            @if($ref->description)
                                <p class="text-xs text-gray-600">{{ $ref->description }}</p>
                            @endif
                            @if($ref->destination)
                                <p class="text-xs text-gray-400 mt-1">→ {{ $ref->destination }}</p>
                            @endif
                            @if($ref->result_notes)
                                <p class="text-xs text-green-700 bg-green-50 px-2 py-1 rounded mt-1">{{ $ref->result_notes }}</p>
                            @endif

                            {{-- Update status --}}
                            <form method="POST" action="{{ route('referrals.update', $ref) }}" class="mt-2 flex gap-1.5">
                                @csrf @method('PUT')
                                <select name="status" class="flex-1 px-2 py-1 border border-gray-200 rounded text-xs focus:outline-none">
                                    <option value="pending" {{ $ref->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="results_received" {{ $ref->status === 'results_received' ? 'selected' : '' }}>Results Received</option>
                                    <option value="completed" {{ $ref->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                                <button class="px-2 py-1 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs rounded transition-colors">✓</button>
                                <form method="POST" action="{{ route('referrals.destroy', $ref) }}">
                                    @csrf @method('DELETE')
                                    <button onclick="return confirm('Remove this referral?')"
                                            class="px-2 py-1 bg-red-50 hover:bg-red-100 text-red-500 text-xs rounded transition-colors">✕</button>
                                </form>
                            </form>
                        </div>
                    @endforeach

                    {{-- Add referral --}}
                    <details>
                        <summary class="cursor-pointer text-sm text-blue-600 hover:text-blue-700 font-medium select-none">
                            + Add Referral
                        </summary>
                        <form method="POST" action="{{ route('referrals.store', $visit) }}" class="mt-3 space-y-2">
                            @csrf
                            <select name="type" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">— Referral type —</option>
                                <option value="lab">🧪 Lab Test</option>
                                <option value="imaging">🔬 Imaging / Scan</option>
                                <option value="xray">🦴 X-Ray</option>
                                <option value="specialist">👨‍⚕️ Specialist</option>
                                <option value="other">📋 Other</option>
                            </select>
                            <textarea name="description" rows="2" placeholder="What to test / check for…"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"></textarea>
                            <input type="text" name="destination" placeholder="Lab name or clinic (optional)"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <button type="submit" class="w-full py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                                Add Referral
                            </button>
                        </form>
                    </details>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
function examWorkspace() {
    return {
        saving: false,
        saved: false,
        savedAt: '',
        saveTimer: null,

        init() {
            // Setup drag-to-reorder medications
            const list = document.getElementById('med-list');
            if (list && typeof Sortable !== 'undefined') {
                Sortable.create(list, {
                    handle: '.drag-handle',
                    animation: 150,
                    onEnd: () => this.reorderMeds(list),
                });
            }
        },

        autoSave() {
            clearTimeout(this.saveTimer);
            this.saveTimer = setTimeout(() => this.doSave(), 1200);
        },

        async doSave() {
            this.saving = true;
            try {
                const res = await fetch('{{ route('visits.autosave', $visit) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        chief_complaint: this.$refs.chiefComplaint?.value,
                        diagnosis:       this.$refs.diagnosis?.value,
                        clinical_notes:  this.$refs.clinicalNotes?.value,
                        follow_up_date:  this.$refs.followUpDate?.value,
                    }),
                });
                const data = await res.json();
                this.savedAt = data.at;
                this.saved = true;
            } catch(e) {
                console.error('Auto-save failed', e);
            } finally {
                this.saving = false;
            }
        },

        reorderMeds(list) {
            const ids = [...list.querySelectorAll('[data-id]')].map(el => el.dataset.id);
            fetch('{{ route('medications.reorder', $visit) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ ids }),
            });
        },
    };
}
</script>
@endpush
