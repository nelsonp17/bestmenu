<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Stancl\Tenancy\Database\Concerns\MaintenanceMode;
use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;

class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasDatabase, HasDomains, HasUuids;
    use MaintenanceMode;

    public $table = 'tenants';
    public $connection = "pgsql";

    public $appends = ["sitio"];

    public function getSitioAttribute()
    {
        return $this->domains->first()->domain ?? null;
    }


    public function tenancyCompany(): BelongsTo
    {
        return $this->belongsTo(TenantCompany::class, 'id', 'tenant_id');
    }

}
