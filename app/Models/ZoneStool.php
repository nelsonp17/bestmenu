<?php

namespace App\Models;

use App\Http\Controllers\Image\StorageController;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ZoneStool extends Model
{
    use HasFactory;
    use SoftDeletes;
    use HasUuids;

    protected $table = "zones_stools";
    protected $fillable = ['name','description', 'status', 'branch_id'];
    public function getThumbAttribute(): string
    {

        $storage = new StorageController();
        return $storage->getThumbAttribute(ZoneStool::class, $this->attributes['id'], 'images/zone/thumb.png');
    }

    public function stool(): HasMany
    {
        return $this->hasMany(Stool::class, 'zone_stool_id');
    }
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }


}
