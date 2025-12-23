<?php

namespace App\Jobs;

use App\Models\Tenant;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class DeleteTenantJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public string $tenantId;
    public function __construct(string $tenantId)
    {
        $this->tenantId = $tenantId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Lógica para eliminar el tenant
        $tenant = Tenant::find($this->tenantId);
        if ($tenant == null){ return; }
        $tenant->tenancyCompany->company->delete(); // eliminamos la compañía
        $tenant->delete = true;
        $tenant->update();

        // $tenant->domaines->delete(); // eliminamos los dominios


    }
}
