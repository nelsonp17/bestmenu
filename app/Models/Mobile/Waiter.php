<?php

namespace App\Models\Mobile;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Waiter extends Model
{
    use HasUuids;

    protected $connection = 'pgsql';
    protected $table = 'app.waiters_tables';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'restaurant_id',
        'branch_id',
        'dining_table_id',
        'stool_id',
        'employee_id',
    ];


    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }
    public function branch(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Mobile\Branch::class);
    }

    public function diningTable(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Mobile\DiningTable::class);
    }

    public function stool(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Mobile\Stool::class);
    }

}
