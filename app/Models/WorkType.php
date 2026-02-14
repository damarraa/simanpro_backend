<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkType extends Model
{
    use HasFactory;

    protected $table = 'work_types';
    protected $fillable = [
        'name',
        'reference_source',
        'description',
        'version',
        'is_active'
    ];

    public function works(): HasMany
    {
        return $this->hasMany(Work::class);
    }
}
