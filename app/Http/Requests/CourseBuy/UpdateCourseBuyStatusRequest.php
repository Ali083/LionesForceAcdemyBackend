<?php

namespace App\Http\Requests\CourseBuy;

use App\Http\Requests\BaseApiFormRequest;
use App\Models\CourseBuy;
use Illuminate\Validation\Rule;

class UpdateCourseBuyStatusRequest extends BaseApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([
                CourseBuy::ACCEPTED,
                CourseBuy::PENDING,
                CourseBuy::REJECTED,
            ])],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Purchase status is required.',
            'status.in' => 'Status must be accepted (1), pending (2), or rejected (3).',
        ];
    }
}
