<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Contracts\Support\ValidatedData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    public function login(Request $request){
        $validate=Validator::make($request->all(),[
            'email'=>'required|email|unique:users',
            'password'=>'required|min:6'
        ]);
        if($validate->fails()){
            return apiValidateResponse($validate);
        }
        try {
            return DB::transaction(function () use ($request){
                $user=Admin::where('email',$request->email)->first();
                if(!$user){
                    return apiNotFound('Invalid email');
                }
                if (!Hash::check($request->password, $user->password)) {
                    return apiNotFound('Invalid Password');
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
