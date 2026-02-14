<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class InventoryToolResource extends JsonResource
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
            'quantity' => (int) $this->quantity,
            'last_moved_at' => $this->last_moved_at,

            'tool' => [
                'id' => $this->tool->id,
                'name' => $this->tool->name,
                'tool_code' => $this->tool->tool_code,
                'category' => $this->tool->category,
                'brand' => $this->tool->brand,
                'serial_number' => $this->tool->serial_number,
                'condition' => $this->tool->condition,
                'pictures' => collect($this->tool->picture_path)->map(function ($path) {
                    return $path ? Storage::url($path) : null;
                }),
            ],
        ];
    }
}
