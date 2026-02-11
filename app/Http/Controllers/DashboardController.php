<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $now = now();
        $monthInput = $request->query('month');

        $month = $this->resolveMonth($monthInput, $now);

        $calendarStart = $month->copy()->startOfMonth()->startOfWeek(Carbon::MONDAY);
        $calendarEnd = $month->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $appointmentsByDay = Appointment::with('patient')
            ->whereBetween('scheduled_for', [$calendarStart, $calendarEnd->copy()->endOfDay()])
            ->orderBy('scheduled_for')
            ->get()
            ->groupBy(fn (Appointment $appointment) => $appointment->scheduled_for->toDateString());

        $calendarWeeks = [];
        $week = [];

        foreach (CarbonPeriod::create($calendarStart, $calendarEnd) as $date) {
            $dateKey = $date->toDateString();

            $week[] = [
                'date' => $date,
                'isCurrentMonth' => $date->month === $month->month,
                'appointments' => $appointmentsByDay->get($dateKey, collect()),
            ];

            if (count($week) === 7) {
                $calendarWeeks[] = $week;
                $week = [];
            }
        }

        $patients = Patient::orderBy('last_name')
            ->orderBy('first_name')
            ->get(['id', 'first_name', 'last_name']);

        $upcomingAppointments = Appointment::with('patient')
            ->where('scheduled_for', '>=', $now->copy()->startOfDay())
            ->orderBy('scheduled_for')
            ->limit(10)
            ->get();

        $recentAppointments = Appointment::with('patient')
            ->where('scheduled_for', '<', $now->copy()->startOfDay())
            ->orderByDesc('scheduled_for')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'patients' => $patients,
            'calendarMonth' => $month,
            'calendarWeeks' => $calendarWeeks,
            'upcomingAppointments' => $upcomingAppointments,
            'recentAppointments' => $recentAppointments,
            'previousMonth' => $month->copy()->subMonth()->format('Y-m'),
            'nextMonth' => $month->copy()->addMonth()->format('Y-m'),
        ]);
    }

    private function resolveMonth(?string $month, Carbon $fallback): Carbon
    {
        if (! $month) {
            return $fallback->copy()->startOfMonth();
        }

        try {
            return Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        } catch (\Throwable $exception) {
            return $fallback->copy()->startOfMonth();
        }
    }
}
