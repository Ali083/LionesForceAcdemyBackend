<?php

namespace App\Http\Requests;

class ResetPasswordRequest extends BaseApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => ['required', 'min:6', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return array_merge($this->emailFieldMessages(), $this->passwordFieldMessages());
    }
}
