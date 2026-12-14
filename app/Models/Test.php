<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Test extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'test_code',
        'name',
        'category',
        'description',
        'default_price',
        'processing_time',
        'is_active',
        'parameter',
        'unit',
        'nr_male',
        'nr_female',
    ];

    protected $casts = [
        'default_price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function patientVisitTests(): HasMany
    {
        return $this->hasMany(PatientVisitTest::class);
    }


    public function parameters()
    {
        return $this->hasMany(TestParameter::class)->orderBy('id');
    }

    public function subTests()
    {
        return $this->hasMany(SubTest::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

}
