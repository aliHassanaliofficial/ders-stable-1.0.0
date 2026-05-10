<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Patient;
use App\Services\AuditService;
use App\Services\PatientService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PatientController extends Controller
{
    public function __construct(
        protected PatientService $patientService,
        protected AuditService   $auditService,
    ) {}

    public function index(Request $request): View
    {
        $doctor   = Auth::user();
        $query    = $doctor->patients()->with('latestVisit');

        if ($search = $request->get('q')) {
            $query->search($search);
        }

        $patients = $query->latest()->paginate(20)->withQueryString();

        return view('patients.index', compact('patients', 'search'));
    }

    public function create(): View
    {
        return view('patients.create');
    }

    public function store(StorePatientRequest $request): RedirectResponse
    {
        $patient = $this->patientService->create(Auth::user(), $request->validated());

        $this->auditService->log('patient.created', $patient, [], $request->validated());

        return redirect()->route('patients.show', $patient)
            ->with('success', "Patient {$patient->name} created successfully.");
    }

    public function show(Patient $patient): View
    {
        $this->authorize('view', $patient);

        $visits = $patient->visits()
            ->with(['medications', 'referrals', 'attachments'])
            ->paginate(10);

        return view('patients.show', compact('patient', 'visits'));
    }

    public function edit(Patient $patient): View
    {
        $this->authorize('update', $patient);
        return view('patients.edit', compact('patient'));
    }

    public function update(UpdatePatientRequest $request, Patient $patient): RedirectResponse
    {
        $this->authorize('update', $patient);

        $old = $patient->toArray();
        $this->patientService->update($patient, $request->validated());
        $this->auditService->log('patient.updated', $patient, $old, $request->validated());

        return redirect()->route('patients.show', $patient)
            ->with('success', 'Patient record updated.');
    }

    public function destroy(Request $request, Patient $patient): RedirectResponse
    {
        $this->authorize('delete', $patient);
        // Password confirmed by middleware

        $name = $patient->name;
        $this->auditService->log('patient.deleted', $patient, $patient->toArray());
        $patient->delete();

        return redirect()->route('patients.index')
            ->with('success', "Patient \"{$name}\" has been deleted.");
    }

    /**
     * Attempt to pull patient data from ClinicOS by MRN.
     */
    public function importFromClinicOS(Request $request): RedirectResponse
    {
        $request->validate(['mrn' => ['required', 'string', 'max:50']]);

        $data = $this->patientService->fetchFromClinicOS($request->mrn);

        if (! $data) {
            return back()->with('error', 'Could not retrieve patient from ClinicOS. Please enter the patient manually.');
        }

        $patient = $this->patientService->createOrUpdateFromClinicOS(Auth::user(), $data);

        return redirect()->route('patients.show', $patient)
            ->with('success', "Patient imported: {$patient->name}");
    }
}
