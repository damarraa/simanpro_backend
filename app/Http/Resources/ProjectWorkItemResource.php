<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectWorkItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $totalRealized = $this->activityLogs()->sum('realized_volume');
        $remainingVolume = (float) $this->volume - $totalRealized;

        // --- Refactor ke Self-Referencing ---
        return [
            'id' => $this->id,
            'project_id' => $this->project_id,
            'work_template_id' => $this->work_template_id,
            'work_name' => $this->work_name,
            'sub_work_name' => $this->sub_work_name,
            'unit' => $this->unit,

            // Tracking progress
            'planned_volume' => (float) $this->volume,
            'total_realized' => (float) $totalRealized,
            'remaining_volume' => max(0, $remainingVolume),

            'unit_price' => (float) $this->unit_price, // Hasil kalkulasi otomatis
            'total_planned_amount' => (float) $this->total_planned_amount, // Hasil kalkulasi otomatis
            'description' => $this->description,
            'contract_value' => (float) $this->contract_value,
            'realized_volume' => (float) $this->realized_volume,

            'realized_amount' => $this->realized_amount,
            'variance_volume' => $this->variance_volume,
            'variance_amount' => $this->variance_amount,

            'margin' => $this->margin,
            'margin_percentage' => $this->margin_percentage,
            'total_realized' => $this->total_realized,
            'remaining_volume' => $this->remaining_volume,
            'realized_margin' => $this->realized_margin,
            'realized_margin_percentage' => $this->realized_margin_percentage,

            'total_material_cost' => $this->total_material_cost,
            'total_labor_cost' => $this->total_labor_cost,

            'materials' => WorkItemMaterialResource::collection(
                $this->whenLoaded('workItemMaterials')
            ),

            'labors' => WorkItemLaborResource::collection(
                $this->whenLoaded('workItemLabors')
            ),
        ];
        
        // --- Original ---
        // return [
        //     'id' => $this->id,
        //     'project_id' => $this->project_id,
        //     'work_id' => $this->work_id,
        //     'sub_work_id' => $this->sub_work_id,
        //     'work_name' => $this->work->name,
        //     'sub_work_name' => $this->subWork->name ?? null,
        //     'unit' => $this->unit,

        //     // Tracking progress
        //     'planned_volume' => (float) $this->volume,
        //     'total_realized' => (float) $totalRealized,
        //     'remaining_volume' => max(0, $remainingVolume),

        //     'unit_price' => (float) $this->unit_price, // Hasil kalkulasi otomatis
        //     'total_planned_amount' => (float) $this->total_planned_amount, // Hasil kalkulasi otomatis
        //     'description' => $this->description,
        //     'contract_value' => (float) $this->contract_value,
        //     'realized_volume' => (float) $this->realized_volume,

        //     'realized_amount' => $this->realized_amount,
        //     'variance_volume' => $this->variance_volume,
        //     'variance_amount' => $this->variance_amount,

        //     'margin' => $this->margin,
        //     'margin_percentage' => $this->margin_percentage,
        //     'total_realized' => $this->total_realized,
        //     'remaining_volume' => $this->remaining_volume,
        //     'realized_margin' => $this->realized_margin,
        //     'realized_margin_percentage' => $this->realized_margin_percentage,

        //     'total_material_cost' => $this->total_material_cost,
        //     'total_labor_cost' => $this->total_labor_cost,

        //     'materials' => WorkItemMaterialResource::collection(
        //         $this->whenLoaded('workItemMaterials')
        //     ),

        //     'labors' => WorkItemLaborResource::collection(
        //         $this->whenLoaded('workItemLabors')
        //     ),

        //     // Tampilkan juga detail material & jasa jika sudah di-load
        //     // 'materials' => WorkItemMaterialResource::collection($this->whenLoaded(['workItemMaterials'])),
        //     // 'materials' => WorkItemMaterialResource::collection($this->whenLoaded(['material'])),
        //     // 'labors' => WorkItemLaborResource::collection($this->whenLoaded('workItemLabors')),
        // ];
    }
}
