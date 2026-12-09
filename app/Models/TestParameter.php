<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestParameter extends Model
{
    protected $fillable = [
        'test_id',
        'parameter',
        'unit',
        'nr_male',
        'nr_female',
    ];

    public function test()
    {
        return $this->belongsTo(Test::class);
    }
}
