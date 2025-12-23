<?php

namespace App\Observers;

use App\Http\Controllers\SyncController;
use App\Models\Offer;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;

class OfferObserver implements ShouldHandleEventsAfterCommit
{
    public SyncController $controller;
    public function __construct()
    {
        $this->controller = new SyncController();
    }

    /**
     * Handle the Offer "created" event.
     */
    public function created(Offer $offer): void
    {
        $this->controller->syncOffer($offer);
    }

    /**
     * Handle the Offer "updated" event.
     * This also handles soft deletes.
     */
    public function updated(Offer $offer): void
    {
        $this->controller->syncOffer($offer);
    }

    /**
     * Handle the Offer "deleted" event (hard delete).
     */
    public function deleted(Offer $offer): void
    {
        $this->controller->deleteOffer($offer->id);
    }

    /**
     * Handle the Offer "restored" event.
     */
    public function restored(Offer $offer): void
    {
        $this->controller->syncOffer($offer);
    }
}
