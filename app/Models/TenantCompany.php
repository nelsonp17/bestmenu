<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TenantCompany extends Model
{
    use HasUuids;
    protected $connection = 'pgsql';
    protected $table = 'core.tenant_companies';
    protected $fillable = [
        'tenant_id',
        'company_id',
        //'state',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(CoreCompany::class, 'company_id', 'id');
    }
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id', 'id');
    }
}
