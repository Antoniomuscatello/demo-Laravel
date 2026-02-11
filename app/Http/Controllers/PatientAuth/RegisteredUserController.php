<?php

namespace App\Http\Controllers\PatientAuth;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('patient-auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:80'],
            'last_name'  => ['required', 'string', 'max:120'],
            'email'      => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:patients,email'],
            'password'   => ['required', 'confirmed', Password::defaults()],
        ]);

        $firstName = Str::lower(trim($validated['first_name']));
        $lastName  = Str::lower(trim($validated['last_name']));

        $patient = Patient::query()
            ->whereRaw('LOWER(first_name) = ?', [$firstName])
            ->whereRaw('LOWER(last_name) = ?', [$lastName])
            ->first();

        if (! $patient) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors([
                    'first_name' => __('Nome e cognome non presenti nell’anagrafica. Contatta il tuo medico.'),
                ]);
        }

        if ($patient->email && $patient->password) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors([
                    'email' => __('Esiste già un account per questo paziente.'),
                ]);
        }

        $patient->forceFill([
            'first_name'        => $patient->first_name,
            'last_name'         => $patient->last_name,
            'email'             => $validated['email'],
            'email_verified_at' => now(),
            'password'          => Hash::make($validated['password']),
        ])->save();

        Auth::guard('patient')->login($patient);

        $request->session()->regenerate();

        return redirect()->intended(route('patient.dashboard'));
    }
}
