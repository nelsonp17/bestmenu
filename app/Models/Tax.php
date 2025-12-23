<?php

namespace App\Models;

use App\Enums\Status;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tax extends Model
{
    use HasFactory, HasUuids;

    protected $table = "core.taxes";
    protected $connection = "core";
    protected $fillable = ['name', 'tax_rate', 'type', 'status'];

    // public function items(): \Illuminate\Database\Eloquent\Relations\HasMany
    // {
    //     return $this->hasMany(Item::class)->where(['status' => Status::ACTIVE]);
    // }
    // public function itemsAll(): \Illuminate\Database\Eloquent\Relations\HasMany
    // {
    //     return $this->hasMany(Item::class);
    // }
}
