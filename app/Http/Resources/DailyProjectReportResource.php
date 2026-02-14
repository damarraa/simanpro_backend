<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class DailyProjectReportResource extends JsonResource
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
            'report_date' => $this->report_date,
            'weather' => $this->weather,
            'personnel_count' => $this->personnel_count,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'notes' => $this->notes,
            'supervisor_name' => $this->supervisor_name,
            'supervisor_position' => $this->supervisor_position,
            'supervisor_signature' => $this->supervisor_signature,
            'pictures' => collect($this->pictures)->map(function ($path) {
                return $path ? Storage::url($path) : null;
            }),
            'attachments' => collect($this->attachments)->map(function ($path) {
                return $path ? Storage::url($path) : null;
            }),
            'project' => $this->whenLoaded('project', fn() => [
                'id' => $this->project->id,
                'name' => $this->project->job_name,
            ]),
            'submitted_by' => $this->whenLoaded('submittedBy', fn() => [
                'id' => $this->submittedBy->id,
                'name' => $this->submittedBy->name,
            ]),
            'activities' => WorkActivityLogResource::collection($this->workActivities),
            // 'activities' => WorkActivityLogResource::collection($this->whenLoaded('workActivities')),
        ];
    }
}
