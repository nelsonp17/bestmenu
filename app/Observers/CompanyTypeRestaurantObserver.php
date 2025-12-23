<?php

namespace App\Observers;

use App\Http\Controllers\SyncController;
use App\Models\CompanyTypeRestaurant;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;
use Illuminate\Support\Facades\Log;

class CompanyTypeRestaurantObserver implements ShouldHandleEventsAfterCommit
{
    public SyncController $controller;
    public function __construct()
    {
        $this->controller = new SyncController();
    }

    /**
     * Handle the CompanyTypeRestaurant "created" event.
     */
    public function created(CompanyTypeRestaurant $companyTypeRestaurant): void
    {
        $this->controller->syncCompanyTypeRestaurant($companyTypeRestaurant);
    }

    /**
     * Handle the CompanyTypeRestaurant "updated" event.
     */
    public function updated(CompanyTypeRestaurant $companyTypeRestaurant): void
    {
        $this->controller->syncCompanyTypeRestaurant($companyTypeRestaurant);
    }

    /**
     * Handle the CompanyTypeRestaurant "deleted" event.
     */
    public function deleted(CompanyTypeRestaurant $companyTypeRestaurant): void
    {
        $this->controller->deleteCompanyTypeRestaurant($companyTypeRestaurant->id);
    }
}
