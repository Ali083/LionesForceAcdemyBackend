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
            })
                ->paginate($perPage);
        } else {

            $users = User::paginate($perPage);
        }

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
            'device_id'=>'required'
        ]);
        if($validate->fails()){
            return apiValidateResponse($validate);
        }
        try {
            return DB::transaction(function () use($request){
                $deviceId = Str::uuid();
                $data=new User();
                $data->name=$request->full_name;
                $data->email=$request->email;
                $data->city=$request->city;
                $data->phone=$request->phone;
                $data->password=Hash::make($request->password);
                $data->device_id=$request->device_id;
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
                $deviceId = $request->header('Device-ID'); // or however you get it from client
                if ( $user->device_id !== $deviceId) {
                    return response()->json(['status'=>false,'error' => 'Another device is already logged in'], 403);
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
}
