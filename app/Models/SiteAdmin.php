<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiteAdmin extends Model
{
    use HasFactory, HasUuids;

    protected $table = "site_admins";
    protected $fillable = [
        'config',
        'branch_id',
    ];
    protected $casts = [
        'config' => 'array',
        'branch_id' => 'string',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
