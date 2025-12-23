<?php

namespace App\Models\Mobile;

use App\Models\UserCustomer;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasUuids;

    protected $connection = 'pgsql';
    protected $table = 'app.orders';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'restaurant_id',
        'branch_id',
        'customer_id',
        'serial',
        'waiter_id',
        'assigned_group_uuid',
        'reserve_id',
        'order_datetime',
        'status',
        'type_order',
        'subtotal',
        'tax_amount',
        'total',
        'customer_notes',
        'products',
        'requests',
        'data',
    ];


    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }
    public function branch(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Mobile\Branch::class);
    }
    public function customer(): BelongsTo
    {
        return $this->belongsTo(UserCustomer::class);
    }

    public function reserve(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Mobile\Reserve::class);
    }

    public function waiter(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Mobile\Waiter::class);
    }




}
