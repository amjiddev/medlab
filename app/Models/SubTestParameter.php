<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubTestParameter extends Model
{
    protected $fillable = [
        'sub_test_id',
        'parameter',
        'unit',
        'nr_male',
        'nr_female',
    ];

    public function subTest(): BelongsTo
    {
        return $this->belongsTo(SubTest::class);
    }
}
