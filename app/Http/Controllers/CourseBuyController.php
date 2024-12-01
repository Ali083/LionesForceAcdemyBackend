<?php

namespace App\Http\Controllers;

use App\Helpers\ImageUploadHelper;
use App\Models\Course;
use App\Models\CourseBuy;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CourseBuyController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $perPage = $request->input('per_page', 10);
        $data = CourseBuy::with(['course', 'user:id,name,city,phone,email'])
            ->when($search, function ($query, $search) {
                $query->whereHas('user', function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                })->orWhereHas('course', function ($query) use ($search) {
                        $query->where('title', 'like', "%{$search}%"); // Replace 'title' with the correct column name for the course name
                    });
            })->whereNotNull('proof')->whereNotNull('trx_id')->orderBy('created_at','desc')->paginate($perPage);
        return apiResponse(true, 'All Course Buys', $data, 200);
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
               $check=CourseBuy::where('course_id',$request->course_id)->where('user_id',$user_id)->first();
               if ($check) {
                   return apiResponse(false,'User already buy this course',null,200);
               }
               $course=Course::find($request->course_id);
               $data=new CourseBuy();
               $data->user_id=$user_id;
               $data->course_id=$request->course_id;
               $data->price=$course->price;
               $data->save();
               $notification=new Notification();
               $notification->couser_id=$request->course_id;
               $notification->user_id=$user_id;
               $notification->title='Enrollment In New Course';
               $notification->body='Your Enrollment In New Course is Successfully Created. Please proceed next to complete payment.';
               $notification->save();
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
                if($request->status==CourseBuy::ACCEPTED){
                    if($data->proof == null && $data->trx_id == null){
                        return apiResponse(true,'Course Buy not Accepted',$data,200);
                    }
                    $data->status=$request->status;
                    $data->save();
                    return apiResponse(true,'Course Buy Accepted',$data,200);
                }
                if($request->status==CourseBuy::PENDING){
                    $data->status=$request->status;
                    $data->save();
                    return apiResponse(true,'Course Buy Pending',$data,200);
                }
                if($request->status==CourseBuy::REJECTED){
                    $data->status=$request->status;
                    $data->save();
                    return apiResponse(true,'Course Buy Rejected',$data,200);
                }

            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }

    public function uploadProof(Request $request,$id){
        $validate=Validator::make($request->all(),[
            'proof'=>'required|mimes:svg,png,jpg,jpeg,gif,webp|max:2048',
            'trx_id'=>'required',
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
                    $data->trx_id=$request->trx_id;
                    $data->save();
                    return apiResponse(true,'Payment Proof successfully uploaded.',$data,200);
                }
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }

    //user
    public function coursebuyList(){
        $user_id=Auth::guard('user')->user()->id;
        $data=CourseBuy::WithCourse()->where('user_id',$user_id)->whereNull('proof')->whereNull('trx_id')->get();
        return apiResponse(true,'Course Buy list',$data,200);
    }
    public function buydetails(){
        $user_id=Auth::guard('user')->user()->id;
        $data=CourseBuy::WithCourse()->where('user_id',$user_id)->whereNotNull('proof')->whereNotNull('trx_id')->get();
        return apiResponse(true,'Course Buy list',$data,200);
    }
    public function getdetails(Request $request,$id){
        $course=CourseBuy::find($id);
        if(!$course){
            return apiNotFound('Course Buy not found.');
        }
        $data=CourseBuy::WithUserCourse()->where('id',$id)->get();
        return apiResponse(true,' Buy course Details',$data,200);
    }

    public function enrollUser(Request $request){
        $validate=Validator::make($request->all(),[
            'course_id'=>'required|exists:courses,id',
            'email'=>'required|exists:users,email',
        ]);
        if($validate->fails()){
            return apiValidateResponse($validate);
        }
        try {
            return DB::transaction(function () use ($request) {
                $user=User::where('email',$request->email)->first();
                $user_id=$user->id;
                $check=CourseBuy::where('course_id',$request->course_id)->where('user_id',$user_id)->first();
                if ($check) {
                    return apiResponse(false,'User already enrolled in this course',null,200);
                }
                $course=Course::find($request->course_id);
                if(!$course){
                    return apiNotFound('Course not found.');
                }
                $data=new CourseBuy();
                $data->user_id=$user_id;
                $data->course_id=$request->course_id;
                $data->price=$course->price;
                $data->status=CourseBuy::ACCEPTED;
                $data->save();
                return apiResponse(true,'User Enrolled Successfully.',$data,200);
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }

    public function getUserByCourse(Request $request, $id)
    {
        $perPage = $request->input('per_page', 10);
        $search = $request->input('search', '');
        $data = CourseBuy::select('id', 'user_id', 'course_id')
            ->with(['user:id,name,email,phone' ])
            ->where('course_id', $id)
            ->when($search, function ($query, $search) {
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%$search%")
                        ->orWhere('email', 'like', "%$search%");
                });
            })->paginate($perPage);
        return apiResponse(true,'User By Course Enrolled List',$data,200
        );
    }

    public function getNotifications(Request $request){
        $user_id=Auth::guard('user')->user()->id;
        $data=Notification::where('user_id',$user_id)->get();
        if(!$data){
            return apiNotFound('Notifications not found.');
        }
        return apiResponse(true,'Notifications',$data,200);
    }

}
