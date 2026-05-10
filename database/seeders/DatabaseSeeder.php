<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Medication;
use App\Models\Patient;
use App\Models\Referral;
use App\Models\Visit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Default doctor ────────────────────────────────────────────────────
        $doctor = Doctor::firstOrCreate(
            ['email' => 'doctor@ders.test'],
            [
                'name'           => 'Dr. Ahmed Hassan',
                'password'       => Hash::make('password'),
                'specialization' => 'General Practitioner',
                'clinic_name'    => 'Al-Shifa Clinic',
                'has_xray'       => true,
            ]
        );

        // ── Admin / SuperAdmin from .env ──────────────────────────────────────
        $superAdminEmail = env('SUPERADMIN_EMAIL');
        if ($superAdminEmail) {
            Doctor::firstOrCreate(
                ['email' => $superAdminEmail],
                [
                    'name'           => env('SUPERADMIN_NAME', 'System Administrator'),
                    'password'       => Hash::make(env('SUPERADMIN_PASSWORD', 'Clinic@SuperAdmin2024!')),
                    'specialization' => 'Super Administrator',
                    'has_xray'       => false,
                ]
            );
        }

        $adminEmail = env('ADMIN_EMAIL');
        if ($adminEmail) {
            Doctor::firstOrCreate(
                ['email' => $adminEmail],
                [
                    'name'           => 'Administrator',
                    'password'       => Hash::make(env('ADMIN_PASSWORD', 'Admin@Clinic2024!')),
                    'specialization' => 'Administrator',
                    'has_xray'       => false,
                ]
            );
        }

        // ── Sample patients ───────────────────────────────────────────────────
        $patient1 = Patient::create([
            'doctor_id'          => $doctor->id,
            'mrn'                => 'MRN-2024-00001',
            'name'               => 'Salma Abdallah',
            'date_of_birth'      => '1982-07-14',
            'gender'             => 'female',
            'phone'              => '01012345678',
            'blood_type'         => 'B+',
            'known_allergies'    => 'Penicillin, Sulfa drugs',
            'chronic_conditions' => 'Type 2 Diabetes, Hypertension',
        ]);

        $patient2 = Patient::create([
            'doctor_id'          => $doctor->id,
            'mrn'                => 'MRN-2024-00002',
            'name'               => 'Khaled Ibrahim',
            'date_of_birth'      => '1975-03-22',
            'gender'             => 'male',
            'phone'              => '01098765432',
            'blood_type'         => 'O+',
            'known_allergies'    => null,
            'chronic_conditions' => 'Hypertension',
        ]);

        $patient3 = Patient::create([
            'doctor_id'  => $doctor->id,
            'mrn'        => 'MRN-2024-00003',
            'name'       => 'Nour El-Din Mahmoud',
            'date_of_birth' => '1995-11-05',
            'gender'     => 'male',
            'phone'      => '01155566677',
            'blood_type' => 'A+',
        ]);

        // ── Sample visits ─────────────────────────────────────────────────────
        $visit1 = Visit::create([
            'patient_id'      => $patient1->id,
            'doctor_id'       => $doctor->id,
            'visited_at'      => now()->subDays(30),
            'chief_complaint' => 'Persistent headache and dizziness for 3 days',
            'diagnosis'       => 'Hypertensive episode — BP 160/100. Blood sugar elevated.',
            'clinical_notes'  => 'BP: 160/100 mmHg, HR: 88 bpm, RBS: 220 mg/dL. Patient appears anxious. No focal neurological signs.',
            'follow_up_date'  => now()->addDays(7)->toDateString(),
            'status'          => 'completed',
        ]);

        Medication::create(['visit_id' => $visit1->id, 'name' => 'Amlodipine', 'dosage' => '10mg', 'route' => 'oral', 'frequency' => 'Once daily', 'duration' => '30 days', 'sort_order' => 1]);
        Medication::create(['visit_id' => $visit1->id, 'name' => 'Metformin', 'dosage' => '500mg', 'route' => 'oral', 'frequency' => 'Twice daily', 'duration' => '30 days', 'instructions' => 'Take with food', 'sort_order' => 2]);

        Referral::create(['visit_id' => $visit1->id, 'type' => 'lab', 'description' => 'HbA1c, fasting blood glucose, lipid profile', 'status' => 'results_received', 'result_notes' => 'HbA1c 7.8% — sub-optimal control. Lipids borderline.']);

        $visit2 = Visit::create([
            'patient_id'      => $patient1->id,
            'doctor_id'       => $doctor->id,
            'visited_at'      => now()->subDays(3),
            'chief_complaint' => 'Follow-up after lab results',
            'diagnosis'       => 'URTI — mild. HbA1c improving on Metformin.',
            'clinical_notes'  => 'BP: 138/88 mmHg, HR: 80 bpm. Patient reports compliance with medication. Throat slightly red.',
            'follow_up_date'  => now()->addDays(30)->toDateString(),
            'status'          => 'completed',
            'is_follow_up'    => true,
        ]);

        Medication::create(['visit_id' => $visit2->id, 'name' => 'Amoxicillin', 'dosage' => '500mg', 'route' => 'oral', 'frequency' => 'Three times daily', 'duration' => '7 days', 'instructions' => 'Take with food', 'sort_order' => 1]);
        Medication::create(['visit_id' => $visit2->id, 'name' => 'Paracetamol', 'dosage' => '500mg', 'route' => 'oral', 'frequency' => 'Every 6 hours as needed', 'duration' => '5 days', 'sort_order' => 2]);
        Medication::create(['visit_id' => $visit2->id, 'name' => 'Loratadine', 'dosage' => '10mg', 'route' => 'oral', 'frequency' => 'Once daily', 'duration' => '7 days', 'sort_order' => 3]);

        $visit3 = Visit::create([
            'patient_id'      => $patient2->id,
            'doctor_id'       => $doctor->id,
            'visited_at'      => now()->subDays(2),
            'chief_complaint' => 'Chest tightness and mild shortness of breath',
            'diagnosis'       => 'Suspected cardiac — needs further workup',
            'clinical_notes'  => 'BP: 150/95 mmHg, HR: 96 bpm. No murmurs on auscultation. ECG normal.',
            'status'          => 'pending_results',
        ]);

        Referral::create(['visit_id' => $visit3->id, 'type' => 'imaging', 'description' => 'Echo + Chest X-Ray to rule out cardiac enlargement', 'destination' => 'Al-Salam Radiology Center', 'status' => 'pending']);
        Referral::create(['visit_id' => $visit3->id, 'type' => 'lab', 'description' => 'Troponin, BNP, CBC, CRP', 'status' => 'pending']);

        $this->command->info('✅ DERS seeded. Login: doctor@ders.test / password');
    }
}
