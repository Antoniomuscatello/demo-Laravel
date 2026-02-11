<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'scheduled_for',
        'duration_minutes',
        'type',
        'status',
        'location',
        'notes',
    ];

    protected $casts = [
        'scheduled_for' => 'datetime',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function getEndsAtAttribute(): ?\Illuminate\Support\Carbon
    {
        if (! $this->scheduled_for) {
            return null;
        }

        return $this->scheduled_for->clone()->addMinutes((int) $this->duration_minutes);
    }
}
