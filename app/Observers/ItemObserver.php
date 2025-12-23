<?php

namespace App\Observers;

use App\Http\Controllers\SyncController;
use App\Models\Item;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;

class ItemObserver implements ShouldHandleEventsAfterCommit
{
    public SyncController $controller;
    public function __construct()
    {
        $this->controller = new SyncController();
    }

    /**
     * Handle the Item "created" event.
     */
    public function created(Item $item): void
    {
        $this->controller->syncItem($item);
    }

    /**
     * Handle the Item "updated" event.
     * This also handles soft deletes, as it's an update operation.
     */
    public function updated(Item $item): void
    {
        $this->controller->syncItem($item);
    }

    /**
     * Handle the Item "deleted" event.
     * This is for hard deletes (forceDelete).
     */
    public function deleted(Item $item): void
    {
        $this->controller->deleteItem($item->id);
    }

    /**
     * Handle the Item "restored" event.
     */
    public function restored(Item $item): void
    {
        $this->controller->syncItem($item);
    }
}
