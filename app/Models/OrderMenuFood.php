<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderMenuFood extends Model
{
    use HasFactory, HasUuids;

    protected $table = "order_menu_foods";
    protected $fillable = [
        'order_id',
        'branch_id',
        'menu_food_id',
        'quantity',
        'discount',
        'tax_name',
        'tax_rate',
        'tax_type',
        'tax_amount',
        'price',
        'menu_food_variations',
        'menu_food_extras',
        'menu_food_variation_total',
        'menu_food_extra_total',
        'total_price',
        'instruction',
        'creator_type',
        'creator_id',
        'editor_type',
        'editor_id',
        'created_at',
        'updated_at'
    ];
    protected $casts = [
        'id'                   => 'string',
        'order_id'             => 'string',
        'branch_id'            => 'string',
        'menu_food_id'         => 'string',
        'quantity'             => 'integer',
        'discount'             => 'float',
        'tax_name'             => 'string',
        'tax_rate'             => 'string',
        'tax_type'             => 'integer',
        'tax_amount'           => 'float',
        'price'                => 'float',
        'menu_food_variations'      => 'string',
        'menu_food_extras'          => 'string',
        'menu_food_variation_total' => 'float',
        'menu_food_extra_total'     => 'float',
        'total_price'          => 'float',
        'instruction'          => 'string',
        'creator_type'         => 'string',
        'creator_id'           => 'integer',
        'editor_type'          => 'string',
        'editor_id'            => 'integer',
        'created_at'           => 'datetime',
        'updated_at'           => 'datetime'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'id');
    }
    public function orderMenuFood()
    {
        return $this->belongsTo(MenuFood::class, 'menu_food_id', 'id')->withTrashed();
    }
}
