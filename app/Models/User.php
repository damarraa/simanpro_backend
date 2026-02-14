<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasRoles, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'address',
        'phone',
        'signature',
        'is_active',
        'last_active_at',
        'profile_picture',
        'department_id',
        'office_id',
        'employee_id',
        'birth_date',
        'join_date',
        'job_title',
        'device_id',
        'face_embedding',
        'base_salary'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'face_embedding'
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_active_at' => 'datetime',
            'birth_date' => 'date',
            'join_date' => 'date',
            'base_salary' => 'decimal:2',
        ];
    }
    
    public function fcmTokens(): HasMany
    {
        return $this->hasMany(FcmToken::class);
    }
    
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function office(): BelongsTo
    {
        return $this->belongsTo(OfficeLocation::class, 'office_id');
    }

    public function presences(): HasMany
    {
        return $this->hasMany(Presence::class);
    }

    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function payrolls(): HasMany
    {
        return $this->hasMany(Payroll::class);
    }
    
    /**
     * PDO yang diajukan oleh User ini (sebagai Project Manager/Pemohon)
     */
    public function pdoRequests(): HasMany
    {
        return $this->hasMany(PdoTransaction::class, 'pemohon_id');
    }

    /**
     * PDO yang diperiksa oleh User ini (sebagai Finance/Pemeriksa)
     */
    public function pdoInspections(): HasMany
    {
        return $this->hasMany(PdoTransaction::class, 'pemeriksa_id');
    }

    /**
     * PDO yang disetujui oleh User ini (sebagai Direktur)
     */
    public function pdoApprovals(): HasMany
    {
        return $this->hasMany(PdoTransaction::class, 'direktur_id');
    }
}
