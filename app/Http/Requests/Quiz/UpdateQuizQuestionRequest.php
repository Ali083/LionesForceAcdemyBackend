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

    public function messages(): array
    {
        return [
            'quiz_id.exists' => 'The selected quiz was not found.',
            'question.string' => 'Question text must be text.',
            'options.array' => 'Options must be a list.',
            'options.min' => 'At least 4 answer options are required.',
            'correct_answer.string' => 'Correct answer must be text.',
        ];
    }
}
