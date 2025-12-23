<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class ResponsibleContact extends Model
{
    use HasUuids;
    protected $fillable = ["name", "email", "phone", "tenant_id"];
    protected $casts = [
        "tenant_id" => "string",
        "name" => "string",
        "email" => "string",
        "phone" => "string"
    ];

    public function tenant(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Tenant::class, "tenant_id");
    }
}
