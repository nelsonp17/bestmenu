<?php

namespace App\Services;

use App\Http\Controllers\SettingController;
use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\NotificacionMailRequest;

class NotificacionMailService
{

    /**
     * @throws Exception
     */
    public function list()
    {
        try {
            return SettingController::all('notificacionMail');
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function update(NotificacionMailRequest $request)
    {
        try {
            SettingController::setGroup('notificacionMail', $request->validated());
            return $this->list();
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }
}
