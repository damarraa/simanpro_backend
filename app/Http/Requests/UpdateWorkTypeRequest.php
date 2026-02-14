<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWorkTypeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255|unique:work_types,name',
            'reference_source' => 'sometimes|string|max:255',
            'description' => 'sometimes|nullable|string',
            'version' => 'sometimes|nullable|string|max:50',
            'is_active' => 'sometimes|boolean',
        ];
    }
}
