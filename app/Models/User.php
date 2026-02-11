<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * Nome del guard usato da Spatie (coerente con Breeze).
     *
     * Se usi anche API con Sanctum e ruoli separati,
     * potresti impostare 'api' su token endpoints.
     */
    protected string $guard_name = 'web';

    /**
     * Attributi assegnabili in massa.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * Attributi nascosti in serializzazione.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Cast degli attributi.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    
    public function isAdmin(): bool
    {
        return $this->hasRole('ADMIN');
    }

    public function isMedico(): bool
    {
        return $this->hasRole('MEDICO');
    }

    public function isInfermiere(): bool
    {
        return $this->hasRole('INFERMIERE');
    }

    public function isPaziente(): bool
    {
        return $this->hasRole('PAZIENTE');
    }
}
