<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProjectWorkItem extends Model
{
    protected $table = 'project_work_items';

    protected $fillable = [
        // 'work_id',
        // 'sub_work_id',
        'work_template_id',
        'description',
        'unit',
        'volume',
        'unit_price',
        'total_planned_amount',
        'project_id',
        'contract_value',
        'realized_volume',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function work(): BelongsTo
    {
        return $this->belongsTo(Work::class);
    }

    public function subWork(): BelongsTo
    {
        return $this->belongsTo(SubWork::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(WorkActivityLog::class, 'work_item_id');
    }

    /**
     * Relasi ke master template (Self-Referencing).
     */
    public function template()
    {
        return $this->belongsTo(WorkTemplate::class, 'work_template_id');
    }

    /**
     * Accessor untuk memalsukan work_name (level 1) dari template.
     */
    public function getWorkNameAttribute()
    {
        if (!$this->relationLoaded('template')) {
            return null;
        }

        $template = $this->template;
        if (!$template) return null;

        if ($template->parent && $template->parent->parent_id) {
            return $template->parent->parent->name ?? null;
        }

        if ($template->parent) {
            return $template->parent->name ?? null;
        }

        return $template->name;
    }

    /**
     * Accessor untuk memalsukan sub_work_name (level 2/3) dari template.
     */
    public function getSubWorkNameAttribute()
    {
        if (!$this->relationLoaded('template')) {
            return null;
        }

        $template = $this->template;
        if (!$template || !$template->parent) {
            return null;
        }

        return $template->name;
    }

    /**
     * Relasi ke rincian material (HasMany).
     * Ini adalah method yang hilang dan menyebabkan error.
     */
    public function workItemMaterials(): HasMany
    {
        return $this->hasMany(WorkItemMaterials::class, 'work_item_id');
    }

    /**
     * Relasi ke rincian tenaga kerja (HasMany).
     * Ini juga method yang hilang.
     */
    public function workItemLabors(): HasMany
    {
        return $this->hasMany(WorkItemLabors::class, 'work_item_id');
    }

    /**
     * Update v1.0.1 - 24/09/25
     * Progress tracking antara ProjectWorkItem dan WorkActivityLog
     * ---
     * Update v2.0.1 - 15/10/25
     * Penambahan atribut 'margin' dan 'margin_percentage'
     * ---
     * Update v3.0.1 - 20/10/25
     * Penambahan atribut 'variance_volume', 'realized_amount', dan 'variance_amount'
     * Update v3.0.2 - 20/10/25
     * Pernambahan atribut 'total_material_cost' dan 'total_labor_cost'
     */
    protected $appends = [
        'total_realized',
        'remaining_volume',
        'margin',
        'margin_percentage',
        'variance_volume',
        'realized_amount',
        'variance_amount',
        'realized_margin',
        'realized_margin_percentage',
        'total_material_cost',
        'total_labor_cost',
    ];

    /**
     * Kalkulasi margin aktual berdasarkan nilai kontrak dan biaya realisasi.
     */
    public function getRealizedMarginAttribute()
    {
        return $this->contract_value - $this->realized_amount;
    }

    /**
     * Kalkulasi persentase margin aktual.
     */
    public function getRealizedMarginPercentageAttribute()
    {
        if ($this->contract_value > 0) {
            return ($this->realized_margin / $this->contract_value) * 100;
        }
        return 0;
    }

    /**
     * Kalkulasi selisih antara volume realisasi dan volume rencana.
     */
    public function getVarianceVolumeAttribute()
    {
        return $this->realized_volume - $this->volume;
    }

    /**
     * Kalkulasi total biaya realisasi berdasarkan harga satuan.
     */
    public function getRealizedAmountAttribute()
    {
        return $this->realized_volume * $this->unit_price;
    }

    /**
     * Kalkulasi selisih antara biaya realisasi dan biaya rencana.
     */
    public function getVarianceAmountAttribute()
    {
        return $this->realized_amount - $this->total_planned_amount;
    }

    /**
     * Kalkulasi margin antara nilai kontrak dan rencana anggaran.
     */
    public function getMarginAttribute()
    {
        return $this->contract_value - $this->total_planned_amount;
    }

    /**
     * Kalkulasi persentase margin.
     */
    public function getMarginPercentageAttribute()
    {
        if ($this->contract_value > 0) {
            return ($this->margin / $this->contract_value) * 100;
        }
        return 0;
    }

    public function getTotalRealizedAttribute()
    {
        // Update untuk N+1
        return (float) $this->realized_volume;
        
        // return $this->activityLogs()->sum('realized_volume');
    }

    public function getRemainingVolumeAttribute()
    {
        return $this->volume - $this->total_realized;
    }

    public function getTotalMaterialCostAttribute()
    {
        // return $this->workItemMaterials->sum(function ($material) {
        //     return $material->quantity * $material->unit_price;
        // });

        return $this->workItemMaterials()->sum(DB::raw('quantity * unit_price'));
    }

    public function getTotalLaborCostAttribute()
    {
        // return $this->workItemLabors->sum(function ($labor) {
        //     return $labor->quantity * $labor->rate;
        // });

        return $this->workItemLabors()->sum(DB::raw('quantity * rate'));
    }

    /**
     * Method untuk mengkalkulasi ulang biaya secara otomatis.
     */
    public function calculateAndUpdateCosts(): void
    {
        $this->refresh();
        Log::info('[Model] Method calculateAndUpdateCosts DIJALANKAN untuk Work Item ID: ' . $this->id);
        Log::info('[Model] Nilai Volume yang digunakan untuk kalkulasi: ' . $this->volume);

        $totalMaterialCost = $this->workItemMaterials()->sum(DB::raw('quantity * unit_price'));
        Log::info('[Model] Total Biaya Material Terhitung: ' . $totalMaterialCost);

        $totalLaborCost = $this->workItemLabors()->sum(DB::raw('quantity * rate'));
        Log::info('[Model] Total Biaya Jasa Terhitung: ' . $totalLaborCost);

        $this->unit_price = $totalMaterialCost + $totalLaborCost;
        $this->total_planned_amount = $this->unit_price * $this->volume;

        Log::info('[Model] Harga Satuan Baru: ' . $this->unit_price . ' | Total Rencana Baru: ' . $this->total_planned_amount);

        $this->saveQuietly();
        Log::info('[Model] Proses saveQuietly() selesai.');
    }
}
