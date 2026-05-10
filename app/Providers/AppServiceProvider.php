<?php

namespace App\Providers;

use App\Models\Attachment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Visit;
use App\Policies\PatientPolicy;
use App\Policies\VisitPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Patient::class, PatientPolicy::class);
        Gate::policy(Visit::class, VisitPolicy::class);

        // Attachment authorization delegates to its visit's policy
        Gate::define('view-attachment', function (Doctor $doctor, Attachment $attachment) {
            return $doctor->id === $attachment->visit->doctor_id;
        });
    }
}
