<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductBranch extends Model
{
    use HasFactory, HasUuids;
    protected $table = 'product_branches';
    protected $fillable = ['branch_id', 'item', 'menu'];

    public $incrementing = false;
}
