<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkTemplateLabor extends Model
{
    use HasFactory;

    protected $table = 'work_template_labors';

    protected $fillable = [
        'work_template_id',
        'labor_type_id',
        'quantity',
    ];

    public function workTemplate(): BelongsTo
    {
        return $this->belongsTo(WorkTemplate::class);
    }

    public function laborType(): BelongsTo
    {
        return $this->belongsTo(LaborType::class);
    }
}
