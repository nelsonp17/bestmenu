<?php

namespace App\Jobs;

use App\Http\Controllers\Central\SubscriptionController;
use App\Models\Tenant;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class DailyProcessJob implements ShouldQueue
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
//        Log::info("Proceso diario ejecutado");
        // Hacemos un recorrido de todos los tenants
//        $tenants = Tenant::all();
//        foreach ($tenants as $tenant) {
            //$status = $tenant->status;

//            if($status != 'ACTIVE'){
//                SubscriptionController::$company = $tenant->tenancyCompany->company;
//                SubscriptionController::changeStatusStatic($status);
//            }
//            Log::info("Corriendo proceso para la compañía {$tenant->tenancyCompany->company->name}");
//            SubscriptionController::$company = $tenant->tenancyCompany->company;
//            SubscriptionController::onChangeStatusStatic($tenant->tenancyCompany->company->id);
//        }
    }
}
