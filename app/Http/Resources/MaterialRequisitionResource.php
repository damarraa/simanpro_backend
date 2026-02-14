<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class MaterialRequisitionResource extends JsonResource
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
            'mr_number' => $this->mr_number,
            'request_date' => $this->request_date,
            'status' => $this->status,
            'notes' => $this->notes,
            'approved_at' => $this->approved_at,
            'approver' => $this->whenLoaded('approver', function () {
                return [
                    'id' => $this->approver->id,
                    'name' => $this->approver->name,
                ];
            }),

            // Relasi
            'project' => $this->whenLoaded('project', fn() => [
                'id' => $this->project->id,
                'job_name' => $this->project->job_name,
            ]),
            
            'requested_by_id' => $this->requested_by,
            'requested_by' => $this->whenLoaded('requester', fn() => $this->requester->name),
            'requester' => $this->whenLoaded('requester', function () {
                return [
                    'id' => $this->requester->id,
                    'name' => $this->requester->name,
                ];
            }),
            
            // 'requested_by' => $this->whenLoaded('requester', fn() => $this->requester->name),

            // Rincian
            'items' => MaterialRequisitionItemResource::collection($this->whenLoaded('items')),
            'pdf_url' => $this->pdf_path ? Storage::url($this->pdf_path) : null,
        ];
    }
}
