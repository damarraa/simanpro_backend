<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreToolRequisitionRequest extends FormRequest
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
            'request_date' => 'nullable|date',
            'notes'        => 'nullable|string',
            'items'        => 'required|array|min:1',

            'items.*.quantity_requested' => 'required|integer|min:1',

            // 1. ATURAN UNTUK tool_id (Alat LAMA)
            'items.*.tool_id' =>
            'required_without:items.*.new_tool_data|nullable|integer|exists:tools,id|prohibits:items.*.new_tool_data',

            // 2. ATURAN UNTUK new_tool_data (Alat BARU)
            'items.*.new_tool_data' =>
            'required_without:items.*.tool_id|nullable|array|prohibits:items.*.tool_id',

            // 3. ATURAN UNTUK DETAIL new_tool_data
            // Kita HANYA butuh 'name'
            'items.*.new_tool_data.name' => 'required_with:items.*.new_tool_data|string|max:255',
        ];

        // return [
        //     // Validasi
        //     'project_id' => 'required|integer|exists:projects,id',
        //     'request_date' => 'required|date',
        //     'notes' => 'nullable|string',

        //     // Rincian item
        //     'items' => 'required|array|min:1',
        //     'items.*.tool_id' => 'required|integer|exists:tools,id',
        //     'items.*.quantity_requested' => 'required|integer|min:1',
        // ];
    }
}
