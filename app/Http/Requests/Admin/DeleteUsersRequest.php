<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\BaseApiFormRequest;

class DeleteUsersRequest extends BaseApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ids' => ['required', 'array'],
            'ids.*' => ['exists:users,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'ids.required' => 'Please select at least one user to delete.',
            'ids.array' => 'User IDs must be provided as a list.',
            'ids.*.exists' => 'One or more selected users were not found.',
        ];
    }
}
