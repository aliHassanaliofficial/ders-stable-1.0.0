<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMedicationRequest;
use App\Models\Medication;
use App\Models\Visit;
use App\Services\VisitService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MedicationController extends Controller
{
    public function __construct(protected VisitService $visitService) {}

    public function store(StoreMedicationRequest $request, Visit $visit): RedirectResponse
    {
        $this->authorize('update', $visit);
        $this->visitService->addMedication($visit, $request->validated());
        return back()->with('success', 'Medication added.');
    }

    public function update(StoreMedicationRequest $request, Medication $medication): RedirectResponse
    {
        $this->authorize('update', $medication->visit);
        $medication->update($request->validated());
        return back()->with('success', 'Medication updated.');
    }

    public function destroy(Medication $medication): RedirectResponse
    {
        $this->authorize('update', $medication->visit);
        $medication->delete();
        return back()->with('success', 'Medication removed.');
    }

    public function reorder(Request $request, Visit $visit): \Illuminate\Http\JsonResponse
    {
        $this->authorize('update', $visit);
        $ids = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer']])['ids'];
        $this->visitService->reorderMedications($visit, $ids);
        return response()->json(['reordered' => true]);
    }
}
