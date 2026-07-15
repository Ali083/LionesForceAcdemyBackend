<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\BaseApiFormRequest;

class AdminUpdateUserRequest extends BaseApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'full_name' => ['required', 'string'],
            'email' => ['required', 'email', 'unique:users,email,' . $id],
            'password' => ['nullable', 'min:6'],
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
