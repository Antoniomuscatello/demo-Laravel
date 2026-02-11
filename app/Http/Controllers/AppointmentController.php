<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'scheduled_for_date' => ['required', 'date_format:Y-m-d'],
            'scheduled_for_time' => ['required', 'date_format:H:i'],
            'duration_minutes' => ['nullable', 'integer', 'min:10', 'max:240'],
            'type' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $scheduledFor = Carbon::createFromFormat(
            'Y-m-d H:i',
            "{$validated['scheduled_for_date']} {$validated['scheduled_for_time']}",
            config('app.timezone')
        )->setTimezone(config('app.timezone'));

        Appointment::create([
            'patient_id' => $validated['patient_id'],
            'scheduled_for' => $scheduledFor,
            'duration_minutes' => $validated['duration_minutes'] ?? 30,
            'type' => $validated['type'] ?? null,
            'status' => 'scheduled',
            'location' => $validated['location'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Appuntamento creato correttamente.');
    }

    public function update(Request $request, Appointment $appointment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:scheduled,completed,cancelled'],
        ]);

        $appointment->update($validated);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Stato appuntamento aggiornato.');
    }

    public function destroy(Appointment $appointment): RedirectResponse
    {
        $appointment->delete();

        return redirect()
            ->route('dashboard')
            ->with('status', 'Appuntamento eliminato.');
    }
}
