<?php

namespace App\Http\Requests;

use App\Models\Client;
use Illuminate\Foundation\Http\FormRequest;

class StoreClientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
        // return $this->user()->can('create', Client::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'client_name' => 'required|string|max:255',
            'client_contact_person' => 'nullable|string|max:255',
            'client_phone' => 'nullable|string|numeric',
            'address' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'website_link' => 'nullable|url|max:255',
            'client_type' => 'required|in:Individu,Perusahaan,Distributor,Mitra',
            'industry' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }
}
