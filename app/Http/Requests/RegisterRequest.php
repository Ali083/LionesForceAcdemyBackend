<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends BaseApiFormRequest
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
            'device_id' => ['required', 'string'],
            'device_token' => ['nullable', 'string'],
        ];
    }
}
