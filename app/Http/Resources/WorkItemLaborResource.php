<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkItemLaborResource extends JsonResource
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
            'work_item_id' => $this->work_item_id,
            'labor_type_id' => $this->labor_type_id,
            'quantity' => (float) $this->quantity,
            'rate' => (float) $this->rate,

            // --- INI BAGIAN PALING PENTING ---
            // "Ketika relasi 'laborType' sudah di-load (eager loaded),
            // sertakan datanya di sini, diformat oleh LaborTypeResource."
            'laborType' => new LaborTypeResource($this->whenLoaded('laborType')),
        ];
    }
}
