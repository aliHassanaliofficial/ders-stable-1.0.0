<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Services\AuditService;
use Illuminate\View\View;

class PrintController extends Controller
{
    public function __construct(protected AuditService $auditService) {}

    /**
     * Render the prescription print view.
     * Uses the print layout — zero margins, no sidebar, no navigation.
     * Designed for pre-printed branded paper.
     */
    public function prescription(Visit $visit): View
    {
        $this->authorize('view', $visit);
        $visit->load(['patient', 'medications', 'referrals', 'doctor']);

        $this->auditService->log('prescription.printed', $visit, [], [], [
            'visit_id' => $visit->id,
        ]);

        return view('print.prescription', compact('visit'));
    }
}
