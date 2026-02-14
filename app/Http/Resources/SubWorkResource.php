<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Validation\Rule;

class SubWorkResource extends JsonResource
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
            // 'work_id' => $this->work_id,
            'name' => $this->name,
            'work' => $this->whenLoaded('work', fn() => [
                'id' => $this->work->id,
                'name' => $this->work->name,
                'work_type' => new WorkTypeResource($this->work->workType),
            ])
        ];
    }
}
