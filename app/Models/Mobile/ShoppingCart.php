<?php

namespace App\Models\Mobile;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShoppingCart extends Model
{
    use HasUuids;

    protected $connection = 'pgsql';
    protected $table = 'app.shopping_cart';

    protected $fillable = [
        'id', // <-- ¡Esta es la línea clave!
        'restaurant_id',
        'branch_id',
        'data',
        'customer_id',
    ];
    protected $casts = [
        'products' => 'array',
    ];


    public function branch(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Mobile\Branch::class, 'branch_id', 'id');
    }
    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Mobile\Restaurant::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Customer::class, 'customer_id', 'id');
    }
}
