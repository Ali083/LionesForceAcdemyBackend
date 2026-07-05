<?php

namespace App\Http\Controllers;

use App\Http\Requests\Quiz\StoreQuizRequest;
use App\Http\Requests\Quiz\UpdateQuizRequest;
use App\Models\Quizze;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index(Request $request)
    {
        $perPage=$request->input('per_page',10);
        return apiResponse(true,'All quiz',Quizze::paginate($perPage),200);
    }

    public function store(StoreQuizRequest $request)
    {
        $quiz = Quizze::create($request->validated());
        return apiResponse(true,'Quiz created',$quiz,200);
    }

    public function show(Quizze $quiz)
    {
        return apiResponse(true,'Show quiz',$quiz,200);
    }

    public function update(UpdateQuizRequest $request, Quizze $quiz)
    {
        $quiz->update($request->validated());
        return apiResponse(true,'Quiz Updated', $quiz,200);
    }

    public function destroy(Quizze $quiz)
    {
        $quiz->delete();
        return apiResponse(true,'Quiz deleted',null,200);
    }
}
