<?php

namespace App\Observers;

use App\Http\Controllers\SyncController;
use App\Models\SiteAdmin;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;

class SiteAdminObserver implements ShouldHandleEventsAfterCommit
{
    public SyncController $controller;
    public function __construct()
    {
        $this->controller = new SyncController();
    }

    /**
     * Handle the SiteAdmin "created" event.
     */
    public function created(SiteAdmin $siteAdmin): void
    {
        $this->controller->syncSiteAdmin($siteAdmin);
    }

    /**
     * Handle the SiteAdmin "updated" event.
     */
    public function updated(SiteAdmin $siteAdmin): void
    {
        $this->controller->syncSiteAdmin($siteAdmin);
    }

    /**
     * Handle the SiteAdmin "deleted" event.
     */
    public function deleted(SiteAdmin $siteAdmin): void
    {
        // We need the branch_id to delete the corresponding record in the mobile DB.
//        $url = route('api.sync.site-admin.delete', ['branchId' => $siteAdmin->branch_id]);
        $this->controller->deleteSiteAdmin($siteAdmin->id);
    }
}
