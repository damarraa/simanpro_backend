<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class UserResource extends JsonResource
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
            'email' => $this->email,
            'address' => $this->address,
            'phone' => $this->phone,
            'is_active' => (bool) $this->is_active,
            'last_active_at' => $this->last_active_at,
            'profile_picture' => $this->profile_picture ? Storage::url($this->profile_picture) : null,
            'signature' => $this->signature ? Storage::url($this->signature) : null,
            'roles' => $this->whenLoaded('roles', fn() => $this->roles->pluck('name')),
            'permissions' => $this->whenLoaded('roles', function () {
                return $this->getAllPermissions()->pluck('name');
            }),
            
            'employee_id' => $this->employee_id,
            'job_title' => $this->job_title,
            'join_date' => $this->join_date ? $this->join_date->format('Y-m-d') : null,
            'birth_date' => $this->birth_date ? $this->birth_date->format('Y-m-d') : null,
            'base_salary' => $this->base_salary,
            'device_id' => $this->device_id,

            'department_id' => $this->department_id,
            'department' => $this->whenLoaded('department', function() {
                return [
                    'id' => $this->department->id,
                    'name' => $this->department->name
                ];
            }),

            'office_id' => $this->office_id,
            'office' => $this->whenLoaded('office', function() {
                return [
                    'id' => $this->office->id,
                    'name' => $this->office->name,
                    'address' => $this->office->address
                ];
            }),
            
            'pivot' => $this->whenPivotLoaded('project_user', function () {
                return [
                    'role_in_project' => $this->pivot->role_in_project,
                    'external_member_name' => $this->pivot->external_member_name,
                ];
            }),
        ];
    }
}
