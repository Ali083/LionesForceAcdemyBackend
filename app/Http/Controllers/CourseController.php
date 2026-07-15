<?php

namespace App\Http\Controllers;

use App\Helpers\ImageUploadHelper;
use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Models\Course;
use App\Models\CourseBuy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Jobs\SendPushNotificationJob;

class CourseController extends Controller
{
    public function create(StoreCourseRequest $request){
        try {
            return DB::transaction(function () use ($request){
                $data=new Course();
                $data->title=$request->title;
                $data->description=$request->description;
                $data->author=$request->author;
                $data->price=$request->price;
                $data->is_paid=$request->is_paid;
                if($request->hasFile('thumbnail')){
                    $data->thumbnail=ImageUploadHelper::fileUpload($request->file('thumbnail'), Course::DIRECTORY);
                }
                $data->save();

                SendPushNotificationJob::dispatch(
                    $data->title,
                    "A new course {$data->title} has been added."
                );

                return apiResponse(true, 'Course created and notifications sent!', $data, 200);
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }

    public function update(UpdateCourseRequest $request, $id){
        try {
            return DB::transaction(function () use ($request, $id) {
                $data = Course::find($id);
                if (!$data) {
                    return apiNotFound('Course not found.');
                }
                $data->title = $request->title;
                $data->description = $request->description;
                $data->author = $request->author;
                $data->price = $request->price;
                $data->is_paid = $request->is_paid;
                if ($request->hasFile('thumbnail')) {
                    if ($data->thumbnail) {
                        $file = public_path($data->thumbnail);
                        if (file_exists($file)) {
                            unlink($file);
                        }
                    }
                    $data->thumbnail = ImageUploadHelper::fileUpload($request->file('thumbnail'), Course::DIRECTORY);
                }
                $data->save();
                return apiResponse(true, 'Course updated Successfully!', $data, 200);
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }

    public function delete($id){
        $data=Course::find($id);
        if (!$data) {
            return apiNotFound('Course not found.');
        }
        if ($data->thumbnail) {
            $file = public_path($data->thumbnail);
            if (file_exists($file)) {
                unlink($file);
            }
        }
        $data->delete();
        return apiResponse(true, 'Course deleted successfully!', null, 200);
    }

    public function getCourses(){
        $data=Course::all();
        return apiResponse(true,'Courses fetched!',$data,200);
    }

    public function getCourse($id){
        $data=Course::find($id);
        if (!$data) {
            return apiNotFound('Course not found.');
        }
        return apiResponse(true,'Course fetched!',$data,200);
    }

    public function getPaidCourses(){
        $data=Course::where('is_paid',1)->get();
        return apiResponse(true,'Paid courses fetched!',$data,200);
    }

    public function getFreeCourses(){
        $data=Course::Where('is_paid',0)->get();
        return apiResponse(true,'Free courses fetched!',$data,200);
    }

    public function show($id)
    {
        $data = Course::WithSyllabus($id);
        if (!$data) {
            return apiNotFound('Course not found.');
        }
        if ($data->is_paid == 1) {
            $check = CourseBuy::where("course_id", $id)->where("user_id", Auth::guard('user')->user()->id)->first();
            if(!empty($check)){
                if ($check['status'] == 1) {
                    $data['syllabusView'] = 'approved';
                } elseif ($check['status'] == 0 || $check['status'] == 2) {
                    $data['syllabusView'] = 'pending';
                } else{
                    $data['syllabusView'] = 'rejected';
                }
            }else{
                $data['syllabusView'] = 'buy';
            }
        }
        if ($data->is_paid == 0) {
            $data['syllabusView'] = 'free';
        }
        return apiResponse(true, 'Course fetched!', $data, 200);
    }
}
