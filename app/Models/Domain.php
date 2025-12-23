<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Stancl\Tenancy\Database\Models\Domain as BaseDomain;

class Domain extends BaseDomain
{
    use HasFactory, HasUuids;

    protected $casts = [
        'id' => 'string',
        'tenant_id' => 'string',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
