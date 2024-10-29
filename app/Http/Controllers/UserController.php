<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use function Laravel\Prompts\password;

class UserController extends Controller
{
//    All Users
    public function index(){
        $users = User::all();
        return apiResponse(true,"All users",$users,200);
    }
    public function show($id){
        $user=User::find($id);
        if(!$user){
            return apiResponse("User not found");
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
                $data->save();
                return apiResponse(true,'Register Successfully',null,200);
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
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
                if(!Hash::check($request->password, $user->password)){
                    return apiResponse( false,'Invalid password',null,401);
                }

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
        $user->currentAccessToken()->delete();
        return apiResponse( true, "Logout Successfully",null, 200);
    }

//    pluck function
    public function get(Request $request)
    {
        $data=User::pluck('name');
        return apiResponse(true,'pluck data',$data,200);
    }
}
