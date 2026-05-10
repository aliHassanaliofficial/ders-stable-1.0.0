<?php

namespace App\Services;

use App\Models\Patient;
use App\Models\Visit;

class VisitService
{
    public function openVisit(Patient $patient, array $data): Visit
    {
        return $patient->visits()->create([
            'doctor_id'       => $patient->doctor_id,
            'visited_at'      => now(),
            'is_follow_up'    => $data['is_follow_up'] ?? false,
            'chief_complaint' => $data['chief_complaint'] ?? null,
            'status'          => 'open',
        ]);
    }

    public function updateVisit(Visit $visit, array $data): bool
    {
        return $visit->update($data);
    }

    public function completeVisit(Visit $visit): bool
    {
        return $visit->update(['status' => 'completed']);
    }

    public function markPendingResults(Visit $visit): bool
    {
        return $visit->update(['status' => 'pending_results']);
    }

    /**
     * Add a medication to a visit and push it to the end of the sort order.
     */
    public function addMedication(Visit $visit, array $data): \App\Models\Medication
    {
        $maxOrder = $visit->medications()->max('sort_order') ?? 0;

        return $visit->medications()->create(array_merge($data, [
            'sort_order' => $maxOrder + 1,
        ]));
    }

    /**
     * Reorder medications given an ordered array of IDs.
     */
    public function reorderMedications(Visit $visit, array $orderedIds): void
    {
        foreach ($orderedIds as $index => $id) {
            $visit->medications()->where('id', $id)->update(['sort_order' => $index + 1]);
        }
    }
}
