<?php

namespace App\Http\Requests;

use App\Models\VehicleAssignment;
use Illuminate\Foundation\Http\FormRequest;

class StoreBulkVehicleAssignmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
        // return $this->user()->can('create', VehicleAssignment::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'assignments' => 'required|array|min:1',
            'assignments.*.vehicle_requisition_item_id' => 'required|integer|exists:vehicle_requisition_items,id',
            'assignments.*.project_id' => 'required|integer|exists:projects,id',
            'assignments.*.vehicle_id' => 'required|integer|exists:vehicles,id',
            'assignments.*.user_id' => 'required|integer|exists:users,id',
            'assignments.*.start_datetime' => 'required|date',
            'assignments.*.start_odometer' => 'required|integer|min:0',
        ];
    }
}
