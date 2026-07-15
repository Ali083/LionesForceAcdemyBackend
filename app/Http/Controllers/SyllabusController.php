<?php

namespace App\Http\Controllers;

use App\Helpers\ImageUploadHelper;
use App\Http\Requests\Syllabus\StoreSyllabusRequest;
use App\Http\Requests\Syllabus\UpdateSyllabusRequest;
use App\Models\Syllabus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SyllabusController extends Controller
{
    public function add(StoreSyllabusRequest $request){
        try {
            return DB::transaction(function () use ($request) {
                $syllabus = new Syllabus();
                $syllabus->name = $request->name;
                $syllabus->course_id = $request->course_id;
                if ($request->hasFile('file')) {
                    $syllabus->file = ImageUploadHelper::fileUpload($request->file('file'), Syllabus::DIRECTORY);
                }
                if($request->hasFile('thumbnail')){
                    $syllabus->thumbnail = ImageUploadHelper::fileUpload($request->file('thumbnail'), Syllabus::THUMBNAIL_DIRECTORY);
                }
                $syllabus->save();
                return apiResponse(true, 'Syllabus added Successfully', $syllabus, 200);
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }

    public function update(UpdateSyllabusRequest $request, $id){
        try {
            return DB::transaction(function () use ($request, $id) {
                $syllabus = Syllabus::find($id);
                if (!$syllabus) {
                    return apiNotFound('Syllabus not found.');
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
                    $syllabus->file = ImageUploadHelper::fileUpload($request->file('file'), Syllabus::DIRECTORY);
                }
                if ($request->hasFile('thumbnail')) {
                    if ($syllabus->thumbnail) {
                        $file = public_path($syllabus->thumbnail);
                        if (file_exists($file)) {
                            unlink($file);
                        }
                    }
                    $syllabus->thumbnail = ImageUploadHelper::fileUpload($request->file('thumbnail'), Syllabus::THUMBNAIL_DIRECTORY);
                }
                $syllabus->save();
                return apiResponse(true, 'Syllabus updated Successfully', $syllabus, 200);
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }

    public function delete($id){
        $data=Syllabus::find($id);
        if (!$data) {
            return apiNotFound('Syllabus not found.');
        }
        if ($data->file) {
            $file = public_path($data->file);
            if (file_exists($file)) {
                unlink($file);
            }
        }
        if ($data->thumbnail) {
            $thumb = public_path($data->thumbnail);
            if (file_exists($thumb)) {
                unlink($thumb);
            }
        }
        $data->delete();
        return apiResponse(true, 'Syllabus deleted successfully', null, 200);
    }

    public function getByCourse(Request $request,$id){
        $perPage=$request->input('per_page',10);
        $data=Syllabus::where('course_id',$id)->Paginate($perPage);
        return apiResponse(true, 'Syllabus of this course', $data, 200);
    }
}
