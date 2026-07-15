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

    public function messages(): array
    {
        return [
            'course_id.required' => 'Please select a course.',
            'course_id.exists' => 'The selected course was not found.',
            'title.required' => 'Assignment title is required.',
            'description.required' => 'Assignment description is required.',
            'deadline.required' => 'Assignment deadline is required.',
            'deadline.date' => 'Please provide a valid deadline date.',
        ];
    }
}
