<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkTemplateMaterial extends Model
{
    use HasFactory;

    protected $table = 'work_template_materials';

    protected $fillable = [
        'work_template_id',
        'material_id',
        'quantity'
    ];

    public function workTemplate(): BelongsTo
    {
        return $this->belongsTo(WorkTemplate::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }
}
