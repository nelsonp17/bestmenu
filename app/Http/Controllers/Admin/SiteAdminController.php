<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\SiteAdminRequest;
use App\Http\Resources\SiteAdminResource;
use App\Models\Branch;
use App\Models\SiteAdmin;
use App\Services\SiteAdminService;
use Exception;

class SiteAdminController extends AdminController
{
    public SiteAdminService $siteService;

    public function __construct(SiteAdminService $siteService)
    {
        parent::__construct();
        $this->siteService = $siteService;
    }

    public function index(Branch $branch): SiteAdminResource | \Illuminate\Http\Response | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return new SiteAdminResource($this->siteService->list($branch));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function update(SiteAdminRequest $request, Branch $branch): SiteAdminResource | \Illuminate\Http\Response | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return new SiteAdminResource($this->siteService->update($request, $branch));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

}
