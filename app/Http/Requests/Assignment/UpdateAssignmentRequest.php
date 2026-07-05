<?php

namespace App\Http\Requests\Assignment;

use App\Http\Requests\BaseApiFormRequest;

class UpdateAssignmentRequest extends BaseApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'course_id' => ['required', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'deadline' => ['required', 'date'],
        ];
    }
}
