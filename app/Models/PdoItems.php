<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PdoItems extends Model
{
    protected $table = 'pdo_items';
    protected $guarded = ['id'];

    protected $fillable = [
        'pdo_transaction_id',
        'uraian',
        'volume',
        'satuan',
        'harga_satuan',
        'jumlah',
        'status',
        'catatan_revisi'
    ];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(PdoTransaction::class, 'pdo_transaction_id');
    }
}
