<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class PatientAuthenticate extends Middleware
{
    protected function authenticate($request, array $guards)
    {
        parent::authenticate($request, ['patient']);
    }

    protected function redirectTo($request): ?string
    {
        return $request->expectsJson() ? null : route('patient.login');
    }
}

