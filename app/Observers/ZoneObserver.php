<?php

namespace App\Observers;

use App\Http\Controllers\SyncController;
use App\Models\Zone;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;

class ZoneObserver implements ShouldHandleEventsAfterCommit
{
    public SyncController $controller;
    public function __construct()
    {
        $this->controller = new SyncController();
    }

    /**
     * Handle the Zone "created" event.
     */
    public function created(Zone $zone): void
    {
        $this->controller->syncZone($zone);
    }

    /**
     * Handle the Zone "updated" event.
     */
    public function updated(Zone $zone): void
    {
        $zone= \App\Models\Mobile\Zone::where('id', $zone->id)->withTrashed()->first();
        if ($zone) {
            // 2. Si existe y está eliminada, restáurala
            if ($zone->trashed()) {
                $zone->restore();
            }
            return;
        }
        $this->controller->syncZone($zone);
    }

    /**
     * Handle the Zone "deleted" event.
     */
    public function deleted(Zone $zone): void
    {
        $this->controller->deleteZone($zone->id);
    }

    public function restore(Zone $zone): void
    {
        $zone = \App\Models\Mobile\Zone::where('id', $zone->id)->withTrashed()->first();
        if ($zone) {
            // 2. Si existe y está eliminada, restáurala
            if ($zone->trashed()) {
                $zone->restore();
            }

        }
    }
}
