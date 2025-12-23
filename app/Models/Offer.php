<?php

namespace App\Models;

use App\Http\Controllers\Image\StorageController;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Offer extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $table = "offers";
    protected $fillable = [
        'name',  'amount', 'status', 'start_datetime', 'end_datetime', 'discount',
        'menu_food_id',  'item_id', 'applies_to', 'branch_id'
    ];
    protected $casts = [
        'name'       => 'string',
        'amount'     => 'float',
        'status'     => 'integer',
        'start_datetime' => 'datetime',
        'end_datetime'   => 'datetime',
        'discount'   => 'float',
    ];

    public $appends = ['thumb'];

//    public function items(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
//    {
//        return $this->belongsToMany(Item::class, 'offer_items');
//    }
//    public function items(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
//    {
//        return $this->belongsToMany(Item::class, 'offer_items');
//    }

    public function menuFoods(): BelongsTo
    {
        return $this->belongsTo(MenuFood::class,'menu_food_id', 'id');
    }


    public function items(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id', 'id');
    }

    public function getThumbAttribute(): string
    {
        $storage = new StorageController();
        return $storage->getThumbAttribute(Offer::class, $this->attributes['id']);
    }



//    public function getCoverAttribute(): string
//    {
//        if (!empty($this->getFirstMediaUrl('offer'))) {
//            $offer = $this->getMedia('offer')->last();
//            return $offer->getUrl('cover');
//        }
//        return asset('images/default/offer.png');
//    }
//
//    public function registerMediaConversions(Media $media = null): void
//    {
//        $this->addMediaConversion('cover')->crop('crop-Central', 548, 140)->keepOriginalImageFormat()->sharpen(10);
//    }
}
