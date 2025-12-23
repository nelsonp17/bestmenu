<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TenantUser;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TenantNotificationController extends Controller
{

    public function index()
    {
        try {
            try {
                //obtenemos el id del usuario actual
                $id = Auth::id();
                $notifications = TenantUser::find($id)->notifications()->wherePivotNull('deleted_at')->get();
                $notifications->each(function ($notification) {
                    $notification->read = is_null($notification->pivot->read_date) ? false : true;
                });


                return response(['status' => true, 'data' => $notifications], 200);
            } catch (Exception $exception) {
                Log::info($exception->getMessage());
                throw new Exception($exception->getMessage(), 422);
            }


        } catch (Exception $exception) {
            Log::error($exception->getMessage());
            return response(['status' => false, 'message' => 'Failed to retrieve notifications.'], 500);
        }
    }

    public function delete($notification_id)
    {
        try {
            //borra la notificacion en la tabla de notification_user, como tiene soft delete, la notificacion no le va a aparecer mas y se borra logicamente, mas los valores quedan
            try {
                if($notification_id == 'all' || !$notification_id){
                    $user = TenantUser::find(Auth::id());

                    $notifications = $user->notifications()->wherePivotNotNull('read_date')->get();

                    // Iterate through the notifications and soft delete them
                    foreach ($notifications as $notification) {
                        $user->notifications()->updateExistingPivot($notification->id, [
                            'deleted_at' => now() // Set the deleted_at timestamp
                        ]);
                    }

                }else{

                    TenantUser::find(Auth::id())->notifications()->updateExistingPivot($notification_id,[
                        'deleted_at'=>now()
                    ]);
                }
            } catch (Exception $exception) {
                Log::info($exception->getMessage());
                DB::rollBack();
                throw new Exception($exception->getMessage(), 400);
            }

            return response(['status' => true, 'message' => 'The notification has been deleted successfully.'], 200);
        } catch (Exception $exception) {
            Log::error($exception->getMessage());
            return response(['status' => false, 'message' => $exception->getMessage()], 500);
        }
    }

    public function setAsRead($notification_id)
    {
        try {
            try {
                $user = TenantUser::find(Auth::id());
                $notification = $user->notifications()->wherePivot('notification_id',$notification_id)->first();

                $res = null;
                if ($notification) {
                    // Access the pivot data
                    $pivotData = $notification->pivot;

                    // Si la fecha de leido es null, se guarda
                    if (is_null($pivotData->read_date)) {
                        // Update the pivot table if the condition is met
                        $user->notifications()->updateExistingPivot($notification_id, [
                            'read_date' => now()
                        ]);

                        return response()->json(['status' => true, 'message' => 'Notification marked as read.']);
                    } else {
                        //si la notificacion ya fue leida antes, se guarda como NO leida
                        $user->notifications()->updateExistingPivot($notification_id, [
                            'read_date' => null
                        ]);
                        $res = 'Notification marked as unread.';
                    }
                } else {
                    $res = 'Notification not found.';
                }

                // TenantUser::find(Auth::id())->notifications()->wherePivot($notification_id,[
                //     'read_date' => now()
                // ]);

                return response(['status' => true, 'message' => 'The notification updated correctly.','res'=>$res], 200);

            } catch (Exception $exception) {
                Log::info($exception->getMessage());
                DB::rollBack();
                throw new Exception($exception->getMessage(), 400);
            }

        } catch (Exception $exception) {
            Log::error($exception->getMessage());
            return response(['status' => false, 'message' => $exception->getMessage()], 500);
        }
    }
}
