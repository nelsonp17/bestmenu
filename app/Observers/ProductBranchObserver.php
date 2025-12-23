<?php

namespace App\Observers;

use App\Http\Controllers\SyncController;
use App\Models\ProductBranch;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;

class ProductBranchObserver implements ShouldHandleEventsAfterCommit
{
    public SyncController $controller;
    public function __construct()
    {
        $this->controller = new SyncController();
    }

    /**
     * Handle the ProductBranch "created" event.
     */
    public function created(ProductBranch $productBranch): void
    {
        $this->controller->syncProductBranch( $productBranch);
    }

    /**
     * Handle the ProductBranch "updated" event.
     */
    public function updated(ProductBranch $productBranch): void
    {
        $this->controller->syncProductBranch($productBranch);
    }

    /**
     * Handle the ProductBranch "deleted" event.
     */
    public function deleted(ProductBranch $productBranch): void
    {
        $this->controller->deleteProductBranch($productBranch);
    }
}
