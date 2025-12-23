<?php

namespace App\Models;

use App\Enums\Status;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Controllers\Image\StorageController;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
//use Spatie\MediaLibrary\HasMedia;
//use Spatie\MediaLibrary\InteractsWithMedia;
//use Spatie\MediaLibrary\MediaCollections\Models\Media;

//class TypeRestaurant extends Model implements HasMedia
class TypeRestaurant extends Model
{
//    use InteractsWithMedia;
    use SoftDeletes, HasUuids;

    protected $dates = ['deleted_at'];
    protected $table = "core.type_restaurant";
    protected $connection = "core";
    protected $fillable = ['name', 'slug', 'description', 'status'];
    protected $casts = [
        'name'        => 'string',
        'slug'        => 'string',
        'description' => 'string',
        'status'      => 'boolean',
    ];

//    public function getThumbAttribute(): string
//    {
//        if (!empty($this->getFirstMediaUrl('type-restaurant'))) {
//            $category = $this->getMedia('type-restaurant')->last();
//            return $category->getUrl('thumb');
//        }
//        return asset('images/category/thumb.png');
//    }
    public function getThumbAttribute(): string
    {
        $storage = new StorageController();
        return $storage->getThumbAttribute(TypeRestaurant::class, $this->attributes['id']);

    }

    public function typeRestaurants() : HasMany {
        return $this->hasMany(\App\Models\Mobile\TypeRestaurant::class);
    }

    /**
     * Scope para filtrar sucursales basado en si tienen o no productos (menús válidos).
     *
     * @param Builder $query
     * @param  bool  $hasProducts
     * @return Builder
     */
    public function scopeIsProducts(Builder $query, bool $hasProducts): Builder
    {
        if ($hasProducts) {
            // Filtra para incluir solo sucursales que SÍ tienen menús válidos.
            return $query->whereHas('typeRestaurants');
        }

        // Filtra para incluir solo sucursales que NO tienen menús válidos.
        return $query;
    }

//    public function getCoverAttribute(): string
//    {
//        if (!empty($this->getFirstMediaUrl('type-restaurant'))) {
//            $category = $this->getMedia('type-restaurant')->last();
//            return $category->getUrl('cover');
//        }
//        return asset('images/category/cover.png');
//    }

//    public function registerMediaConversions(Media $media = null): void
//    {
//        $this->addMediaConversion('thumb')->crop('crop-Central', 75, 48)->keepOriginalImageFormat()->sharpen(10);
//        $this->addMediaConversion('cover')->width(400)->keepOriginalImageFormat()->sharpen(10);
//    }

//    public function items() : \Illuminate\Database\Eloquent\Relations\HasMany
//    {
//        return $this->hasMany(Item::class)->where(['status' => Status::ACTIVE]);
//    }

//    public function menuFoods() : \Illuminate\Database\Eloquent\Relations\HasMany
//    {
//        return $this->hasMany(MenuFood::class)->where(['status' => Status::ACTIVE]);
//    }
}
