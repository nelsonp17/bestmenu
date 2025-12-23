<?php

namespace App\Observers;

use App\Http\Controllers\SyncController;
use App\Models\DiningTable;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;

class DiningTableObserver implements ShouldHandleEventsAfterCommit
{
    public SyncController $controller;
    public function __construct()
    {
        $this->controller = new SyncController();
    }

    /**
     * Handle the DiningTable "created" event.
     */
    public function created(DiningTable $diningTable): void
    {
        $this->controller->syncDiningTable($diningTable);
    }

    /**
     * Handle the DiningTable "updated" event.
     */
    public function updated(DiningTable $diningTable): void
    {
        $this->controller->syncDiningTable($diningTable);
    }

    /**
     * Handle the DiningTable "deleted" event.
     */
    public function deleted(DiningTable $diningTable): void
    {
        $this->controller->deleteDiningTable($diningTable->id);
    }
}
