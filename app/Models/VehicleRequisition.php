<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class VehicleRequisition extends Model
{
    protected $table = 'vehicle_requisitions';

    protected $fillable = [
        'vr_number',
        'project_id',
        'requested_by',
        'request_date',
        'pdf_path',
        'notes',
        'status',
        'approved_by',
        'approved_at',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(VehicleAssignment::class);
    }
    
    public function scopeVisibleTo($query, $user)
    {
        if ($user->hasAnyRole(['Logistic', 'Super Admin'])) {
            return $query;
        }

        return $query->where('requested_by', $user->id);
    }

    public function items(): HasMany
    {
        return $this->hasMany(VehicleRequisitionItem::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }
    
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
