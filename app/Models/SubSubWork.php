<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubSubWork extends Model
{
    protected $table = 'sub_sub_works';
    protected $fillable = [
        'sub_work_id',
        'name',
    ];

    public function subWork(): BelongsTo
    {
        return $this->belongsTo(SubWork::class);
    }

    public function materials(): HasMany
    {
        return $this->hasMany(SubSubWorkMaterial::class);
    }

    public function labors(): HasMany
    {
        return $this->hasMany(SubSubWorkLabor::class);
    }
}
