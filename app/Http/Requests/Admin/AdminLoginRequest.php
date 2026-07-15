<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\BaseApiFormRequest;

class AdminLoginRequest extends BaseApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'exists:admins,email'],
            'password' => ['required', 'min:6'],
        ];
    }

    public function messages(): array
    {
        return array_merge($this->emailFieldMessages(), $this->passwordFieldMessages(), [
            'email.exists' => 'No admin account found with this email address.',
        ]);
    }
}
