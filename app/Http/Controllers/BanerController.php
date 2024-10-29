<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BanerController extends Controller
{
    public function index(Request $request){
        $banners= Banner::all();
        return apiResponse(true,'All banner',$banners,200);
    }
    public function show(Request $request, $id){
        $banner=Banner::find($id);
        if(!$banner){
            return apiNotFound('Banner not found');
        }
        return apiResponse(true,'Banner found',$banner,200);
    }
    public function store(Request $request){
        $validate=Validator::make($request->all(),[
            'banner'=>'required|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        if($validate->fails()){
            return apiValidateResponse($validate);
        }
        try {
            return DB::transaction( function() use($request){
                $directory='storage/banner/';
                $data=new Banner();
                if ($request->hasFile('banner')) {
                    $fileName=time().'.'.$request->file('banner')->getClientOriginalExtension();
                    $request->file('banner')->move(public_path($directory), $fileName);
                    $data->banner=$directory.$fileName;
                    $data->save();
                }
        $data->save();
        return apiResponse(true,'Banner created',$data,200);
        });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }
    public function update(Request $request, $id){
        $validate=Validator::make($request->all(),[
            'banner'=>'required|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        if($validate->fails()){
            return apiValidateResponse($validate);
        }
        try {

            return DB::transaction(function() use ($request,$id){
                $banner=Banner::find($id);
                $directory='storage/banner/';
                if(!$banner){
                    return apiNotFound('Banner not found');
                }
                if($request->hasFile('banner')){
                    if($banner->banner){
                        $file=public_path($banner->banner);
                        if (file_exists($file)) {
                            unlink($file);
                        }
                        $fileName=time().'.'.$request->file('banner')->getClientOriginalExtension();
                        $request->file('banner')->move(public_path($directory), $fileName);
                        $banner->banner=$directory.$fileName;
                        $banner->save();
                        return apiResponse(true,'Banner updated successfully',$banner,200);
                    }
                }
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }
    public function destroy($id){
        $banner=Banner::find($id);
        if(!$banner){
            return apiNotFound('Banner not found');
        }
        if($banner->banner){
            $file=public_path($banner->banner);
            if (file_exists($file)) {
                unlink($file);
            }
            $banner->delete();
            return apiResponse(true,'Banner deleted successfully',null,200);
        }
    }
}
