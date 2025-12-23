<?php

namespace App\Services;


use App\Http\Controllers\SettingController;
use App\Http\Requests\FiscalCompanyRequest;
use Exception;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class FiscalCompanyService
{

    /**
     * @throws Exception
     */
    public function list()
    {
        try {
            return SettingController::all('fiscal_company');
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function update(FiscalCompanyRequest $request)
    {
        try {
            SettingController::setGroup('fiscal_company', $request->validated());
            // $this->envService->addData(['APP_NAME' => $request->company_name]);
            Artisan::call('optimize:clear');
            return $this->list();
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }
}
