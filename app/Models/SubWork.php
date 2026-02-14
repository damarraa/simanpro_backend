<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubWork extends Model
{
    protected $table = 'sub_works';

    protected $fillable = [
        'work_id',
        'name'
    ];

    public function work(): BelongsTo
    {
        return $this->belongsTo(Work::class);
    }

    public function subSubWorks(): HasMany
    {
        return $this->hasMany(SubSubWork::class);
    }

    public function masterMaterials(): HasMany
    {
        return $this->hasMany(SubWorkMaterial::class);
    }

    public function masterLabors(): HasMany
    {
        return $this->hasMany(SubWorkLabor::class);
    }
}
