<?php

namespace App\Models\Mobile;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TableCombination extends Model
{
    use HasUuids;

    protected $connection = 'pgsql';
    protected $table = 'app.table_combinations';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'dining_table_id',
        'stool_id',
        'group_uuid',
        'is_main_table',
    ];

    public function diningTable(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Mobile\DiningTable::class);
    }

    public function stool(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Mobile\Stool::class);
    }

}
