<?php

namespace App\Http\Controllers;

use App\Helpers\ImageUploadHelper;
use App\Models\Course;
use App\Models\CourseBuy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    //Create Courses
    public function create(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'title' => 'required|string|max:255|unique:courses',
            'description' => 'required|string|max:255',
            'price' => 'required',
            'thumbnail' => 'required|image|mimes:webp,jpeg,png,jpg,gif,svg|max:2048',
            'is_paid' => ['required', Rule::in([0, 1])],
        ]);
        if ($validate->fails()) {
            return apiValidateResponse($validate);
        }
        try {
            return DB::transaction(function () use ($request) {
                $data = new Course();
                $data->title = $request->title;
                $data->description = $request->description;
                $data->price = $request->price;
                $data->is_paid = $request->is_paid;
                if ($request->hasFile('thumbnail')) {
                    $file = $request->file('thumbnail');
                    $data->thumbnail = ImageUploadHelper::fileUpload($file, Course::DIRECTORY);
                    $data->save();
                    return apiResponse(true, 'Course created!', $data, 200);
                }
            });
        } catch (\Exception $e) {
            return apiExceptionResponse($e);
        }
    }

// Update course by admin using id
    public function update(Request $request, $id)
    {
        $validate = Validator::make($request->all(), [
            'title' => 'required|string|max:255|unique:courses,title,' . $id,
            'description' => 'required|string|max:255',
            'price' => 'required',
            'thumbnail' => 'nullable|image|mimes:webp,jpeg,png,jpg,gif,svg|max:2048',
            'is_paid' => ['required', Rule::in([0, 1])],
        ]);
        if ($validate->fails()) {
            return apiValidateResponse($validate);
        }
        try {
            return DB::transaction(function () use ($request, $id) {
                $data = Course::find($id);
                if (!$data) {
                    return apiNotFound('Course not found');
                }
                $data->title = $request->title;
                $data->description = $request->description;
                $data->price = $request->price;
                $data->is_paid = $request->is_paid;
                $thumbnail = '';
                if ($request->hasFile('thumbnail')) {
                    if ($data->thumbnail) {
                        $file = public_path($data->thumbnail);
                        if (file_exists($file)) {
                            unlink($file);
                        }
                        $file = $request->file('thumbnail');
                        $data->thumbnail = ImageUploadHelper::fileUpload($file, Course::DIRECTORY);
                    }
                }
                $data->save();
                return apiResponse(true, 'Course updated Successfully!', $data, 200);

            });
        } catch (\Exception $e) {
            return apiExceptionResponse($e);
        }
    }

    // delete course by admin using id
    public function delete($id)
    {
        $data = Course::find($id);
        if (!$data) {
            return apiNotFound('Course not found');
        }
        if ($data->thumbnail) {
            $file = public_path($data->thumbnail);
            if (file_exists($file)) {
                unlink($file);
            }
            $data->delete();
            return apiResponse(true, 'Course deleted successfully!', null, 200);
        }
    }

    //Get all course list
    public function getCourses()
    {
        $data = Course::all();
        return apiResponse(true, 'Courses fetched!', $data, 200);
    }

    //Get course by id
    public function getCourse($id)
    {
        $data = Course::find($id);
        if (!$data) {
            return apiNotFound('Course not found');
        }
        return apiResponse(true, 'Course fetched!', $data, 200);
    }

    //Get Paid courses
    public function getPaidCourses()
    {
        $data = Course::where('is_paid', 1)->get();
        return apiResponse(true, 'Paid courses fetched!', $data, 200);
    }

    //Get free course
    public function getFreeCourses()
    {
        $data = Course::Where('is_paid', 0)->get();
        return apiResponse(true, 'Free courses fetched!', $data, 200);
    }

    public function show($id)
    {
        $data = Course::WithSyllabus($id);
        $course = Course::find($id);
        if (!$data) {
            return apiNotFound('Course not found');
        }
        if ($data->is_paid == 1) {
            $check = CourseBuy::where("course_id", $id)->where("user_id", Auth::guard('user')->user()->id)->first();
            if ($check['status'] == 1) {
                $data['syllabusView'] = 'approved';
            } elseif ($check['status'] == 0 || $check['status'] == 2)
                $data['syllabusView'] = 'pending';
            else{
                $data['syllabusView'] = 'rejected';
            }
        }
        if ($data->is_paid == 0) {
            $data['syllabusView'] = 'free';
        }
        return apiResponse(true, 'Course fetched!', $data, 200);
    }

}
