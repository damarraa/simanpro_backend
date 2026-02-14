<?php

namespace App\Http\Requests;

use App\Models\WorkActivityLog;
use Illuminate\Foundation\Http\FormRequest;

class StoreWorkActivityLogRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', WorkActivityLog::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'activities' => 'required|array|min:1',

            // Validasi field di dalam array menggunakan wildcard (*)
            'activities.*.work_item_id' => 'required|integer|exists:project_work_items,id',
            'activities.*.realized_volume' => 'required|numeric|min:0',
            'activities.*.realization_date' => 'required|date',
            'activities.*.notes' => 'nullable|string',

            // Validasi File Upload dalam struktur array
            // Frontend nanti mengirim: activities[0][realization_docs][0]
            'activities.*.realization_docs' => 'sometimes|nullable|array',
            'activities.*.realization_docs.*' => 'image|mimes:png,jpg,jpeg,webp|max:2048',

            'activities.*.control_docs' => 'sometimes|nullable|array',
            'activities.*.control_docs.*' => 'image|mimes:png,jpg,jpeg,webp|max:2048',
        ];
        
        // return [
        //     'work_item_id' => 'required|integer|exists:project_work_items,id',
        //     'realized_volume' => 'required|numeric|min:0',
        //     'realization_date' => 'required|date',
        //     'notes' => 'nullable|string',
        //     'realization_docs' => 'sometimes|nullable|array',
        //     'realization_docs.*' => 'image|mimes:png,jpg,jpeg,webp|max:2048',
        //     'control_docs' => 'sometimes|nullable|array',
        //     'control_docs.*' => 'image|mimes:png,jpg,jpeg,webp|max:2048',
        // ];
    }
}
