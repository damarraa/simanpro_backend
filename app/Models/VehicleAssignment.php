<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleAssignment extends Model
{
    use HasFactory;

    protected $table = 'vehicle_assignments';

    protected $fillable = [
        'vehicle_id',
        'user_id',
        'project_id',
        'vehicle_requisition_id',
        'start_datetime',
        'end_datetime',
        'start_odometer',
        'end_odometer',
        'return_pdf_path',
        'received_by',
        'notes',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    public function vehicleRequisition(): BelongsTo
    {
        return $this->belongsTo(VehicleRequisition::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }
    
    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}
