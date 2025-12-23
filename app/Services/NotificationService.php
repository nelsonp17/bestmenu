<?php

namespace App\Services;

use App\Http\Controllers\SettingController;
use App\Http\Requests\NotificationRequest;
use App\Libraries\AppLibrary;
use Exception;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * @throws Exception
     */
    public function list()
    {
        try {
            return SettingController::all('notification');
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @param NotificationRequest $request
     * @return
     * @throws Exception
     */
    public function update(NotificationRequest $request)
    {
        try {
            AppLibrary::fcmDataBind($request);
            SettingController::setGroup('notification', $request->validated());
//            $this->envService->addData([
//                'FCM_SECRET_KEY' => $request->notification_fcm_secret_key
//            ]);
//            Artisan::call('optimize:clear');
            return $this->list();
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }
}
