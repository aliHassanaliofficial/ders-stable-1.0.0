<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $doctor = Auth::user();

        if (!$doctor) {
            return redirect()->route('login')->with('error', 'Account not found.');
        }

        // Today's visits
        $todayVisits = $doctor->visits()
            ->whereDate('visited_at', today())
            ->with('patient')
            ->get();

        // Pending lab/imaging results
        $pendingResults = $doctor->visits()
            ->pendingResults()
            ->with(['patient', 'referrals'])
            ->latest('visited_at')
            ->limit(8)
            ->get();

        // Upcoming follow-ups (next 14 days)
        $upcomingFollowUps = $doctor->visits()
            ->whereNotNull('follow_up_date')
            ->whereBetween('follow_up_date', [today(), today()->addDays(14)])
            ->with('patient')
            ->orderBy('follow_up_date')
            ->limit(8)
            ->get();

        // Recent patients
        $recentPatients = $doctor->patients()
            ->with('latestVisit')
            ->latest()
            ->limit(5)
            ->get();

        // Stats
        $stats = [
            'total_patients'  => $doctor->patients()->count(),
            'today_visits'    => $todayVisits->count(),
            'pending_results' => $pendingResults->count(),
            'follow_ups_soon' => $upcomingFollowUps->count(),
        ];

        return view('dashboard', compact(
            'todayVisits', 'pendingResults', 'upcomingFollowUps', 'recentPatients', 'stats'
        ));
    }
}
