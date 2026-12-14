<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TestResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_visit_test_id',
        'parameter_name',
        'sub_test_name',
        'result_value',
        'unit',
        'reference_range',
        'remarks',
        'verified_by',
        'verified_at',
        'result_status',
        'pdf_path',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    public function patientVisitTest(): BelongsTo
    {
        return $this->belongsTo(PatientVisitTest::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
