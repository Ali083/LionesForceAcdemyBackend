<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\AdminLoginRequest;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function login(AdminLoginRequest $request){
        try {
            return DB::transaction(function () use ($request){
                $user=Admin::where('email',$request->email)->first();
                if(!$user){
                    return apiResponse(false, 'Invalid email', null, 401);
                }
                if (!Hash::check($request->password, $user->password)) {
                    return apiResponse(false, 'Invalid password', null, 401);
                }
                $user['token']=$user->createToken('admin', [], now()->addDays(7))->plainTextToken;
                return apiResponse(true,'Login Successful',$user,200);
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }
    public function logout(Request $request){
        $user=Auth::guard('admin')->user();
        $user->currentAccessToken()->delete();
        return apiResponse(true,'Logout Successful',null,200);
    }
}
