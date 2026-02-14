<?php

namespace App\Http\Requests;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // return false;
        return $this->user()->can('update', $this->route('project'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'contract_num' => 'sometimes|required|string|max:255|unique:projects,contract_num,' . $this->route('project')->id,
            'job_name' => 'sometimes|required|string|max:255',
            'client_id' => 'sometimes|required|integer|exists:clients,id',
            'job_id' => 'sometimes|required|integer|exists:job_types,id',
            'project_manager_id' => 'sometimes|required|integer|exists:users,id',
            'default_warehouse_id' => 'sometimes|required|integer|exists:warehouses,id',
            'start_date' => 'sometimes|required|date',
            'end_date' => 'sometimes|required|date|after_or_equal:start_date',
            'contract_value' => 'sometimes|required|numeric|min:0',
            'total_budget' => 'sometimes|required|numeric|min:0',
            'status' => 'sometimes|required|in:On-Progress,Completed,Cancelled,Pending',
            'location' => 'sometimes|nullable|string',
            'latitude' => 'sometimes|nullable|string|max:255',
            'longitude' => 'sometimes|nullable|string|max:255',
            'fund_source' => 'sometimes|nullable|string|max:255',
            'contract_type' => 'sometimes|nullable|string|max:255',

            /**
             * Update 11/07/2025
             * Modifikasi dan penambahan assign team.
             */
            // 'team_members' => 'sometimes|nullable|array',
            // 'team_members.*' => 'sometimes|integer|exists:users,id',

            /**
             * Update 09/09/2025
             * Modifikasi teams() menjadi teamMembers() dan penambahan contacts.
             */
            'team_members' => 'nullable|array',
            'team_members.*.role_in_project' => 'sometimes|nullable|string|max:255',
            'team_members.*.user_id' => [
                'nullable',
                'integer',
                'exists:users,id',
                // Changes 08/09/2025
                'required_without:team_members.*.contact_id',

                // Original
                // Rule::requiredIf(empty($this->input('team_members.*.contact_id')))
            ],
            'team_members.*.contact_id' => [
                'nullable',
                'integer',
                'exists:contacts,id',
                // Changes 08/09/2025
                'required_without:team_members.*.user_id',

                // Original
                // Rule::requiredIf(empty($this->input('team_members.*.user_id')))
            ],
        ];
    }
}
