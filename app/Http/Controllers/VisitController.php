<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVisitRequest;
use App\Http\Requests\UpdateVisitRequest;
use App\Models\Patient;
use App\Models\Visit;
use App\Services\AuditService;
use App\Services\VisitService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VisitController extends Controller
{
    public function __construct(
        protected VisitService $visitService,
        protected AuditService $auditService,
    ) {}

    public function create(Patient $patient): View
    {
        $this->authorize('view', $patient);
        return view('visits.create', compact('patient'));
    }

    public function store(StoreVisitRequest $request, Patient $patient): RedirectResponse
    {
        $this->authorize('view', $patient);

        try {
            $visit = $this->visitService->openVisit($patient, $request->validated());
            $this->auditService->log('visit.created', $visit);
            return redirect()->route('visits.edit', $visit)
                ->with('info', 'Examination session opened. Fill in the details below.');
        } catch (\RuntimeException $e) {
            return redirect()->route('patients.show', $patient)
                ->with('error', $e->getMessage());
        }
    }

    public function show(Visit $visit): View
    {
        $this->authorize('view', $visit);
        $visit->load(['patient', 'medications', 'referrals', 'attachments']);
        return view('visits.show', compact('visit'));
    }

    public function edit(Visit $visit): View
    {
        $this->authorize('update', $visit);
        $visit->load(['patient', 'medications', 'referrals', 'attachments']);
        return view('visits.edit', compact('visit'));
    }

    public function update(UpdateVisitRequest $request, Visit $visit): RedirectResponse
    {
        $this->authorize('update', $visit);

        $old = $visit->only(['chief_complaint', 'diagnosis', 'clinical_notes', 'follow_up_date', 'status']);
        $this->visitService->updateVisit($visit, $request->validated());
        $this->auditService->log('visit.updated', $visit, $old, $request->validated());

        return back()->with('success', 'Visit details saved.');
    }

    /**
     * Auto-save endpoint for AJAX calls from the exam workspace.
     */
    public function autoSave(Request $request, Visit $visit): JsonResponse
    {
        $this->authorize('update', $visit);

        $data = $request->validate([
            'chief_complaint' => ['nullable', 'string', 'max:2000'],
            'diagnosis'       => ['nullable', 'string', 'max:5000'],
            'clinical_notes'  => ['nullable', 'string'],
            'follow_up_date'  => ['nullable', 'date'],
        ]);

        $visit->update($data);

        return response()->json(['saved' => true, 'at' => now()->format('H:i:s')]);
    }

    public function complete(Visit $visit): RedirectResponse
    {
        $this->authorize('update', $visit);

        $this->visitService->completeVisit($visit);
        $this->auditService->log('visit.completed', $visit);

        return redirect()->route('patients.show', $visit->patient_id)
            ->with('success', 'Visit marked as completed.');
    }

    public function markPendingResults(Visit $visit): RedirectResponse
    {
        $this->authorize('update', $visit);

        $this->visitService->markPendingResults($visit);
        $this->auditService->log('visit.pending_results', $visit);

        return redirect()->route('patients.show', $visit->patient_id)
            ->with('info', 'Visit marked as pending lab results.');
    }
}
