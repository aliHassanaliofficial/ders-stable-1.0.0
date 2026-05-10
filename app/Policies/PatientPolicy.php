<?php

namespace App\Policies;

use App\Models\Doctor;
use App\Models\Patient;

class PatientPolicy
{
    public function view(Doctor $doctor, Patient $patient): bool
    {
        return $doctor->id === $patient->doctor_id;
    }

    public function update(Doctor $doctor, Patient $patient): bool
    {
        return $doctor->id === $patient->doctor_id;
    }

    public function delete(Doctor $doctor, Patient $patient): bool
    {
        return $doctor->id === $patient->doctor_id;
    }
}
