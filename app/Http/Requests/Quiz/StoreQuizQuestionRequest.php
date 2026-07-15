<?php

namespace App\Http\Requests\Quiz;

use App\Http\Requests\BaseApiFormRequest;

class StoreQuizQuestionRequest extends BaseApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'quiz_id' => ['required', 'exists:quizzes,id'],
            'question' => ['required', 'string'],
            'options' => ['required', 'array', 'min:4'],
            'correct_answer' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'quiz_id.required' => 'Please select a quiz.',
            'quiz_id.exists' => 'The selected quiz was not found.',
            'question.required' => 'Question text is required.',
            'options.required' => 'Answer options are required.',
            'options.array' => 'Options must be a list.',
            'options.min' => 'At least 4 answer options are required.',
            'correct_answer.required' => 'Correct answer is required.',
        ];
    }
}
