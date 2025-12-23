<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ItemExtra extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $table = "item_extras";
    protected $fillable = ['item_id', 'name', 'status', 'price'];
    protected $casts = [
        'id'      => 'string',
        'item_id' => 'string',
        'name'    => 'string',
        'status'  => 'integer',
        'price'   => 'float',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id', 'id');
    }
}
