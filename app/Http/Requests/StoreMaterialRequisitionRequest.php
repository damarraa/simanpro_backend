<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMaterialRequisitionRequest extends FormRequest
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
            'request_date' => 'required|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.quantity_requested' => 'required|numeric|min:0.01',

            // 1. ATURAN UNTUK material_id
            'items.*.material_id' => 
                'required_without:items.*.new_material_data|nullable|integer|exists:materials,id|prohibits:items.*.new_material_data',
            
            // 2. ATURAN UNTUK new_material_data
            'items.*.new_material_data' => 
                'required_without:items.*.material_id|nullable|array|prohibits:items.*.material_id',
            
            // 3. ATURAN UNTUK DETAIL new_material_data
            'items.*.new_material_data.name' => 'required_with:items.*.new_material_data|string|max:255',
            'items.*.new_material_data.unit' => 'required_with:items.*.new_material_data|string|max:100',
        ];

        // return [
        /**
         * Validasi data utama permintaan barang / MR
         * Tidak menggunakan project_id karena perubahan route nested 21/08/25
         */

        // 'request_date' => 'required|date',
        // 'notes' => 'nullable|string',

        // Validasi untuk rincian item (array)
        // 'items' => 'required|array|min:1',
        // 'items.*.quantity_requested' => 'required|numeric|min:0.01',

        // 'items.*.material_id' => 'nullable|integer|exists:materials,id|prohibited_if:items.*.new_material_data,!=,null',
        // 'items.*.new_material_data' => 'nullable|array|prohibited_if:items.*.material_id,!=,null',
        // 'items.*.new_material_data.name' => 'required_with:items.*.new_material_data|string|max:255',
        // 'items.*.new_material_data' => 'required_with:items.*.new_material_data|string|max:100'
        // ];
    }
}
