<?php

namespace App\Observers;

use App\Http\Controllers\SyncController;
use App\Models\LetterSection;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;

class LetterSectionObserver implements ShouldHandleEventsAfterCommit
{
    public SyncController $controller;
    public function __construct()
    {
        $this->controller = new SyncController();
    }

    /**
     * Handle the LetterSection "created" event.
     */
    public function created(LetterSection $letterSection): void
    {
        $this->controller->syncLetterSection($letterSection);
    }

    /**
     * Handle the LetterSection "updated" event.
     * This also handles soft deletes.
     */
    public function updated(LetterSection $letterSection): void
    {
        $this->controller->syncLetterSection($letterSection);
    }

    /**
     * Handle the LetterSection "deleted" event (hard delete).
     */
    public function deleted(LetterSection $letterSection): void
    {
        $this->controller->deleteLetterSection($letterSection->id);
    }

    /**
     * Handle the LetterSection "restored" event.
     */
    public function restored(LetterSection $letterSection): void
    {
        $this->controller->syncLetterSection($letterSection);
    }
}
