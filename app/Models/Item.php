<?php

namespace App\Models;

use App\Http\Controllers\Image\StorageController;
use App\Enums\Status;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Item extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $table = "items";
    protected $fillable = [
        'id',
        'name',
        'item_category_id',
        'slug',
        'tax_id',
        'item_type',
        'price',
        'description',
        'caution',
        'status',
        'order',
        'food_prep',
        'prepared_by',
        'is_main_image'
    ];
    protected $dates = ['deleted_at'];

    protected $appends = ['branches', 'thumb'];

    public function getBranchesAttribute(): array
    {
        return $this->productBranches()->pluck("branch_id")->toArray();
    }

    public function getThumbAttribute(): string
    {
        $storage = new StorageController();
        return $storage->getThumbAttribute(Item::class, $this->attributes['id']);
    }

    public function variations(): HasMany
    {
        return $this->hasMany(ItemVariation::class)->with('itemAttribute')->where(['status' => Status::ACTIVE]);
    }

    public function extras(): HasMany
    {
        return $this->hasMany(ItemExtra::class)->where(['status' => Status::ACTIVE]);
    }

    public function addons(): HasMany
    {
        return $this->hasMany(ItemAddon::class);
    }

    public function tax(): BelongsTo
    {
        return $this->belongsTo(Tax::class);
    }

    public function offer(): HasMany
    {
        return $this->hasMany(Offer::class, 'item_id', 'id');
    }

    public function letter(): BelongsTo
    {
        return$this->belongsTo(LetterSectionItem::class, 'id', 'item_id');
    }

    public function productBranches(): HasMany
    {
        return $this->hasMany(ProductBranch::class, 'item', 'id');
    }
}
