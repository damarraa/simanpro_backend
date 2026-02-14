<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePdoRequest extends FormRequest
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
            'tgl_pdo' => 'required|date',
            'project_id' => 'required|exists:projects,id',
            // 'eviden_bon' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'eviden_bon' => 'nullable|array',
            'eviden_bon.*' => 'file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'items' => 'required|array|min:1',
            'items.*.uraian' => 'required|string',
            'items.*.volume' => 'required|numeric|min:0.01',
            'items.*.satuan' => 'required|string',
            'items.*.harga_satuan' => 'required|numeric|min:0',
        ];
    }
}
