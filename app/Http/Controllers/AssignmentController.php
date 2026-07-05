<?php

namespace App\Http\Controllers;

use App\Http\Requests\Assignment\StoreAssignmentRequest;
use App\Http\Requests\Assignment\UpdateAssignmentRequest;
use App\Models\Assignment;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        $perPage=$request->input('per_page', 10);
        return apiResponse(true,'Assignments',Assignment::paginate($perPage),200);
    }

    public function store(StoreAssignmentRequest $request)
    {
        try {
            $assignment = Assignment::create($request->validated());
            return apiResponse(true, 'Assignment created successfully', $assignment, 200);
        } catch (\Exception $e) {
            return apiExceptionResponse($e);
        }
    }

    public function show(Assignment $assignment)
    {
        return apiResponse(true,'Assignment details',$assignment,200);
    }

    public function update(UpdateAssignmentRequest $request, Assignment $assignment)
    {
        $assignment->update($request->validated());
        return apiResponse(true,'Assignment updated',$assignment,200);
    }

    public function destroy(Assignment $assignment)
    {
        $assignment->delete();
        return apiResponse(true,'Assignment deleted',null,200);
    }
}
