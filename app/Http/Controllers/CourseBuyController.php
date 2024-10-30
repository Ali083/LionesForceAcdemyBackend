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

class CourseBuyController extends Controller
{
    public function index()
    {
        $data = CourseBuy::WithCourse()->with('user:id,name,city,phone,email')->get();
        return apiResponse(true,'All Course Buys', $data,200);
    }
    public function create(Request $request){
        $validate=Validator::make($request->all(),[
            'course_id'=>'required|exists:courses,id',
        ]);
        if($validate->fails()){
            return apiValidateResponse($validate);
        }
        try {
            return DB::transaction(function () use ($request) {
               $user_id=Auth::guard('user')->user()->id;
               $course=Course::find($request->course_id);
               $enrollment_id=rand(100000,999999);
               $data=new CourseBuy();
               $data->user_id=$user_id;
               $data->course_id=$request->course_id;
               $data->price=$course->price;
               $data->enrollment_id=$enrollment_id;
               $data->save();
               return apiResponse(true,'Thanks for Course Buy please provide the payment Proof.',$data,200);
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }
    public function statusUpdate(Request $request,$id){
        $validate=Validator::make($request->all(),[
            'status'=>['required',Rule::in([CourseBuy::ACCEPTED,CourseBuy::PENDING,CourseBuy::REJECTED])],
        ]);
        if($validate->fails()){
            return apiValidateResponse($validate);
        }
        try {
            return DB::transaction(function () use ($request,$id) {
                $data=CourseBuy::find($id);
                if(!$data){
                    return apiNotFound('Course Buy not found.');
                }
                $data->status=$request->status;
                $data->save();
                return apiResponse(true,'Course Buy status updated successfully.',$data,200);
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }
    public function uploadProof(Request $request,$id){
        $validate=Validator::make($request->all(),[
            'proof'=>'required|mimes:svg,png,jpg,jpeg,gif,webp|max:2048',
        ]);
        if($validate->fails()){
            return apiValidateResponse($validate);
        }
        try {
            return DB::transaction(function () use ($request,$id) {
                $data=CourseBuy::find($id);
                if(!$data){
                    return apiNotFound('Course Buy not found.');
                }
                if($request->hasFile('proof')){
                    if($data->proof){
                        $prevous_file = public_path($data->proof);
                        if (file_exists($prevous_file)) {
                            unlink($prevous_file);
                        }
                    }
                    $file = $request->file('proof');
                    $data->proof = ImageUploadHelper::fileUpload($file, CourseBuy::DIRECTORY);
                    $data->save();
                    return apiResponse(true,'Payment Proof successfully uploaded.',$data,200);
                }
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }
    public function coursebuyList(){
        $user_id=Auth::guard('user')->user()->id;
        $data=CourseBuy::WithCourse()->where('user_id',$user_id)->get();
        return apiResponse(true,'Course Buy list',$data,200);
    }
    public function getdetails(Request $request,$id){
        $data = CourseBuy::WithCourse()->with('user:id,name,city,phone,email')->where('id',$id)->get();
        return apiResponse(true,'Buy Course Details',$data,200);
    }
}
