<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ClientResource extends JsonResource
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
            'client_name' => $this->client_name,
            'client_contact_person' => $this->client_contact_person,
            'client_phone' => $this->client_phone,
            'address'               => $this->address,
            'email'                 => $this->email,
            'website_link'          => $this->website_link,
            'client_type'           => $this->client_type,
            'industry'              => $this->industry,
            'logo_url'              => $this->logo_path ? Storage::url($this->logo_path) : null,
        ];
    }
}
