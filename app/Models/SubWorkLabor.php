<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubWorkLabor extends Model
{
    use HasFactory;

    protected $table = 'sub_work_labors';
    public $timestamps = false;

    protected $fillable = [
        'sub_work_id',
        'labor_type_id',
        'quantity'
    ];

    public function subWork(): BelongsTo
    {
        return $this->belongsTo(SubWork::class);
    }

    public function laborType(): BelongsTo
    {
        return $this->belongsTo(LaborType::class);
    }
}
