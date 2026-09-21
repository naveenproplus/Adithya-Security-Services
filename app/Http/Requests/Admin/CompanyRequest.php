<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'agent_id'  => 'required|exists:agents,id',
            'name'      => 'required|string|max:255',
            'mobile'    => 'nullable|numeric|digits_between:10,15',
            'email'     => 'nullable|email|max:255',
            'address'   => 'nullable|string|max:500',
            'is_active' => 'required|boolean',
        ];
    }
}
