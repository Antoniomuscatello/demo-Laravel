<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientAuth\AuthenticatedSessionController as PatientAuthenticatedSessionController;
use App\Http\Controllers\PatientAuth\RegisteredUserController as PatientRegisteredUserController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PatientPortal\DashboardController as PatientDashboardController;
use App\Http\Controllers\PatientReportController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('portal-pazienti')->name('patient.')->group(function () {
    Route::middleware('patient.guest')->group(function () {
        Route::get('login', [PatientAuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('login', [PatientAuthenticatedSessionController::class, 'store']);

        Route::get('registrazione', [PatientRegisteredUserController::class, 'create'])->name('register');
        Route::post('registrazione', [PatientRegisteredUserController::class, 'store']);
    });

    Route::middleware('patient.auth')->group(function () {
        Route::get('dashboard', PatientDashboardController::class)->name('dashboard');
        Route::post('logout', [PatientAuthenticatedSessionController::class, 'destroy'])->name('logout');
    });
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::patch('/appointments/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update');
    Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');

    Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');
    Route::get('/patients/create', [PatientController::class, 'create'])->name('patients.create');
    Route::get('/patients/report', PatientReportController::class)->name('patients.report');
    Route::post('/patients', [PatientController::class, 'store'])->name('patients.store');
    Route::get('/patients/{patient}', [PatientController::class, 'show'])->name('patients.show');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
