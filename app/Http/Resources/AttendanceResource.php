<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AttendanceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $workingHours = null;
        if ($this->check_out_time) {
            $start = Carbon::parse($this->check_in_time);
            $end = Carbon::parse($this->check_out_time);
            $workingHours = $end->diff($start)->format('%H jam %I menit');
        }

        $statusLabel = 'Tepat Waktu';
        if ($this->is_late) {
            $statusLabel = 'Terlambat';
        } elseif ($this->is_wfh) {
            $statusLabel = 'WFH';
        } elseif ($this->is_onsite) {
            $statusLabel = 'On Site / Dinas Luar';
        }

        return [
            'id' => $this->id,
            'date' => $this->date->format('Y-m-d'),
            'user' => new UserResource($this->whenLoaded('user')),

            'status_label' => $statusLabel,
            'is_wfh' => (bool) $this->is_wfh,
            'is_onsite' => (bool) $this->is_onsite,
            'notes' => $this->notes,

            'check_in' => [
                'time' => Carbon::parse($this->check_in_time)->format('H:i'),
                'photo_url' => $this->check_in_photo ? url(Storage::url($this->check_in_photo)) : null,
                'location' => [
                    'lat' => $this->check_in_lat,
                    'long' => $this->check_in_long,
                ],
                'distance' => $this->check_in_distance_meter . ' meter',
            ],

            'check_out' => $this->check_out_time ? [
                'time' => Carbon::parse($this->check_out_time)->format('H:i'),
                'photo_url' => $this->check_out_photo ? url(Storage::url($this->check_out_photo)) : null,
                'location' => [
                    'lat' => $this->check_out_lat,
                    'long' => $this->check_out_long,
                ]
            ] : null,

            'working_hours' => $workingHours,
        ];
    }
}
