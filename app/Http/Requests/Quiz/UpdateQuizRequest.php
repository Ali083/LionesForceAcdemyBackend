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
}
