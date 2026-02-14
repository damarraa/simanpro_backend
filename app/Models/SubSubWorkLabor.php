<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubSubWorkLabor extends Model
{
    use HasFactory;

    protected $table = 'sub_sub_work_labors';
    protected $fillable = [
        'sub_sub_work_id',
        'labor_type_id',
        'quantity'
    ];

    public function subSubWork(): BelongsTo
    {
        return $this->belongsTo(SubSubWork::class);
    }

    public function laborType(): BelongsTo
    {
        return $this->belongsTo(LaborType::class);  
    }
}
