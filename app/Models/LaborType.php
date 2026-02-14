<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaborType extends Model
{
    protected $table = 'labor_types';

    protected $fillable = [
        'name',
        'unit',
        'rate',
        'description',
    ];
}
