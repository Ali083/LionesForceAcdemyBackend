<?php

namespace App\Http\Controllers;

use App\Mail\EmailVerification;
use App\Mail\ForgotPasswordEmail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;


use function Laravel\Prompts\password;

class UserController extends Controller
{
    public function index(Request $request){
        $search = $request->query('search');
        $perPage=$request->input('per_page',10);
        if ($search) {
            // Search users by name (case-insensitive)
            $users = User::when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('city','like',"%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            })->orderBy('created_at', 'desc')->paginate($perPage);
        } else {

            $users = User::orderBy('created_at', 'desc')->paginate($perPage);
        }

        return apiResponse(true,"All users",$users,200);
    }
    public function show($id){
        $user=User::find($id);
        if(!$user){
            return apiNotFound("User not found");
        }
        return apiResponse(true,"User Found",$user,200);
    }
    public function register(Request $request){
        $validate=Validator::make($request->all(),[
            'full_name'=>'required|string',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:6',
            'city'=>'required|string',
            'phone'=>'required',
            'device_id'=>'required'
        ]);
        if($validate->fails()){
            return apiValidateResponse($validate);
        }
        try {
            return DB::transaction(function () use($request){

                $data=new User();
                $data->name=$request->full_name;
                $data->email=$request->email;
                $data->city=$request->city;
                $data->phone=$request->phone;
                $data->password=Hash::make($request->password);
                $data->device_id=$request->device_id;
                $data->save();

//                $link= url('email/verify/' . $data->email );
//                $send=Mail::to($data->email)->send(new EmailVerification($link));
//                if(!$send){
//                    return apiResponse(false,"Something went wrong",null,400);
//                }
                return apiResponse(true,'Register Successfully',null,200);
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }
//email verify
    public function emailverify(Request $request, $email)
    {
        // Find the user by email
        $user = User::where('email', $email)->first();

        // Check if user exists
        if (!$user) {
            return redirect()->route('verification.status')->with('error', 'User not found.');
        }

        // Check if the email is already verified
        if ($user->email_verified_at) {
            return redirect()->route('verification.status')->with('error', 'Email already verified.');
        }

        // Verify the email
        $user->email_verified_at = now();
        $user->save();

        return redirect()->route('verification.status')->with('success', 'Email verified successfully.');
    }

//    login function
    public function login(Request $request)
    {
        $validate=Validator::make($request->all(),[
            'email'=>'required|email',
            'password'=>'required|min:6',
        ]);
        if($validate->fails()){
            return apiValidateResponse($validate);
        }
        try {
            return DB::transaction(function () use ($request){
                $user=User::where('email',$request->email)->first();
                if(!$user){
                    return apiResponse( false,'Invalid email',null,401);
                }
//                if (!$user->email_verified_at) {
//                    $link= url('email/verify/' . $user->email );
//                    $send=Mail::to($user->email)->send(new EmailVerification($link));
//                    if(!$send){
//                        return apiResponse(false,"Something went wrong",null,400);
//                    }
//                    return apiResponse( false,'Email not verified. Please verify your email?',null,401);
//                }
                if(!Hash::check($request->password, $user->password)){
                    return apiResponse( false,'Invalid password',null,401);
                }
                $deviceId = $request->header('Device-ID'); // or however you get it from client
                if ($user->device_id && $user->device_id !== $deviceId) {
                    return response()->json(['status' => false, 'error' => 'This account is already logged in on another device.'], 403);
                }

                // Update or set the device_id for this session
                $user->device_id = $deviceId;
                $user->save();

                $user['token'] = $user->createToken('user', [], now()->addDays(7))->plainTextToken;

                return apiResponse(true,'Login Successful',$user,200);

            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }
//    logout function

    public function logout(Request $request)
    {
        $user = Auth::guard('user')->user();
        $data=User::find($user->id);
        $data->device_id = null;  // Clear device ID on logout
        $data->save();
        $user->currentAccessToken()->delete();
        return apiResponse( true, "Logout Successfully",null, 200);
    }

//    pluck function
    public function get(Request $request)
    {
        $data=User::pluck('name');
        return apiResponse(true,'pluck data',$data,200);
    }
    public function destroyMultiple(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'ids' => 'required|array',
            'ids.*' => 'exists:users,id', // Ensure each ID exists in the users table
        ]);

        if ($validator->fails()) {
            return apiValidateResponse($validator);
        }

        // Delete the users
        User::destroy($request->ids);

        return apiResponse(true,'Users deleted successfully.',null,200);
    }
    public function forgotPassword(Request $request){
        $validate=Validator::make($request->all(),[
            'email'=>'required|email|exists:users,email',
        ]);
        if($validate->fails()){
            return apiValidateResponse($validate);
        }
        try{
            return DB::transaction( function() use($request){

                $user=User::where('email',$request->email)->first();
                $otp= rand(100000,999999);
                $user->otp=$otp;
                $user->otp_expires_at = now()->addMinutes(2);
                $user->save();
                $data=Mail::to($request->email)->send(new ForgotPasswordEmail($otp));
                if(!$data){
                    return apiResponse(false,'Email not sent',null,400);
                }
                return apiResponse(true,'Please visit your email for OTP',null,200);
            });
        }catch(\Exception $e){
            return apiExceptionResponse($e);
        }
    }
    //OTP verify
    public function checkOtp(Request $request)
    {
        // Validate the request input
        $validate = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|string',
        ]);
        if ($validate->fails()) {
            return apiValidateResponse($validate);
        }
        try {
            return Db::transaction(function() use($request){
                // Find the user by email
                $user = User::where('email', $request->email)->first();
                // Check if the entered OTP matches the stored OTP
                if ($user->otp !== $request->otp) {
                    return apiResponse(false, 'Invalid OTP.', null, 400);
                }
                // Check if the OTP has expired
                if ($user->otp_expires_at < now()) {
                    // OTP has expired
                    $user->otp = null; // Clear the OTP
                    $user->otp_expires_at = null; // Clear the expiration time
                    $user->save();
                    return apiResponse(false, 'OTP has expired. Please request a new one.', null, 400);
                }
                $user->otp = null; // Clear the OTP after successful verification
                $user->otp_expires_at = null; // Clear the expiration time
                $user->save();

                return apiResponse(true, 'OTP verified successfully. You can now reset your password.', null, 200);
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }
//Reset password
    public function resetPassword(Request $request){
        $validate=Validator::make($request->all(),[
            'email'=>'required|email|exists:users,email',
            'password'=>'required|min:6|confirmed',
        ]);
        if($validate->fails()){
            return apiValidateResponse($validate);
        }
        try {
            return DB::transaction(function () use ($request){
                $user=User::where('email',$request->email)->first();
                if(!$user){
                    return apiNotFound('User not found');
                }
                $user->password=Hash::make($request->password);
                $user->save();
                return apiResponse(true,'Password reset successfully.',null,200);
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }

}
