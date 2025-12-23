<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemAttribute extends Model
{
    use HasFactory, HasUuids;

    protected $table = "item_attributes";
    protected $fillable = ['name', 'status', 'branch_id'];
    protected $casts = [
        'id'     => 'string',
        'name'   => 'string',
        'status' => 'integer',
        'branch_id' => 'string',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
