<?php

namespace App\Models\Mobile;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TableStatuses extends Model
{
    use HasUuids;

    protected $connection = 'pgsql';
    protected $table = 'app.table_statuses';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'dining_table_id',
        'stool_id',
        'status',
        'is_reserved',
        'is_reserve_cancelled',
        'is_combined',
        'last_order_id',
        'last_status_change',
    ];

    public function diningTable(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Mobile\DiningTable::class);
    }

    public function stool(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Mobile\Stool::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Mobile\Order::class, 'last_order_id', 'id');
    }




}
