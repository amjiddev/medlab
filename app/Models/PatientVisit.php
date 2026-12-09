<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PatientVisit extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'visit_code',
        'patient_id',
        'doctor_id',
        'registration_date',
        'subtotal',
        'discount',
        'total_amount',
        'paid_amount',
        'remaining_balance',
        'payment_status',
        'visit_status',
        'notes',
    ];

    protected $casts = [
        'registration_date' => 'datetime',
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_balance' => 'decimal:2',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function visitTests(): HasMany
    {
        return $this->hasMany(PatientVisitTest::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
    public function emailLogs(): HasMany
    {
    return $this->hasMany(EmailLog::class);
    }
}
