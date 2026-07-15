<?php

namespace App\Http\Requests\Quiz;

use App\Http\Requests\BaseApiFormRequest;

class UpdateQuizRequest extends BaseApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'course_id' => ['sometimes', 'exists:courses,id'],
            'title' => ['sometimes', 'string'],
            'time_limit' => ['nullable', 'integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'course_id.exists' => 'The selected course was not found.',
            'title.string' => 'Quiz title must be text.',
            'time_limit.integer' => 'Time limit must be a number of minutes.',
        ];
    }
}
