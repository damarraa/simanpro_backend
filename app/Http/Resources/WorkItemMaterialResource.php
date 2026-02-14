<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkItemMaterialResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'project_work_item_id' => $this->project_work_item_id,
            'material_id' => $this->material_id,
            'quantity' => (float) $this->quantity,
            'unit' => $this->unit,
            'unit_price' => (float) $this->unit_price,

            // --- SERTAKAN DATA DARI RELASI 'material' ---
            // 'material' => new MaterialResource($this->whenLoaded('workItemMaterials')),
            // 'material' => new MaterialResource($this->whenLoaded('workItemMaterials.material')),
            'material' => new MaterialResource($this->whenLoaded('material')),
        ];
    }
}
