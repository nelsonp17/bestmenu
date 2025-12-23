<?php

namespace App\Models;

use App\Enums\Status;
use App\Http\Controllers\Image\StorageController;
//use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
//use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
//use Spatie\MediaLibrary\MediaCollections\Models\Media;
use \Illuminate\Database\Eloquent\Relations\HasMany;
use \Illuminate\Database\Eloquent\Relations\BelongsTo;
use \Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

//class MenuFood extends Model implements HasMedia
class MenuFood extends Model
{
    //    use HasFactory, InteractsWithMedia, SoftDeletes;
    use HasFactory, SoftDeletes, HasUuids;

    protected $table = "menu_foods";
    protected $fillable = [
        'name',
        'slug',
        'tax_id',
        'price',
        'is_featured',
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
        return $storage->getThumbAttribute(MenuFood::class, $this->attributes['id']);
    }

//    public function getCoverAttribute(): string
//    {
//        return $this->getThumbAttribute();
////        $storage = new StorageController();
////        return $storage->getThumbAttribute(MenuFood::class, $this->attributes['id']);
////        return asset('images/menu-food/cover.png'); //cambiar imagenes, esta usando las de items
//    }
    //
    //    public function getPreviewAttribute(): string
    //    {
    //        if (!empty($this->getFirstMediaUrl('menu_food'))) {
    //            $menuFood = $this->getMedia('menu_food')->last();
    //            return $menuFood->getUrl('preview');
    //        }
    //        return asset('images/menu-food/cover.png'); //cambiar imagenes, esta usando las de items
    //    }
    //
    //    public function registerMediaConversions(Media $media = null): void
    //    {
    //        $this->addMediaConversion('thumb')->crop('crop-Central', 112, 120)->keepOriginalImageFormat()->sharpen(10);
    //        $this->addMediaConversion('cover')->crop('crop-Central', 260, 180)->keepOriginalImageFormat()->sharpen(10);
    //        $this->addMediaConversion('preview')->width(400)->keepOriginalImageFormat()->sharpen(10);
    //    }

    public function mains(): HasMany
    {
        return $this->hasMany(MenuFoodMain::class);
    }

    public function salads(): HasMany
    {
        return $this->hasMany(MenuFoodSalad::class);
    }
    public function starters(): HasMany
    {
        return $this->hasMany(MenuFoodStarter::class);
    }

    public function drinks(): HasMany
    {
        return $this->hasMany(MenuFoodDrink::class);
    }

    public function desserts(): HasMany
    {
        return $this->hasMany(MenuFoodDessert::class);
    }

    public function mainsIsActive(): HasMany
    {
        return $this->hasMany(MenuFoodMain::class)->where(['status' => Status::ACTIVE]);
    }

    public function saladsIsActive(): HasMany
    {
        return $this->hasMany(MenuFoodSalad::class)->where(['status' => Status::ACTIVE]);
    }
    public function startersIsActive(): HasMany
    {
        return $this->hasMany(MenuFoodStarter::class)->where(['status' => Status::ACTIVE]);
    }

    public function drinksIsActive(): HasMany
    {
        return $this->hasMany(MenuFoodDrink::class)->where(['status' => Status::ACTIVE]);
    }

    public function dessertsIsActive(): HasMany
    {
        return $this->hasMany(MenuFoodDessert::class)->where(['status' => Status::ACTIVE]);
    }

    public function tax(): BelongsTo
    {
        return $this->belongsTo(Tax::class);
    }
    public function productBranches(): HasMany
    {
        return $this->hasMany(ProductBranch::class, 'menu', 'id');
    }



//    public function offer(): BelongsToMany
//    {
//        return $this->belongsToMany(Offer::class, 'offer_menu_foods');
//    }

    public function offer(): HasOne
    {
        return $this->hasOne(Offer::class, 'menu_food_id', 'id');
    }

    /**
     * Obtiene la configuración de inclusión asociada con el entrante.
     * La relación es hasOne, ya que un entrante solo tiene una configuración.
     */
    public function includeStarter(): HasOne
    {
        return $this->hasOne(MenuFoodStarterInclude::class);
    }

    /**
     * Obtiene la configuración de inclusión asociada con el entrante.
     * La relación es hasOne, ya que un entrante solo tiene una configuración.
     */
    public function includeDrink(): HasOne
    {
        return $this->hasOne(MenuFoodDrinkInclude::class);
    }
}
