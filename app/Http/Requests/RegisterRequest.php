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
            'full_name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'email:filter', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^03\d{9}$/'],
            'device_id' => ['nullable', 'string', 'max:255'],
            'device_token' => ['nullable', 'string', 'max:512'],
        ];
    }

    public function messages(): array
    {
        return array_merge($this->emailFieldMessages(), $this->passwordFieldMessages(), [
            'full_name.required' => 'Full name is required.',
            'full_name.min' => 'Full name must be at least 2 characters.',
            'full_name.max' => 'Full name must not exceed 255 characters.',
            'email.max' => 'Email must not exceed 255 characters.',
            'password.string' => 'Password must be text.',
            'password.max' => 'Password must not exceed 255 characters.',
            'city.required' => 'City is required.',
            'city.max' => 'City must not exceed 255 characters.',
            'phone.required' => 'Phone number is required.',
            'phone.regex' => 'Please enter a valid phone number (e.g. 03XXXXXXXXX).',
            'device_id.string' => 'Device ID must be text.',
            'device_id.max' => 'Device ID is too long.',
            'device_token.string' => 'Device token must be text.',
            'device_token.max' => 'Device token is too long.',
        ]);
    }
}
