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
}
