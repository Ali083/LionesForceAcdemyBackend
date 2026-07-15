<?php

namespace App\Http\Requests\CourseBuy;

use App\Http\Requests\BaseApiFormRequest;

class EnrollUserRequest extends BaseApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'course_id' => ['required', 'exists:courses,id'],
            'email' => ['required', 'email', 'exists:users,email'],
        ];
    }

    public function messages(): array
    {
        return array_merge($this->emailFieldMessages(), [
            'course_id.required' => 'Please select a course.',
            'course_id.exists' => 'The selected course was not found.',
        ]);
    }
}
