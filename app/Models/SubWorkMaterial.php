<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubWorkMaterial extends Model
{
    use HasFactory;

    protected $table = 'sub_work_materials';
    public $timestamps = false;

    protected $fillable = [
        'sub_work_id',
        'material_id',
        'quantity'
    ];

    public function subWork(): BelongsTo
    {
        return $this->belongsTo(SubWork::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }
}
