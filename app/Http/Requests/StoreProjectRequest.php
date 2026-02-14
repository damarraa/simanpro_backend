<?php

namespace App\Http\Requests;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

use function PHPSTORM_META\map;

class StoreProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // return false;
        return $this->user()->can('create', Project::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'contract_num' => 'required|string|max:255|unique:projects,contract_num',
            'job_name' => 'required|string|max:255',
            'client_id' => 'required|integer|exists:clients,id',
            'job_id' => 'required|integer|exists:job_types,id',
            'project_manager_id' => 'required|integer|exists:users,id',
            'default_warehouse_id' => 'required|integer|exists:warehouses,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'contract_value' => 'nullable|numeric|min:0',
            'total_budget' => 'nullable|numeric|min:0',
            'status' => 'required|in:On-Progress,Completed,Cancelled,Pending',
            'location' => 'nullable|string',
            'latitude' => 'nullable|string|max:255',
            'longitude' => 'nullable|string|max:255',
            'fund_source' => 'nullable|string|max:255',
            'contract_type' => 'nullable|string|max:255',

            /**
             * Update 11/07/2025
             * Modifikasi dan penambahan assign team.
             */
            // 'team_members' => 'nullable|array',
            // 'team_members.*' => 'integer|exists:users,id',

            /**
             * Update 01/09/2025
             * Modifkasi validasi team members.
             */
            'team_members' => 'nullable|array',
            'team_members.*.role_in_project' => 'required|string|max:255',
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
