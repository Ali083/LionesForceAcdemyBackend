<?php

namespace App\Http\Requests\Quiz;

use App\Http\Requests\BaseApiFormRequest;

class UpdateQuizQuestionRequest extends BaseApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'quiz_id' => ['sometimes', 'exists:quizzes,id'],
            'question' => ['sometimes', 'string'],
            'options' => ['sometimes', 'array', 'min:4'],
            'correct_answer' => ['sometimes', 'string'],
        ];
    }
}
