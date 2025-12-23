<?php

namespace App\Jobs;

use App\Http\Controllers\Admin\ReserveController;
use App\Http\Controllers\Central\SubscriptionController;
use App\Models\Tenant;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ReserveExpiredJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info("Proceso diario ejecutado, verificando reservaciones expiradas");
        // Hacemos un recorrido de todos los tenants
        $tenants = Tenant::all();
        foreach ($tenants as $tenant) {
            $status = $tenant->status;

            $expired = (new ReserveController())->expireReservations();
        }
    }
}
