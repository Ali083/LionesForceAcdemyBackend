<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\SyllabusController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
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
Route::middleware(['auth:user', 'checkAuthType:user'])->group(function () {
    Route::get('/logout',[UserController::class,'logout']);
    Route::get('/free/courses',[CourseController::class,'getFreeCourses']);
    Route::get('/paid/courses',[CourseController::class,'getPaidCourses']);
    Route::get('/by_course/{id}',[SyllabusController::class,'getByCourse']);
});
Route::get('/pluck',[UserController::class,'get']);
// test its working
// Admin Routes
Route::post('admin/login',[AdminController::class,'login']);
Route::middleware(['auth:admin', 'checkAuthType:admin'])->group(function () {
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

});
