<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubSubWorkMaterial extends Model
{
    use HasFactory;

    protected $table = 'sub_sub_work_materials';
    protected $fillable = [
        'sub_sub_work_id',
        'material_id',
        'quantity'
    ];

    public function subSubWork(): BelongsTo
    {
        return $this->belongsTo(SubSubWork::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }
}
