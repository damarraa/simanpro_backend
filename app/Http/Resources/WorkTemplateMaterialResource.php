<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkTemplateMaterialResource extends JsonResource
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
            'work_template_id' => $this->work_template_id,
            'material_id' => $this->material_id,
            'quantity' => (float) $this->quantity,
            'name' => $this->whenLoaded('material', $this->name),
            'unit' => $this->whenLoaded('material', $this->unit),
        ];
    }
}
