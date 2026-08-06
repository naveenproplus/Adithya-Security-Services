<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SecurityEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'agent_id'        => 'required|exists:agents,id',
            'name'            => 'required|string|max:255',
            'mobile'          => 'nullable|numeric|digits_between:10,15',
            'work_location'   => 'required|string|max:255',
            'daily_salary'    => 'required|numeric|min:0',
            'extra_hour_rate' => 'required|numeric|min:0',
            'address'         => 'nullable|string|max:500',
            'id_proof_type'   => 'nullable|string|max:50',
            'id_proof_file'   => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:4096',
            'photo'           => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'is_active'       => 'required|boolean',
        ];
    }
}
