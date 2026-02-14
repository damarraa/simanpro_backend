<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class VehicleRequisitionResource extends JsonResource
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
            'vr_number' => $this->vr_number,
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

            'project' => $this->whenLoaded('project', fn() => [
                'id' => $this->project->id,
                'job_name' => $this->project->job_name,
            ]),
            // 'requested_by' => $this->whenLoaded('requester', fn() => $this->requester->name),
            'requested_by' => $this->whenLoaded('requester', fn() => [
                'id' => $this->requester->id,
                'name' => $this->requester->name,
            ]),
            'items' => VehicleRequisitionItemResource::collection($this->whenLoaded('items')),
            'pdf_url' => $this->pdf_path ? Storage::url($this->pdf_path) : null,
        ];
    }
}
