<?php

namespace App\Http\Requests\Quiz;

use App\Http\Requests\BaseApiFormRequest;

class StoreQuizRequest extends BaseApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'course_id' => ['required', 'exists:courses,id'],
            'title' => ['required', 'string'],
            'time_limit' => ['nullable', 'integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'course_id.required' => 'Please select a course.',
            'course_id.exists' => 'The selected course was not found.',
            'title.required' => 'Quiz title is required.',
            'time_limit.integer' => 'Time limit must be a number of minutes.',
        ];
    }
}
