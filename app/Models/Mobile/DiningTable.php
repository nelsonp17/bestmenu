<?php

namespace App\Models\Mobile;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class DiningTable extends Model
{
    use SoftDeletes, HasUuids;

    protected $connection = 'pgsql';
    protected $table = 'app.dining_tables';

    protected $fillable = [
        'id', // <-- ¡Esta es la línea clave!
        'restaurant_id',
        'dining_table_id',
        'zone_id',
        'status',
        'description',
        'table_number',
        'maximum_capacity',
        'minimum_capacity',
        'join',
    ];

    public $appends = ["is_free", "table_state"];

    public function getIsFreeAttribute()
    {
        $status = $this->statuses()->first();
        if (!$status) {
            return true;
        }

        return $status == 'free';
    }

    public function getTableStateAttribute()
    {
        $status = $this->statuses()->first();
        if (!$status) {
            return 'free';
        }
        return $status;
    }

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Mobile\Restaurant::class);
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Mobile\Zone::class, 'zone_id', 'id');
    }

    public function scopeByBranchId(Builder $query, string $branchId): Builder
    {
        return $query->whereHas('zone.branch', function ($query) use ($branchId) {
            $query->where('id', $branchId);
        });
    }

    // **CORRECCIÓN CLAVE:** Clave foránea correcta en la tabla TableStatuses
    public function statuses(): HasOne
    {
        return $this->hasOne(\App\Models\Mobile\TableStatuses::class, 'dining_table_id', 'id');
    }

    public function order(): HasOne
    {
        return $this->hasOne(\App\Models\Mobile\Order::class);
    }

    public function waiter(): HasOne
    {
        return $this->hasOne(\App\Models\Mobile\Waiter::class);
    }

    public function reserve(): HasOne
    {
        return $this->hasOne(\App\Models\Mobile\Reserve::class);
    }

    public function combinations(): HasMany
    {
        return $this->hasMany(\App\Models\Mobile\TableCombination::class, 'id', 'dining_table_id');
    }
}
