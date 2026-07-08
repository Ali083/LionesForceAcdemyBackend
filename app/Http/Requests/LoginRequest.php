<?php

namespace App\Http\Requests;

class LoginRequest extends BaseApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6'],
            'device_id' => ['nullable', 'string'],
            'device_token' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return array_merge($this->emailFieldMessages(), $this->passwordFieldMessages(), [
            'device_id.string' => 'Device ID must be text.',
        ]);
    }
}
