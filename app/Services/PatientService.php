<?php

namespace App\Services;

use App\Models\Doctor;
use App\Models\Patient;

class PatientService
{
    public function create(Doctor $doctor, array $data): Patient
    {
        return $doctor->patients()->create($data);
    }

    public function update(Patient $patient, array $data): bool
    {
        return $patient->update($data);
    }

    /**
     * Attempt to fetch patient data from ClinicOS via its API.
     * If ClinicOS is unreachable, returns null.
     */
    public function fetchFromClinicOS(string $mrn): ?array
    {
        $baseUrl = config('ders.clinicos_url');
        if (! $baseUrl) {
            return null;
        }

        try {
            $response = \Illuminate\Support\Facades\Http::timeout(5)
                ->get("{$baseUrl}/api/patients/by-mrn/{$mrn}");

            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Throwable) {
            // ClinicOS unreachable — doctor will fill in manually
        }

        return null;
    }

    public function createOrUpdateFromClinicOS(Doctor $doctor, array $data): Patient
    {
        return Patient::updateOrCreate(
            ['mrn' => $data['mrn'], 'doctor_id' => $doctor->id],
            [
                'name'              => $data['name'] ?? 'Unknown',
                'date_of_birth'     => $data['date_of_birth'] ?? null,
                'gender'            => $data['gender'] ?? null,
                'phone'             => $data['phone'] ?? null,
                'national_id'       => $data['national_id'] ?? null,
            ]
        );
    }
}
