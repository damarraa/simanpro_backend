<?php

namespace App\Models;

use Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PdoTransaction extends Model
{
    protected $table = 'pdo_transactions';
    protected $guarded = ['id'];

    protected $fillable = [
        'no_pdo',
        'tgl_pdo',
        'project_id',
        'pemohon_id',
        'pemeriksa_id',
        'direktur_id',
        'eviden_bon_path',
        'pdf_url',
        'total_jumlah',
        'status'
    ];

    protected $casts = [
        'tgl_pdo' => 'date',
        'total_jumlah' => 'decimal:2',
        'eviden_bon_path' => 'array',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PdoItems::class, 'pdo_transaction_id');
    }

    public function pemohon(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pemohon_id');
    }

    public function pemeriksa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pemeriksa_id');
    }

    public function direktur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'direktur_id');
    }

    // Panggil: $pdo->pemohon_name
    protected function pemohonName(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->pemohon ? $this->pemohon->name : '-'
        );
    }

    // Panggil: $pdo->pemeriksa_name
    protected function pemeriksaName(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->pemeriksa ? $this->pemeriksa->name : 'Belum Diperiksa'
        );
    }

    // Panggil: $pdo->direktur_name
    protected function direkturName(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->direktur ? $this->direktur->name : 'Belum Disetujui'
        );
    }

    // Panggil: $pdo->status_label
    protected function statusLabel(): Attribute
    {
        return Attribute::make(
            get: function () {
                // Prioritaskan kolom status dari DB jika sudah diisi selain DRAFT
                if ($this->status && $this->status !== 'DRAFT') {
                    // Mapping cantik untuk tampilan frontend (Opsional)
                    return match ($this->status) {
                        'APPROVED_BY_FINANCE' => 'Checked by Finance',
                        'APPROVED' => 'Approved',
                        default => $this->status
                    };
                }

                // Fallback logic lama (jika kolom status masih kosong/migrasi data lama)
                if ($this->direktur_id)
                    return 'Approved';
                if ($this->pemeriksa_id)
                    return 'Checked by Finance';
                return 'Draft';
            }
        );
    }
}
