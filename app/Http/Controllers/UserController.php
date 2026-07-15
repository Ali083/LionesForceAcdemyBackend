<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\AdminRegisterUserRequest;
use App\Http\Requests\Admin\AdminUpdateUserRequest;
use App\Http\Requests\Admin\DeleteUsersRequest;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\VerifyOtpRequest;
use App\Mail\ForgotPasswordEmail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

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
            return apiNotFound('User not found.');
        }
        return apiResponse(true,"User Found",$user,200);
    }
    public function register(RegisterRequest $request){
        try {
            return DB::transaction(function () use($request){
                $deviceId = $request->header('Device-ID')
                    ?? $request->header('X-Device-ID')
                    ?? $request->input('device_id')
                    ?? sha1(($request->ip() ?? 'unknown-ip') . '|' . ($request->userAgent() ?? 'unknown-agent'));

                $data=new User();
                $data->name=$request->full_name;
                $data->email=$request->email;
                $data->city=$request->city;
                $data->phone=$request->phone;
                $data->password=Hash::make($request->password);
                $data->device_id=$deviceId;
                if ($request->filled('device_token')) {
                    $data->device_token = $request->device_token;
                }
                $data->save();

                return apiResponse(true,'Register Successfully',null,200);
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }
//email verify
    public function emailverify(Request $request, $email)
    {
        $user = User::where('email', $email)->first();

        if (!$user) {
            return apiNotFound('User not found.');
        }

        if ($user->email_verified_at) {
            return apiResponse(false, 'Email already verified.', null, 400);
        }

        $user->email_verified_at = now();
        $user->save();

        return apiResponse(true, 'Email verified successfully.', null, 200);
    }

//    login function
    public function login(LoginRequest $request)
    {
        try {
            return DB::transaction(function () use ($request){
                $user=User::where('email',$request->email)->first();
                if(!$user){
                    return apiResponse( false,'Invalid email',null,401);
                }
                if ($user->is_blocked) {
                    return apiResponse(false, 'Account blocked due to unauthorized activity.', null, 403);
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

                $deviceId = $request->header('Device-ID')
                    ?? $request->header('X-Device-ID')
                    ?? $request->input('device_id')
                    ?? sha1(($request->ip() ?? 'unknown-ip') . '|' . ($request->userAgent() ?? 'unknown-agent'));

                // Allow seamless device switch: revoke old sessions and move login to current device.
                if ($user->device_id && $user->device_id !== $deviceId) {
                    $user->tokens()->delete();
                }

                $user->device_id = $deviceId;
                if ($request->filled('device_token')) {
                    $user->device_token = $request->device_token;
                }
                $user->save();

                $expirationMinutes = config('sanctum.expiration');
                $expiresAt = $expirationMinutes ? now()->addMinutes((int) $expirationMinutes) : null;
                $user['token'] = $user->createToken('user', ['*'], $expiresAt)->plainTextToken;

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
    public function destroyMultiple(DeleteUsersRequest $request)
    {
        User::destroy($request->ids);

        return apiResponse(true,'Users deleted successfully.',null,200);
    }
    public function forgotPassword(ForgotPasswordRequest $request){
        try{
            return DB::transaction(function () use ($request) {
                $user = User::where('email', $request->email)->first();
                $otp = (string) rand(100000, 999999);
                $user->otp = Hash::make($otp);
                $user->otp_expires_at = now()->addMinutes(2);
                $user->password_reset_verified_at = null;
                $user->save();

                try {
                    Mail::to($request->email)->send(new ForgotPasswordEmail($otp));
                } catch (TransportExceptionInterface $e) {
                    report($e);

                    return apiResponse(
                        false,
                        'Unable to send OTP email right now. Please try again in a few minutes.',
                        null,
                        503
                    );
                }

                return apiResponse(true, 'Please visit your email for OTP', null, 200);
            });
        }catch(\Exception $e){
            return apiExceptionResponse($e);
        }
    }
    //OTP verify
    public function checkOtp(VerifyOtpRequest $request)
    {
        try {
            return DB::transaction(function() use($request){
                // Find the user by email
                $user = User::where('email', $request->email)->first();
                // Check if the entered OTP matches the stored OTP
                if (! Hash::check($request->otp, $user->otp)) {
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
                $user->otp = null;
                $user->otp_expires_at = null;
                $user->password_reset_verified_at = now();
                $user->save();

                return apiResponse(true, 'OTP verified successfully. You can now reset your password.', null, 200);
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }
//Reset password
    public function resetPassword(ResetPasswordRequest $request){
        try {
            return DB::transaction(function () use ($request){
                $user = User::where('email', $request->email)->first();
                if (!$user) {
                    return apiNotFound('User not found.');
                }

                if (!$user->password_reset_verified_at || $user->password_reset_verified_at->lt(now()->subMinutes(10))) {
                    return apiResponse(false, 'OTP verification required before resetting password.', null, 403);
                }

                $user->password = Hash::make($request->password);
                $user->password_reset_verified_at = null;
                $user->save();
                return apiResponse(true,'Password reset successfully.',null,200);
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }


    
   public function adminRegisterUser(AdminRegisterUserRequest $request){
        try {
            return DB::transaction(function () use($request){

                $data=new User();
                $data->name=$request->full_name;
                $data->email=$request->email;
                $data->city=$request->city;
                $data->phone=$request->phone;
                $data->password=Hash::make($request->password);

                $data->save();
                return apiResponse(true, 'User registered successfully.', $data, 200);
            });
            }catch(\Exception $e){
                return apiExceptionResponse($e);
            }
  }

     public function profile(Request $request)
    {
        $user = Auth::guard('user')->user();

        return apiResponse(true, 'User profile', $user, 200);
    }

   public function adminUpdateUser(AdminUpdateUserRequest $request, $id) {
    try {
        return DB::transaction(function () use ($request, $id) {
            $user = User::find($id);

            if (!$user) {
                return apiNotFound('User not found.');
            }
            $user->name = $request->full_name;
            $user->email = $request->email;
            $user->city = $request->city;
            $user->phone = $request->phone;
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }
            $user->save();
            return apiResponse(true, 'User updated successfully.', $user, 200);
        });
    } catch (\Exception $e) {
        return apiExceptionResponse($e);
    }
}

}
