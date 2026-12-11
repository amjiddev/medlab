<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_code',
        'name',
        'phone',
        'phone_normalized',
        'email',
        'gender',
        'date_of_birth',
        'age',
        'address',
        'notes',
    ];

    public function visits(): HasMany
    {
        return $this->hasMany(PatientVisit::class);
    }

    // Next simple sequential patient code: PAT-001, PAT-002, ...
    // Continues from the highest existing PAT-### number, so codes
    // stay in order even if a patient record was deleted.
    public static function nextPatientCode(): string
    {
        $max = 0;

        foreach (static::withTrashed()->where('patient_code', 'like', 'PAT-%')->pluck('patient_code') as $code) {
            if (preg_match('/^PAT-(\d+)$/', $code, $matches)) {
                $max = max($max, (int) $matches[1]);
            }
        }

        do {
            $max++;

            $code = 'PAT-' . str_pad($max, 3, '0', STR_PAD_LEFT);
        } while (static::withTrashed()->where('patient_code', $code)->exists());

        return $code;
    }
}
