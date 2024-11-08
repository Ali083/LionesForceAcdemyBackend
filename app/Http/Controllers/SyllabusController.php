<?php

namespace App\Http\Controllers;

use App\Helpers\ImageUploadHelper;
use App\Models\Syllabus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SyllabusController extends Controller
{
    //Add syllabus
    public function add(Request $request){
        $validate=Validator::make($request->all(),[
            'name'=>'required|string|max:255',
            'course_id'=>'required|integer|exists:courses,id',
            'file' => 'required|mimes:pdf,doc,docx,xls,xlsx',
            'thumbnail' => 'nullable|mimes:,svg,webp,jpg,jpeg,png|max:2048',
        ]);
        if($validate->fails()){
            return apiValidateResponse($validate);
        }
        try {
            return DB::transaction(function () use ($request) {
                $syllabus = new Syllabus();
                $syllabus->name = $request->name;
                $syllabus->course_id = $request->course_id;
                if ($request->hasFile('file')) {
                    $file = $request->file('file');
                    $syllabus->file = ImageUploadHelper::fileUpload($file, Syllabus::DIRECTORY);
                }
                if($request->hasFile('thumbnail')){
                    $file = $request->file('thumbnail');
                    $syllabus->thumbnail = ImageUploadHelper::fileUpload($file, Syllabus::THUMBNAIL_DIRECTORY);
                }
                $syllabus->save();
                return apiResponse(true, 'Syllabus added Successfully', $syllabus, 200);
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }
    // update syllabus
    public function update(Request $request,$id){
        $validate=Validator::make($request->all(),[
            'name'=>'required|string|max:255',
            'course_id'=>'required|integer|exists:courses,id',
            'file' => 'nullable|mimes:pdf,doc,docx,xls,xlsx',
            'thumbnail' => 'nullable|mimes:,svg,webp,jpg,jpeg,png|max:2048',
        ]);
        if($validate->fails()){
            return apiValidateResponse($validate);
        }
        try {
            return DB::transaction(function () use ($request, $id) {
                $syllabus = Syllabus::find($id);
                if (!$syllabus) {
                    return apiNotFound('Syllabus not found');
                }
                $syllabus->name = $request->name;
                $syllabus->course_id = $request->course_id;
                if ($request->hasFile('file')) {
                    if ($syllabus->file) {
                        $file = public_path($syllabus->file);
                        if (file_exists($file)) {
                            unlink($file);
                        }
                    }
                    $file = $request->file('file');
                    $syllabus->file = ImageUploadHelper::fileUpload($file, Syllabus::DIRECTORY);
                }
                if ($request->hasFile('thumbnail')) {
                    if ($syllabus->thumbnail) {
                        $file = public_path($syllabus->thumbnail);
                        if (file_exists($file)) {
                            unlink($file);
                        }
                    }
                    $file = $request->file('thumbnail');
                    $syllabus->thumbnail = ImageUploadHelper::fileUpload($file, Syllabus::THUMBNAIL_DIRECTORY);
                }
                $syllabus->save();
                return apiResponse(true, 'Syllabus added Successfully', $syllabus, 200);
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }
    //Delete syllabus
    public function delete($id){
        $data=Syllabus::find($id);
        if (!$data) {
            return apiNotFound('Syllabus not found');
        }
        if ($data->file) {
            $file = public_path($data->file);
            if (file_exists($file)) {
                unlink($file);
            }
            $data->delete();
            return apiResponse(true, 'Syllabus deleted successfully', null, 200);
        }
    }
    //Get Course syllabus
    public function getByCourse(Request $request,$id){
        $perPage=$request->input('per_page',10);
        $data=Syllabus::where('course_id',$id)->Paginate($perPage);
        if (!$data) {
            return apiNotFound('Syllabus not found');
        }
        return apiResponse(true, 'Syllabus of this course', $data, 200);
    }
}
