<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkTemplateResource extends JsonResource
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
            'name' => $this->name,
            'parent_id' => $this->parent_id,
            'children' => WorkTemplateResource::collection($this->whenLoaded('recursiveChildren')),
            'materials' => WorkTemplateMaterialResource::collection($this->whenLoaded('materials')),
            'labors' => WorkTemplateLaborResource::collection($this->whenLoaded('labors')),
        ];
    }
}
