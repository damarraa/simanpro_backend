<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Presence extends Model
{
    protected $table = 'presences';

    protected $fillable = [
        'user_id',
        'date',
        'check_in_time',
        'check_in_lat',
        'check_in_long',
        'check_in_photo',
        'check_in_distance_meter',
        'check_out_time',
        'check_out_lat',
        'check_out_long',
        'check_out_photo',
        'is_wfh',
        'is_onsite',
        'notes',
        'is_late',
        'late_minutes'
    ];

    protected $casts = [
        'date' => 'date',
        'check_in_lat' => 'float',
        'check_in_long' => 'float',
        'is_wfh' => 'boolean',
        'is_onsite' => 'boolean',
        'is_late' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('date', now()->toDateString());
    }
}
