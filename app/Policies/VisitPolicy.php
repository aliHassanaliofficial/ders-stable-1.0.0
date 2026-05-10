<?php

namespace App\Policies;

use App\Models\Doctor;
use App\Models\Visit;

class VisitPolicy
{
    public function view(Doctor $doctor, Visit $visit): bool
    {
        return $doctor->id === $visit->doctor_id;
    }

    public function update(Doctor $doctor, Visit $visit): bool
    {
        return $doctor->id === $visit->doctor_id && $visit->isEditable();
    }

    public function delete(Doctor $doctor, Visit $visit): bool
    {
        return $doctor->id === $visit->doctor_id;
    }
}
