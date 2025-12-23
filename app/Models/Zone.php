<?php

namespace App\Models;

use App\Http\Controllers\Image\StorageController;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Zone extends Model
{
    use HasFactory;
    use SoftDeletes;
    use HasUuids;

    protected $table = "zones";
    protected $fillable = ['name','description', 'status', 'branch_id', 'restaurant_id'];
    protected $casts = [
        'name' => 'string',
        'description' => 'string',
        'status' => 'integer',
    ];

    public function getThumbAttribute(): string
    {

        $storage = new StorageController();
        return $storage->getThumbAttribute(Zone::class, $this->attributes['id'], 'images/zone/thumb.png');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function diningTables() :HasMany
    {
        return $this->hasMany(DiningTable::class, 'zone_id');
    }

}
