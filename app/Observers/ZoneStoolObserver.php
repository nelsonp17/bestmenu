<?php

namespace App\Observers;

use App\Http\Controllers\SyncController;
use App\Models\ZoneStool;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;
use Illuminate\Support\Facades\Log;

class ZoneStoolObserver implements ShouldHandleEventsAfterCommit
{
    public SyncController $controller;
    public function __construct()
    {
        $this->controller = new SyncController();
    }

    /**
     * Handle the ZoneStool "created" event.
     */
    public function created(ZoneStool $zoneStool): void
    {
            Log::info("created entro...");
        $this->controller->syncZoneStool($zoneStool);
    }

    /**
     * Handle the ZoneStool "updated" event.
     * This also handles soft deletes.
     */
    public function updated(ZoneStool $zoneStool): void
    {
        $zone= \App\Models\Mobile\ZoneStool::where('id', $zoneStool->id)->withTrashed()->first();
        if ($zone) {
            // 2. Si existe y está eliminada, restáurala
            if ($zone->trashed()) {
                $zone->restore();
            }
            return;
        }
        $this->controller->syncZoneStool($zoneStool);
    }

    /**
     * Handle the ZoneStool "deleted" event (hard delete).
     */
    public function deleted(ZoneStool $zoneStool): void
    {
            Log::info("deleted entro...");
        $this->controller->deleteZoneStool($zoneStool->id);
    }

    public function restore(ZoneStool $zoneStool): void
    {
        $zone= \App\Models\Mobile\ZoneStool::where('id', $zoneStool->id)->withTrashed()->first();
        if ($zone) {
            Log::info("restore entro...");
            // 2. Si existe y está eliminada, restáurala
            if ($zone->trashed()) {
                $zone->restore();
            }

        }
    }
}
