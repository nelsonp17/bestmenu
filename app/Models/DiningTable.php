<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DiningTable extends Model
{
    use SoftDeletes;
    use HasFactory;
    use HasUuids;
    protected $table = "dining_tables";
    protected $fillable = [
        'table_number', 'status', 'qr_code', 'zone_id', 'minimum_capacity', 'maximum_capacity',
        'join', 'description'
    ];

    public $appends = ["statuses"];

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class, 'zone_id');
    }


    public function getStatusesAttribute()
    {

        $controller = new \App\Http\Controllers\Admin\DiningTableController();
        return $controller->mobileIndex($this->attributes['id'])->table_state ?? null;
    }
}
