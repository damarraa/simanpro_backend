<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('client'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'client_name' => 'sometimes|required|string|max:255',
            'client_contact_person' => 'sometimes|nullable|string|max:255',
            'client_phone' => 'sometimes|nullable|string|numeric',
            'address' => 'sometimes|nullable|string',
            'email' => 'sometimes|nullable|email|max:255',
            'website_link' => 'sometimes|nullable|url|max:255',
            'client_type' => 'sometimes|required|in:Individu,Perusahaan,Distributor,Mitra',
            'industry' => 'sometimes|nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }
}
