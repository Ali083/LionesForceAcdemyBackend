<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\BaseApiFormRequest;

class AdminRegisterUserRequest extends BaseApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6'],
            'city' => ['required', 'string'],
            'phone' => ['required'],
        ];
    }

    public function messages(): array
    {
        return array_merge($this->emailFieldMessages(), $this->passwordFieldMessages(), [
            'full_name.required' => 'Full name is required.',
            'city.required' => 'City is required.',
            'phone.required' => 'Phone number is required.',
        ]);
    }
}
