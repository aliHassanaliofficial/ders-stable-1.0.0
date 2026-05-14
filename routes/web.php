<?php

use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MedicationController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PrintController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\VisitController;
use Illuminate\Support\Facades\Route;

// ── Offline Page (for service worker) ──────────────────────────────────────────
Route::get('/offline', function () {
    return response()->view('offline')->header('Cache-Control', 'public, max-age=86400');
});

// ── Auth ──────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',  [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ── Authenticated ─────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ── Patients ──────────────────────────────────────────────────────────────
    Route::get('/patients',               [PatientController::class, 'index'])->name('patients.index');
    Route::get('/patients/create',        [PatientController::class, 'create'])->name('patients.create');
    Route::post('/patients',              [PatientController::class, 'store'])->name('patients.store');
    Route::get('/patients/{patient}',     [PatientController::class, 'show'])->name('patients.show');
    Route::get('/patients/{patient}/edit',[PatientController::class, 'edit'])->name('patients.edit');
    Route::put('/patients/{patient}',     [PatientController::class, 'update'])->name('patients.update');

    // Delete — requires doctor password confirmation
    Route::delete('/patients/{patient}',  [PatientController::class, 'destroy'])
        ->middleware('confirm.password')
        ->name('patients.destroy');

    // ClinicOS import by MRN
    Route::post('/patients/import',       [PatientController::class, 'importFromClinicOS'])->name('patients.import');

    // ── Visits ────────────────────────────────────────────────────────────────
    Route::get('/patients/{patient}/visits/create', [VisitController::class, 'create'])->name('visits.create');
    Route::post('/patients/{patient}/visits',       [VisitController::class, 'store'])->name('visits.store');

    Route::get('/visits/{visit}',          [VisitController::class, 'show'])->name('visits.show');
    Route::get('/visits/{visit}/edit',     [VisitController::class, 'edit'])->name('visits.edit');
    Route::put('/visits/{visit}',          [VisitController::class, 'update'])->name('visits.update');
    Route::post('/visits/{visit}/autosave',[VisitController::class, 'autoSave'])->name('visits.autosave');
    Route::post('/visits/{visit}/complete',[VisitController::class, 'complete'])->name('visits.complete');
    Route::post('/visits/{visit}/pending', [VisitController::class, 'markPendingResults'])->name('visits.pending');

    // ── Medications ───────────────────────────────────────────────────────────
    Route::post('/visits/{visit}/medications',           [MedicationController::class, 'store'])->name('medications.store');
    Route::put('/medications/{medication}',              [MedicationController::class, 'update'])->name('medications.update');
    Route::delete('/medications/{medication}',           [MedicationController::class, 'destroy'])->name('medications.destroy');
    Route::post('/visits/{visit}/medications/reorder',   [MedicationController::class, 'reorder'])->name('medications.reorder');

    // ── Referrals ─────────────────────────────────────────────────────────────
    Route::post('/visits/{visit}/referrals', [ReferralController::class, 'store'])->name('referrals.store');
    Route::put('/referrals/{referral}',      [ReferralController::class, 'update'])->name('referrals.update');
    Route::delete('/referrals/{referral}',   [ReferralController::class, 'destroy'])->name('referrals.destroy');

    // ── Attachments ───────────────────────────────────────────────────────────
    Route::post('/visits/{visit}/attachments',   [AttachmentController::class, 'store'])->name('attachments.store');
    Route::get('/attachments/{attachment}',      [AttachmentController::class, 'show'])->name('attachments.show');
    Route::delete('/attachments/{attachment}',   [AttachmentController::class, 'destroy'])->name('attachments.destroy');

    // ── Print ─────────────────────────────────────────────────────────────────
    Route::get('/visits/{visit}/print', [PrintController::class, 'prescription'])->name('visits.print');
});
