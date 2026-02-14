<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectTeamMemberResource extends JsonResource
{
    /**
     * Newest v1 - 22/10/25.
     * Modifikasi relasi - 08/09/25
     * Modifikasi resource json v1 - 11/09/25
     * Modifikasi resource json suit mobile v1 - 22/10/25.
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $user = $this->relationLoaded('user') ? $this->user : null;
        $contact = $this->relationLoaded('contact') ? $this->contact : null;

        $memberData = $user ?? $contact;

        return [
            'id' => $this->id,
            'role_in_project' => $this->role_in_project,
            'name' => $memberData?->name ?? 'Data tidak termuat',
            'email' => $memberData?->email ?? null,
            'phone' => $memberData?->phone ?? null,
            'type' => $this->user_id ? 'Internal' : 'Eksternal',
        ];
    }


    /**
     * Original version.
     * Modifikasi relasi - 08/09/25
     * Modifikasi resource json v1 - 11/09/25
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    // public function toArray(Request $request): array
    // {
    //     // Changes 08/09/2025
    //     $memberData = $this->whenLoaded('user') ?? $this->whenLoaded('contact');

    //     if (!$memberData) {
    //         return [
    //             'id' => $this->id,
    //             'role_in_project' => $this->role_in_project,
    //             'name' => 'Data tidak termuat',
    //             'type' => $this->user_id ? 'Internal' : 'Eksternal',
    //         ];
    //     }

    //     return [
    //         // 'team_membership_id' => $this->id, // Changes 08/09/2025 for ProjectTeamTable
    //         // 'id' => $memberData->id,
    //         // Changes 11/09/2025 for ProjectTeamTable
    //         'id' => $this->id,
    //         'role_in_project' => $this->role_in_project,
    //         'name' => $memberData->name,
    //         'email' => $memberData->email ?? null,
    //         'phone' => $memberData->phone ?? null,
    //         'type' => $this->user_id ? 'Internal' : 'Eksternal',
    //     ];
    // }
}
