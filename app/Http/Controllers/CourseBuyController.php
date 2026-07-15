<?php

namespace App\Http\Controllers;

use App\Helpers\ImageUploadHelper;
use App\Http\Requests\CourseBuy\EnrollUserRequest;
use App\Http\Requests\CourseBuy\StoreCourseBuyRequest;
use App\Http\Requests\CourseBuy\UpdateCourseBuyStatusRequest;
use App\Http\Requests\CourseBuy\UploadPaymentProofRequest;
use App\Models\Course;
use App\Models\CourseBuy;
use App\Models\User;
use App\Services\PushNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CourseBuyController extends Controller
{
    public function __construct(private PushNotificationService $pushNotifications)
    {
    }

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
                        $query->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%");
                    });
            })->orderBy('created_at','desc')->paginate($perPage);
        return apiResponse(true, 'All Course Buys', $data, 200);
    }

    public function create(StoreCourseBuyRequest $request){
        try {
            return DB::transaction(function () use ($request) {
               $user = Auth::guard('user')->user();
               $user_id = $user->id;
               $check=CourseBuy::where('course_id',$request->course_id)->where('user_id',$user_id)->first();
               if ($check) {
                   return apiResponse(false, 'You have already purchased this course.', null, 409);
               }
               $course=Course::find($request->course_id);
               $data=new CourseBuy();
               $data->user_id=$user_id;
               $data->course_id=$request->course_id;
               $data->price=$course->price;
               $data->save();

               $this->pushNotifications->sendToUser(
                   $user,
                   'Course Purchase Submitted',
                   "Your request to purchase {$course->title} has been submitted successfully."
               );

               return apiResponse(true,'Thanks for Course Buy please provide the payment Proof.',$data,200);
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }

    public function statusUpdate(UpdateCourseBuyStatusRequest $request, $id){
        try {
            return DB::transaction(function () use ($request,$id) {
                $data=CourseBuy::find($id);
                if(!$data){
                    return apiNotFound('Course purchase request not found.');
                }
                $message = 'Course purchase request updated';
                if($request->status==CourseBuy::ACCEPTED){
                    $data->status=$request->status;
                    $data->save();
                     $message='Course purchase request Accepted';
                }
                if($request->status==CourseBuy::PENDING){
                    $data->status=$request->status;
                    $data->save();
                     $message='Course purchase request status updated to Pending';
                }
                if($request->status==CourseBuy::REJECTED){
                    $data->status=$request->status;
                    $data->save();
                    $message='Course purchase request Rejected';
                }
                $user=User::where('id',$data->user_id)->first();
                $course=Course::where('id',$data->course_id)->first();

                if ($user && $course) {
                    $this->pushNotifications->sendToUser(
                        $user,
                        $message,
                        "{$course->title} — {$message}"
                    );
                }

                return apiResponse(true,$message,$data,200);
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }

    public function uploadProof(UploadPaymentProofRequest $request, $id){
        try {
            return DB::transaction(function () use ($request,$id) {
                $data=CourseBuy::find($id);
                if(!$data){
                    return apiNotFound('Course purchase not found.');
                }
                if($request->hasFile('proof')){
                    if($data->proof){
                        $prevous_file = public_path($data->proof);
                        if (file_exists($prevous_file)) {
                            unlink($prevous_file);
                        }
                    }
                    $data->proof = ImageUploadHelper::fileUpload($request->file('proof'), CourseBuy::DIRECTORY);
                    $data->trx_id=$request->trx_id;
                    $data->save();
                    return apiResponse(true,'Payment Proof successfully uploaded.',$data,200);
                }

                return apiResponse(false, 'Payment proof file is required.', null, 422);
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

    public function buydetails(){
        $user_id=Auth::guard('user')->user()->id;
        $data=CourseBuy::WithCourse()->where('user_id',$user_id)->whereNotNull('proof')->whereNotNull('trx_id')->get();
        return apiResponse(true,'Course Buy list',$data,200);
    }

    public function getdetails(Request $request,$id){
        $course=CourseBuy::find($id);
        if(!$course){
            return apiNotFound('Course purchase not found.');
        }
        $data=CourseBuy::WithUserCourse()->where('id',$id)->get();
        return apiResponse(true,' Buy course Details',$data,200);
    }

    public function enrollUser(EnrollUserRequest $request){
        try {
            return DB::transaction(function () use ($request) {
                $user=User::where('email',$request->email)->first();
                $user_id=$user->id;
                $check=CourseBuy::where('course_id',$request->course_id)->where('user_id',$user_id)->first();
                if ($check) {
                    return apiResponse(false, 'User is already enrolled in this course.', null, 409);
                }
                $course=Course::find($request->course_id);
                if(!$course){
                    return apiNotFound('Course not found.');
                }
                $data=new CourseBuy();
                $data->user_id=$user_id;
                $data->course_id=$request->course_id;
                $data->price=$course->price;
                $data->status = CourseBuy::ACCEPTED;
                $data->save();

                $this->pushNotifications->sendToUser(
                    $user,
                    $course->title,
                    "You have been enrolled in {$course->title}."
                );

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
        return apiResponse(true,'User By Course Enrolled List',$data,200);
    }
}
