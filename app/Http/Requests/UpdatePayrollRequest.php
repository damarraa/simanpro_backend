<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePayrollRequest extends FormRequest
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
            'period_start' => 'sometimes|date',
            'period_end' => 'sometimes|date|after_or_equal:period_start',
            'base_salary' => 'sometimes|numeric|min:0',
            'total_allowance' => 'nullable|numeric|min:0',
            'total_deduction' => 'nullable|numeric|min:0',
            'status' => 'in:Draft,Processed,Paid',
            'payment_date' => 'nullable|date',
        ];
    }
}
