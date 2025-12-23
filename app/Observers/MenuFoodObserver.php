<?php

namespace App\Observers;

use App\Http\Controllers\SyncController;
use App\Models\MenuFood;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;

class MenuFoodObserver implements ShouldHandleEventsAfterCommit
{
    public SyncController $controller;
    public function __construct()
    {
        $this->controller = new SyncController();
    }

    /**
     * Handle the MenuFood "created" event.
     */
    public function created(MenuFood $menuFood): void
    {
        $menuFood->loadMissing('mains', 'salads', 'starters', 'drinks', 'desserts', 'tax', 'offer');
        $this->controller->syncMenu($menuFood);
    }

    /**
     * Handle the MenuFood "updated" event.
     * This also handles soft deletes.
     */
    public function updated(MenuFood $menuFood): void
    {
        $menuFood->loadMissing('mains', 'salads', 'starters', 'drinks', 'desserts', 'tax', 'offer');
        $this->controller->syncMenu($menuFood);
    }

    /**
     * Handle the MenuFood "deleted" event (hard delete).
     */
    public function deleted(MenuFood $menuFood): void
    {
        $this->controller->deleteMenu($menuFood->id);
    }

    /**
     * Handle the MenuFood "restored" event.
     */
    public function restored(MenuFood $menuFood): void
    {
        $this->controller->syncMenu($menuFood);
    }
}
