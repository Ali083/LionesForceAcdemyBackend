<?php

namespace App\Http\Controllers;
use App\Http\Requests\Notification\ReadNotificationRequest;
use App\Models\CustomNotification;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function getNotifications(Request $request){
        $user_id=Auth::guard('user')->user()->id;
        $data= CustomNotification::where('user_id',$user_id)->where('is_deleted',CustomNotification::NOT_DELETED)->latest('created_at')->get();
        if(!$data){
            return apiNotFound('Notifications not found.');
        }
        return apiResponse(true,'Notifications',$data,200);
    }
    public function countNotifications(Request $request){
        $user_id=Auth::guard('user')->user()->id;
        $user_data= CustomNotification::where('user_id',$user_id)->where('is_deleted',CustomNotification::NOT_DELETED)->where('is_read',CustomNotification::UNREAD)->count();
        $promo_data= CustomNotification::where('type', CustomNotification::PUBLIC)
            ->whereNull('user_id')
            ->where('is_deleted', CustomNotification::NOT_DELETED)
            ->where('is_read', CustomNotification::UNREAD)
            ->count();
        $data=['user_notification'=>$user_data,'promo_notification'=>$promo_data];
        if(!$data){
            return apiNotFound('Notifications not found.');
        }
        return apiResponse(true,'Notifications count',$data,200);
    }
    public function getpromoNotifications(Request $request){
        $data= CustomNotification::where('type', CustomNotification::PUBLIC)->whereNull('user_id')->latest('created_at')->get();
        if(!$data){
            return apiNotFound('Notifications not found.');
        }
        return apiResponse(true,'Notifications',$data,200);
    }
    public function readNotifications(ReadNotificationRequest $request){
        try {
            return DB::transaction(function () use ($request) {
               $user_id=Auth::guard('user')->user()->id;
               $data=CustomNotification::where('user_id',$user_id)->where('id',$request->id)->first();
               if(is_null($data)){
                   return apiNotFound('Notification not found.');
               }
               if($data && $data->is_read == CustomNotification::READ){
                   return apiResponse(false,'Notification is already marked as read.',null,200);
               }
               $data->is_read = CustomNotification::READ;
               $data->save();
               return apiResponse(true,'Notification is marked as read.',$data,200);
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }
    public function deleteNotifications(Request $request ,$id){
        try {
            return DB::transaction(function () use ($request ,$id) {
                $user_id=Auth::guard('user')->user()->id;
                $data=CustomNotification::where('user_id',$user_id)->where('id',$id)->first();
                if(is_null($data)){
                    return apiNotFound('Notification not found.');
                }
                if($data->is_deleted == CustomNotification::DELETED){
                    return apiResponse(false,'Notification is already deleted.',null,200);
                }
                $data->is_deleted = CustomNotification::DELETED;
                $data->save();
                return apiResponse(true,'Notification deleted successfully.',$data,200);
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }

    public function clearAllNotifications(Request $request){
        try {
            return DB::transaction(function () use ($request) {
                $user_id=Auth::guard('user')->user()->id;
                $deletedRows=CustomNotification::where('user_id',$user_id)->delete();
                if($deletedRows>0){
                    return apiResponse(true,'All notifications deleted successfully.',null,200);
                }else{
                    return apiResponse(false,'No notifications found to delete.',null,200);
                }
            });
        }catch (\Exception $e){
            return apiExceptionResponse($e);
        }
    }
}

