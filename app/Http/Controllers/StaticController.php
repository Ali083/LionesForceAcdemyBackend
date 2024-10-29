<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;

class StaticController extends Controller
{
    public function index(){
        $user=User::count();
        $course=Course::count();
        return response()->json(['status'=>true,'message'=>'Statics','total_user'=>$user,'total_course'=>$course],200);
    }
}
