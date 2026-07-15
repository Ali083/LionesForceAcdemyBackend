<?php

namespace App\Http\Controllers;

use App\Helpers\ImageUploadHelper;
use App\Http\Requests\Banner\StoreBannerRequest;
use App\Http\Requests\Banner\UpdateBannerRequest;
use App\Models\Banner;
use App\Models\CustomNotification;
use App\Services\PushNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BanerController extends Controller
{
    public function __construct(private PushNotificationService $pushNotifications)
    {
    }

    public function index(Request $request){
        $banners= Banner::all();
        return apiResponse(true,'All banner',$banners,200);
    }

    public function show(Request $request, $id){
        $banner=Banner::find($id);
        if(!$banner){
            return apiNotFound('Banner not found.');
        }
        return apiResponse(true,'Banner found',$banner,200);
    }

    public function store(StoreBannerRequest $request){
        try {
            return DB::transaction( function() use($request){
                $directory='storage/banner/';
                $data=new Banner();
                if ($request->hasFile('banner')) {
                    $data->banner = ImageUploadHelper::fileUpload($request->file('banner'), $directory);
                    $data->save();
                }

                $this->pushNotifications->broadcast(
                    'New Banner',
                    'A new banner has been added.',
                    [
                        'banner_id' => $data->id,
                        'type' => CustomNotification::PUBLIC,
                    ]
                );

                return apiResponse(true,'Banner created',$data,200);
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }

    public function update(UpdateBannerRequest $request, $id){
        try {
            return DB::transaction(function() use ($request,$id){
                $banner=Banner::find($id);
                $directory='storage/banner/';
                if(!$banner){
                    return apiNotFound('Banner not found.');
                }
                if($request->hasFile('banner')){
                    if($banner->banner){
                        $file=public_path($banner->banner);
                        if (file_exists($file)) {
                            unlink($file);
                        }
                    }
                    $banner->banner = ImageUploadHelper::fileUpload($request->file('banner'), $directory);
                    $banner->save();
                }
                return apiResponse(true,'Banner updated successfully',$banner,200);
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }

    public function destroy($id){
        $banner=Banner::find($id);
        if(!$banner){
            return apiNotFound('Banner not found.');
        }
        if($banner->banner){
            $file=public_path($banner->banner);
            if (file_exists($file)) {
                unlink($file);
            }
        }
        CustomNotification::where('banner_id',$id)->delete();
        $banner->delete();
        return apiResponse(true,'Banner deleted successfully',null,200);
    }
}
