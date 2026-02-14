<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaterialRequisition extends Model
{
    protected $table = 'material_requisitions';

    protected $fillable = [
        'mr_number',
        'project_id',
        'requested_by',
        'request_date',
        'status',
        'pdf_path',
        'notes',
        'approved_by',
        'approved_at',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(MaterialRequisitionItem::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }
    
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
    
    public function scopeVisibleTo($query, $user)
    {
        if ($user->hasAnyRole(['Logistic', 'Super Admin'])) {
            return $query;
        }

        return $query->where('requested_by', $user->id);
    }
}
