<?php

namespace App\Observers;

use App\Http\Controllers\SyncController;
use App\Models\Branch;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;

class BranchObserver implements ShouldHandleEventsAfterCommit
{
    public SyncController $controller;
    public function __construct()
    {
        $this->controller = new SyncController();
    }

    /**
     * Handle the Branch "created" event.
     */
    public function created(Branch $branch): void
    {
        $this->controller->syncBranch($branch);
    }

    /**
     * Handle the Branch "updated" event.
     */
    public function updated(Branch $branch): void
    {
        $this->controller->syncBranch($branch);
    }

    /**
     * Handle the Branch "deleted" event.
     */
    public function deleted(Branch $branch): void
    {
        $this->controller->deleteBranch($branch->id);
    }
}
