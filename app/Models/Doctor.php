<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'doctor_code',
        'name',
        'qualification',
        'specialization',
        'clinic_name',
        'phone',
        'email',
        'address',
        'is_active',
    ];

    public function visits(): HasMany
    {
        return $this->hasMany(PatientVisit::class);
    }
}
