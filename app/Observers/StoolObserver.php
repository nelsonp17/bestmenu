<?php

namespace App\Observers;

use App\Http\Controllers\SyncController;
use App\Models\Stool;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;

class StoolObserver implements ShouldHandleEventsAfterCommit
{
    public SyncController $controller;
    public function __construct()
    {
        $this->controller = new SyncController();
    }

    /**
     * Handle the Stool "created" event.
     */
    public function created(Stool $stool): void
    {
        $this->controller->syncStool($stool);
    }

    /**
     * Handle the Stool "updated" event.
     * This also handles soft deletes.
     */
    public function updated(Stool $stool): void
    {
        $this->controller->syncStool($stool);
    }

    /**
     * Handle the Stool "deleted" event (hard delete).
     */
    public function deleted(Stool $stool): void
    {
        $this->controller->deleteStool($stool->id);
    }

    /**
     * Handle the Stool "restored" event.
     */
    public function restored(Stool $stool): void
    {
        $this->controller->syncStool($stool);
    }
}
