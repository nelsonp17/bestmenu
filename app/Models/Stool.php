<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Stool extends Model
{
    use SoftDeletes, HasUuids;
    use HasFactory;
    protected $table = "stools";
    protected $fillable = [
        'table_number', 'status', 'zone_stool_id', 'minimum_capacity', 'maximum_capacity',
        'join', 'description'
    ];
    public $appends = ["statuses"];

    public function zone(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(ZoneStool::class, 'zone_stool_id');
    }

    public function diningTable(): BelongsTo
    {
        return $this->belongsTo(DiningTable::class);
    }

    public function getStatusesAttribute()
    {

        $controller = new \App\Http\Controllers\Admin\StoolsController();
        return $controller->mobileIndex($this->attributes['id']) ?? null;
    }
}
