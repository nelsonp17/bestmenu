<?php

namespace App\Models\Mobile;

use App\Models\UserCustomer;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ReserveGroup extends Model
{
    use HasUuids;

    protected $connection = 'pgsql';
    protected $table = 'app.reserve_group';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'group_uuid',
        'dining_table_id',
        'stool_id',
        'is_main_table',
    ];

    public function reserve(): BelongsTo
    {
        return $this->belongsTo(Reserve::class, "group_uuid", "group_uuid");
    }

    public function diningTable(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Mobile\DiningTable::class, "dining_table_id", "id");
    }

    function stool(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Mobile\Stool::class, "stool_id", "id");
    }





}
