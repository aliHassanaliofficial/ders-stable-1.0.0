<?php

namespace App\Services;

use App\Models\Medication;
use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class VisitService
{
    public function __construct(
        protected LoggerService $logger,
    ) {}

    /**
     * Open a new visit for a patient.
     *
     * Uses pessimistic row locking via shared lock to prevent concurrent
     * duplicate open visits for the same patient. Wrapped in a database
     * transaction so that any failure rolls back cleanly.
     */
    public function openVisit(Patient $patient, array $data): Visit
    {
        return DB::transaction(function () use ($patient, $data) {
            // Lock the patient row to prevent race conditions
            $locked = Patient::where('id', $patient->id)->lockForUpdate()->first();

            // Prevent double-booking: ensure no open visit exists
            $existingOpen = Visit::where('patient_id', $patient->id)
                ->where('doctor_id', $patient->doctor_id)
                ->whereIn('status', ['open', 'pending_results'])
                ->lockForUpdate()
                ->first();

            if ($existingOpen) {
                $this->logger->warning('Attempted duplicate open visit', [
                    'patient_id' => $patient->id,
                    'doctor_id'  => $patient->doctor_id,
                    'existing_visit_id' => $existingOpen->id,
                    'channel' => 'database',
                ]);
                throw new \RuntimeException(
                    'This patient already has an open examination session. Please complete or cancel it first.'
                );
            }

            $visit = $patient->visits()->create([
                'doctor_id'       => $patient->doctor_id,
                'visited_at'      => now(),
                'is_follow_up'    => $data['is_follow_up'] ?? false,
                'chief_complaint' => $data['chief_complaint'] ?? null,
                'status'          => 'open',
            ]);

            $this->logger->info('Visit opened', [
                'visit_id'   => $visit->id,
                'patient_id' => $patient->id,
                'doctor_id'  => $patient->doctor_id,
                'channel'    => 'database',
            ]);

            return $visit;
        });
    }

    /**
     * Update visit fields within a transaction to maintain consistency.
     */
    public function updateVisit(Visit $visit, array $data): bool
    {
        return DB::transaction(function () use ($visit, $data) {
            // Lock the visit row
            Visit::where('id', $visit->id)->lockForUpdate()->first();

            return $visit->update($data);
        });
    }

    /**
     * Complete a visit atomically.
     */
    public function completeVisit(Visit $visit): bool
    {
        return DB::transaction(function () use ($visit) {
            Visit::where('id', $visit->id)
                ->whereIn('status', ['open', 'pending_results'])
                ->lockForUpdate()
                ->firstOrFail();

            return $visit->update(['status' => 'completed']);
        });
    }

    /**
     * Mark a visit as pending results atomically.
     */
    public function markPendingResults(Visit $visit): bool
    {
        return DB::transaction(function () use ($visit) {
            Visit::where('id', $visit->id)
                ->where('status', 'open')
                ->lockForUpdate()
                ->firstOrFail();

            return $visit->update(['status' => 'pending_results']);
        });
    }

    /**
     * Add a medication to a visit with atomic sort-order assignment.
     */
    public function addMedication(Visit $visit, array $data): Medication
    {
        return DB::transaction(function () use ($visit, $data) {
            Visit::where('id', $visit->id)->lockForUpdate()->first();

            $maxOrder = $visit->medications()->max('sort_order') ?? 0;

            return $visit->medications()->create(array_merge($data, [
                'sort_order' => $maxOrder + 1,
            ]));
        });
    }

    /**
     * Reorder medications atomically.
     */
    public function reorderMedications(Visit $visit, array $orderedIds): void
    {
        DB::transaction(function () use ($visit, $orderedIds) {
            Visit::where('id', $visit->id)->lockForUpdate()->first();

            foreach ($orderedIds as $index => $id) {
                $visit->medications()->where('id', $id)->update(['sort_order' => $index + 1]);
            }
        });
    }
}
