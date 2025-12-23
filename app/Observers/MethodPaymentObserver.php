<?php

namespace App\Observers;

use App\Http\Controllers\SyncController;
use App\Models\Branch;
use App\Models\MethodPayment;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;

class MethodPaymentObserver implements ShouldHandleEventsAfterCommit
{
    public SyncController $controller;
    public function __construct()
    {
        $this->controller = new SyncController();
    }

    /**
     * Handle the MethodPayment "created" event.
     */
    public function created(MethodPayment $method): void
    {
        $this->controller->syncMethodPayment($method);
    }

    /**
     * Handle the MethodPayment "updated" event.
     */
    public function updated(MethodPayment $method): void
    {
        $this->controller->syncMethodPayment($method);
    }

    /**
     * Handle the MethodPayment "deleted" event.
     */
    public function deleted(MethodPayment $method): void
    {
        $this->controller->deleteMethodPayment($method->id);
    }
}
