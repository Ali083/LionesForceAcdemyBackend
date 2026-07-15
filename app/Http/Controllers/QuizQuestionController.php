<?php

namespace App\Http\Controllers;

use App\Http\Requests\Quiz\StoreQuizQuestionRequest;
use App\Http\Requests\Quiz\UpdateQuizQuestionRequest;
use App\Models\Questions;
use Illuminate\Http\Request;

class QuizQuestionController extends Controller
{
    public function index(Request $request)
    {
        $perPage=$request->input('per_page', 10);
        return apiResponse(true,'Quiz Questions',Questions::paginate($perPage),200);
    }

    public function store(StoreQuizQuestionRequest $request)
    {
        $validated = $request->validated();

        try {
            $question = Questions::create([
                'quiz_id' => $validated['quiz_id'],
                'question' => $validated['question'],
                'options' => json_encode($validated['options']),
                'correct_answer' => $validated['correct_answer'],
            ]);

            return apiResponse(true, 'Quiz question created', $question, 201);
        } catch (\Exception $e) {
            return apiExceptionResponse($e);
        }
    }

    public function show(Questions $quizQuestion)
    {
        return apiResponse(true,'Quiz Question display', $quizQuestion,200);
    }

    public function update(UpdateQuizQuestionRequest $request, $id)
    {
        $question = Questions::find($id);
        if (!$question) {
            return apiNotFound('Quiz question not found.');
        }

        $validated = $request->validated();

        try {
            if (isset($validated['quiz_id'])) {
                $question->quiz_id = $validated['quiz_id'];
            }
            if (isset($validated['question'])) {
                $question->question = $validated['question'];
            }
            if (isset($validated['options'])) {
                $question->options = json_encode($validated['options']);
            }
            if (isset($validated['correct_answer'])) {
                $question->correct_answer = $validated['correct_answer'];
            }

            $question->save();

            return apiResponse(true, 'Quiz question updated successfully', $question, 200);
        } catch (\Exception $e) {
            return apiExceptionResponse($e);
        }
    }

    public function destroy(Questions $quizQuestion)
    {
        $quizQuestion->delete();
        return apiResponse(true,'Question deleted',null,200);
    }
}
