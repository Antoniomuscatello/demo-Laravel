<?php

namespace App\Http\Controllers\PatientPortal;

use App\Http\Controllers\Controller;
use App\Support\PatientGlucoseInsights;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $patient = $request->user('patient');

        $analytics = PatientGlucoseInsights::make($patient);
        $upcomingAppointments = $patient->appointments()
            ->where('scheduled_for', '>=', Carbon::now())
            ->where('status', 'scheduled')
            ->orderBy('scheduled_for')
            ->get();

        return view('patient.dashboard', [
            'patient'   => $patient,
            'analytics' => $analytics,
            'upcomingAppointments' => $upcomingAppointments,
        ]);
    }
}
