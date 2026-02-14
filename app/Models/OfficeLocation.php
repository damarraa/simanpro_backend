<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OfficeLocation extends Model
{
    protected $table = 'office_locations';

    protected $fillable = [
        'name',
        'address',
        'latitude',
        'longitude',
        'radius_meter'
    ];

    protected $cast = [
        'latitude' => 'float',
        'longitude' => 'float',
        'radius_meter' => 'integer'
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'office_id');
    }
}
