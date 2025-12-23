<?php

namespace App\Services;

use App\Http\Requests\SiteAdminRequest;
use App\Models\Branch;
use App\Models\DefaultAccess;
use App\Models\SiteAdmin;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SiteAdminService
{
    public array $dataDefault = [
        'branch_id' => 1,
        'config' => [
            "eat_at_table" => true,
            "local_pickup" => true,
            "reserve_table" => true,
            "pay_reservation" => false,
            "online_payment" => false,
            "change_language" => true,
            "reserve_deposit" => false,
            "deposit_amount" => null,
            "default_language" => 1,
            "default_branch" => 1,
            "default_currency" => 1,
            "visibility_in_mobile_app" => false,
        ],
    ];

    /**
     * @throws Exception
     */
    public function list(Branch $branch)
    {
        try {
            $siteAdmin = SiteAdmin::where("branch_id", $branch->id)->first();
            if (empty($siteAdmin)) {
                $this->dataDefault['branch_id'] = $branch->id;

                $defaultAccess = DefaultAccess::firstOrNew(['user_id' => Auth::id(), 'name' => 'branch_id']);

                $this->dataDefault['config']['default_branch'] = $defaultAccess->default_id; // Branch::first()->id
                $siteAdmin = SiteAdmin::create($this->dataDefault);
            }

            return $siteAdmin;
            // return Settings::group('site-admin')->all();
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    public function update(SiteAdminRequest $request, Branch $branch)
    {
        try {
            $siteAdmin = SiteAdmin::where("branch_id", $branch->id)->first();
            $data = ['config' => $request->validated()];


//            $defaultBranch = $data['config']['default_branch'];
//            $defaultAccess = DefaultAccess::firstOrNew(['user_id' => Auth::id(), 'name' => 'branch_id']);
//            $defaultAccess->default_id = $defaultBranch;
//            $defaultAccess->save();

            $siteAdmin->update($data);
            //Settings::group('site-admin')->set($request->validated());

            return $siteAdmin;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

}
