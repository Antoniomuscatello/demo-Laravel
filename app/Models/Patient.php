<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Patient extends Authenticatable
{
    use HasFactory;
    use Notifiable;

    protected $fillable = [
        'first_name','last_name','gender','fiscal_code','birth_date','age','bmi','hba1c',
        'fasting_glucose','sbp','dbp','cholesterol','smoker','therapy','diagnosis','last_visit_at','notes','clinical_report',
        'email','password','email_verified_at',
        // 'doctor_id', // se usi il collegamento al medico (users)
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'birth_date'    => 'date',
        'last_visit_at' => 'date',
        'smoker'        => 'boolean',
        'bmi'           => 'decimal:1',
        'hba1c'         => 'decimal:1',
        'clinical_report' => 'array',
        'email_verified_at' => 'datetime',
    ];

    // Esempio: "Rossi M." (cognome + iniziale del nome)
    public function getLastNameWithInitialAttribute(): string
    {
        $initial = mb_substr($this->first_name ?? '', 0, 1);
        return trim("{$this->last_name} {$initial}.");
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class)->orderBy('scheduled_for');
    }

    // (Opzionale) relazione con l'utente/medico che segue il paziente
    // public function doctor()
    // {
    //     return $this->belongsTo(\App\Models\User::class, 'doctor_id');
    // }
}
