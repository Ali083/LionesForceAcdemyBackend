<?php

namespace App\Http\Requests;

class RegisterRequest extends BaseApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6'],
            'city' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string'],
            'device_id' => ['nullable', 'string'],
            'device_token' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return array_merge($this->emailFieldMessages(), $this->passwordFieldMessages(), [
            'full_name.required' => 'Full name is required.',
            'city.required' => 'City is required.',
            'phone.required' => 'Phone number is required.',
            'device_id.string' => 'Device ID must be text.',
        ]);
    }
}
