<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubTest extends Model
{
    protected $fillable = [
        'test_id',
        'name',
        'sort_order',
    ];

    public function test(): BelongsTo
    {
        return $this->belongsTo(Test::class);
    }

    public function parameters(): HasMany
    {
        return $this->hasMany(SubTestParameter::class)->orderBy('id');
    }
}
