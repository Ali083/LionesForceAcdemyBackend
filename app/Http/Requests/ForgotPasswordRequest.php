<?php

namespace App\Http\Requests;

class ForgotPasswordRequest extends BaseApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'exists:users,email'],
        ];
    }

    public function messages(): array
    {
        return $this->emailFieldMessages();
    }
}
