<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ToolRequisition extends Model
{
    protected $table = 'tool_requisitions';

    protected $fillable = [
        'tr_number',
        'project_id',
        'origin_warehouse_id',
        'requested_by',
        'request_date',
        'status',
        'pdf_path',
        'notes',
        'approved_by',
        'approved_at',
        'returned_at',
        'received_by',
    ];
    
    protected $casts = [
        'request_date' => 'date',
        'approved_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
    
    public function originWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'origin_warehouse_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ToolRequisitionItem::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }
    
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
    
    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }
    
    public function scopeVisibleTo($query, $user)
    {
        if ($user->hasAnyRole(['Logistic', 'Super Admin'])) {
            return $query;
        }

        return $query->where('requested_by', $user->id);
    }
}
