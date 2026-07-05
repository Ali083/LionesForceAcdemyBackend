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
}
