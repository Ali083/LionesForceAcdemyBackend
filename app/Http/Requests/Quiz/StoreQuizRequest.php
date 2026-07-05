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
}
