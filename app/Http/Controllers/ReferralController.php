<?php

namespace App\Http\Controllers;

use App\Models\Referral;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReferralController extends Controller
{
    public function store(Request $request, Visit $visit): RedirectResponse
    {
        $this->authorize('update', $visit);

        $data = $request->validate([
            'type'        => ['required', 'in:lab,imaging,xray,specialist,other'],
            'description' => ['nullable', 'string', 'max:2000'],
            'destination' => ['nullable', 'string', 'max:200'],
        ]);

        $visit->referrals()->create($data);

        return back()->with('success', 'Referral added.');
    }

    public function update(Request $request, Referral $referral): RedirectResponse
    {
        $this->authorize('update', $referral->visit);

        $data = $request->validate([
            'status'       => ['required', 'in:pending,results_received,completed'],
            'result_notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $referral->update($data);

        return back()->with('success', 'Referral updated.');
    }

    public function destroy(Referral $referral): RedirectResponse
    {
        $this->authorize('update', $referral->visit);
        $referral->delete();
        return back()->with('success', 'Referral removed.');
    }
}
