<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AgentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name'      => 'required|string|max:255',
            'mobile'    => [
                'required', 'numeric', 'digits_between:10,15',
                Rule::unique('agents')->ignore($this->route('agent')),
            ],
            'email'     => 'nullable|email|max:255',
            'address'   => 'nullable|string|max:500',
            'is_active' => 'required|boolean',
        ];

        if ($this->isMethod('post')) {
            $rules['password'] = 'required|string|min:6|confirmed';
        }

        if ($this->isMethod('put') && $this->filled('password')) {
            $rules['password'] = 'nullable|string|min:6|confirmed';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'mobile.unique' => 'This mobile number is already registered as an Agent.',
        ];
    }
}
