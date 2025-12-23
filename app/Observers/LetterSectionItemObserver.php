<?php

namespace App\Observers;

use App\Http\Controllers\SyncController;
use App\Models\LetterSectionItem;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;

class LetterSectionItemObserver implements ShouldHandleEventsAfterCommit
{
    public SyncController $controller;
    public function __construct()
    {
        $this->controller = new SyncController();
    }

    /**
     * Handle the LetterSectionItem "created" event.
     */
//    public function created(LetterSectionItem $letterSection): void
//    {
//        $this->controller->syncLetterSectionItem($letterSection);
//    }

    /**
     * Handle the LetterSectionItem "updated" event.
     * This also handles soft deletes.
     */
    public function updated(LetterSectionItem $letterSection): void
    {
        $this->controller->syncLetterSectionItem($letterSection);
    }

    /**
     * Handle the LetterSectionItem "deleted" event (hard delete).
     */
    public function deleted(LetterSectionItem $letterSection): void
    {
        $this->controller->deleteLetterSectionItem($letterSection->id);
    }

    /**
     * Handle the LetterSectionItem "restored" event.
     */
    public function restored(LetterSectionItem $letterSection): void
    {
        $this->controller->syncLetterSectionItem($letterSection);
    }
}
