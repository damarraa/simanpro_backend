<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkTemplateLaborResource extends JsonResource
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
            'labor_type_id' => $this->labor_type_id,
            'quantity' => (float) $this->quantity,
            'name' => $this->whenLoaded('laborType', $this->laborType->name),
            'unit' => $this->whenLoaded('laborType', $this->laborType->unit)
        ];
    }
}
