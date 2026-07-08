<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuizQuestionController;
use App\Http\Controllers\SyllabusController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StaticController;
use App\Http\Controllers\BanerController;
use App\Http\Controllers\CourseBuyController;
use App\Http\Controllers\NotificationController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/register',[UserController::class,'register']);
Route::post('/login',[UserController::class,'login']);
Route::post('/password/forgot',[UserController::class,'forgotPassword'])->middleware('throttle:5,1');
Route::get('/email/verify/{email}',[UserController::class,'emailverify']);
Route::post('/otp/verify',[UserController::class,'checkOtp'])->middleware('throttle:5,1');
Route::post('/password/reset',[UserController::class,'resetPassword']);
Route::middleware(['auth:user', 'checkAuthType:user'])->group(function () {
    Route::get('/logout',[UserController::class,'logout']);
    Route::get('/user/profile',[UserController::class,'profile']);
    Route::get('/free/courses',[CourseController::class,'getFreeCourses']);
    Route::get('/paid/courses',[CourseController::class,'getPaidCourses']);
    Route::get('/by_course/{id}',[SyllabusController::class,'getByCourse']);
    Route::get('/view/course/{id}',[CourseController::class,'show']);
    Route::get('/user/banner/all',[BanerController::class,'index']);
    Route::post('/course/buy',[CourseBuyController::class,'create']);
    Route::get('/course_buy/list',[CourseBuyController::class,'coursebuyList']);
    Route::get('/paid/list/',[CourseBuyController::class,'buydetails']);
    Route::put('/payment_proof/upload/{id}',[CourseBuyController::class,'uploadProof']);
    Route::get('/user/notifications',[NotificationController::class,'getNotifications']);
    Route::get('/user/promo/notifications',[NotificationController::class,'getpromoNotifications']);
    Route::post('/user/notification/read',[NotificationController::class,'readNotifications']);
    Route::put('/user/notification/read',[NotificationController::class,'readNotifications']);
    Route::delete('/user/notification/delete/{id}',[NotificationController::class,'deleteNotifications']);
    Route::delete('user/clear/notification',[NotificationController::class,'clearAllNotifications']);
    Route::get('/user/notification/count',[NotificationController::class,'countNotifications']);
});
Route::post('/admin/login',[AdminController::class,'login']);
Route::middleware(['auth:admin', 'checkAuthType:admin'])->group(function () {
   Route::get('/pluck',[UserController::class,'get']);
   Route::get('/admin/logout',[AdminController::class,'logout']);
   Route::post('/course/create',[CourseController::class,'create']);
   Route::put('/course/update/{id}',[CourseController::class,'update']);
   Route::delete('/course/delete/{id}',[CourseController::class,'delete']);
   Route::get('/course/all',[CourseController::class,'getCourses']);
   Route::get('/course/{id}',[CourseController::class,'getCourse']);
   Route::post('/syllabus/create',[SyllabusController::class,'add']);
   Route::get('/syllabus/by_course/{id}',[SyllabusController::class,'getByCourse']);
   Route::put('/syllabus/update/{id}',[SyllabusController::class,'update']);
   Route::delete('/syllabus/delete/{id}',[SyllabusController::class,'delete']);
   Route::get('/statics',[StaticController::class,'index']);
   Route::post('/banner/create',[BanerController::class,'store']);
   Route::put('/banner/update/{id}',[BanerController::class,'update']);
   Route::delete('/banner/delete/{id}',[BanerController::class,'destroy']);
   Route::get('/banner/all',[BanerController::class,'index']);
   Route::get('/banner/{id}',[BanerController::class,'show']);
   Route::get('/all_users',[UserController::class,'index']);
   Route::get('/user/{id}',[UserController::class,'show']);
   Route::post('/admin/register/user',[UserController::class,'adminRegisterUser']);
     Route::post('/admin/update/user/{id}',[UserController::class,'adminUpdateUser']);
   Route::delete('/delete/users',[UserController::class,'destroyMultiple']);
   Route::get('/coursebuy/list',[CourseBuyController::class,'index']);
   Route::put('/coursebuy/status_update/{id}',[CourseBuyController::class,'statusUpdate']);
   Route::get('/coursebuy/details/{id}',[CourseBuyController::class,'getdetails']);
   Route::post('/admin/enrolluser',[CourseBuyController::class,'enrollUser']);
    Route::get('/admin/paidcourse/list',[CourseController::class,'getPaidCourses']);
    Route::get('/admin/user/list/bycourse/{id}',[CourseBuyController::class,'getUserByCourse']);

    Route::apiResource('assignments', AssignmentController::class);

// CRUD routes for Quizzes
    Route::apiResource('quizzes', QuizController::class);

// CRUD routes for Quiz Questions
    Route::apiResource('quiz-questions', QuizQuestionController::class);

});
