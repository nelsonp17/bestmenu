<?php

namespace App\Models\Mobile;

use App\Enums\Status;
use App\Models\Tax;
use App\Models\Mobile\Offer as MobileOffer;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class Menu extends Model
{
    use HasUuids;
    protected $connection = 'pgsql';
    protected $table = 'app.menus';

    protected $fillable = [
        'id', // <-- ¡Esta es la línea clave!
        'restaurant_id',
        'menu_id',
        'tax_id',
        'name',
        'slug',
        'caution',
        'description',
        'price',
        'status',
        'order',
        'food_prep',
        'prepared_by',
        'is_main_image',
        'is_featured',
        'deleted_at',
        'is_full',
        'image',
    ];


     /**
      * Scope para filtrar menús por el nombre del restaurante relacionado.
      *
      * @param  \Illuminate\Database\Eloquent\Builder  $query
      * @param  string  $name
      * @return \Illuminate\Database\Eloquent\Builder
      */
     public function scopeRestaurantName(Builder $query, string $name): Builder
     {
         // Usa el whereHas de Eloquent para filtrar por la relación
         return $query->whereHas('restaurant', function (Builder $q) use ($name) {
             // Añade comodines para permitir búsquedas parciales (contiene)
             $q->where('name', 'like', '%' . $name . '%');
         });
     }

     public function menuFoodDrinkInclude(): HasOne
     {
        return $this->hasOne(MenuFoodDrinkInclude::class, 'menu_id', 'id');
     }

     public function menuFoodStarterInclude(): HasOne
     {
        return $this->hasOne(MenuFoodStarterInclude::class, 'menu_id', 'id');
     }

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function tax(): BelongsTo
    {
        return $this->belongsTo(Tax::class, 'tax_id', 'id');
    }
    public function productBranches(): HasMany
    {
        return $this->hasMany(ProductBranch::class, 'menu_id', 'id');
    }

    public function desserts(): HasMany
    {
        return $this->hasMany(MenuFoodDessert::class, 'menu_id', 'id')->where("status", 5);
    }

    public function drinks(): HasMany
    {
        return $this->hasMany(MenuFoodDrink::class, 'menu_id', 'id')->where("status", 5);
    }

    public function mains(): HasMany
    {
        return $this->hasMany(MenuFoodMain::class, 'menu_id', 'id')->where("status", 5);
    }

    public function starters(): HasMany
    {
        return $this->hasMany(MenuFoodStarter::class, 'menu_id', 'id')->where("status", 5);
    }

    public function salads(): HasMany
    {
        return $this->hasMany(MenuFoodSalad::class, 'menu_id', 'id')->where("status", 5);
    }

    /**
      * Scope para filtrar menús por el city_id de una de las sucursales del restaurante.
      *
      * @param  \Illuminate\Database\Eloquent\Builder  $query
      * @param  int  $cityId
      * @return \Illuminate\Database\Eloquent\Builder
      */
    public function scopeBranchCityId(Builder $query, int $cityId): Builder
    {
        // Filtra los menús que están específicamente asociados (a través de productBranches)
        // a una sucursal que se encuentra en la ciudad especificada.
        return $query->whereHas('productBranches.branch', function (Builder $branchQuery) use ($cityId) {
            $branchQuery->where('city_id', $cityId);
        });
    }

    /**
      * Scope para filtrar menús que tienen o no una oferta.
      *
      * @param \Illuminate\Database\Eloquent\Builder $query
      * @param bool $hasOffer
      * @return \Illuminate\Database\Eloquent\Builder
      */
    public function scopeHasOffer(Builder $query, bool $hasOffer): Builder
    {
         if ($hasOffer) {
            // Filtra los menús que tienen una oferta activa y vigente,
            // buscando en la relación 'offer' y comprobando el estado, fecha y hora.
            return $query->whereHas('offer');
        }
        return $query;
    }

//    public function scopeHasOffer(Builder $query, bool $hasOffer): Builder
//    {
//         if ($hasOffer) {
//            // Filtra los menús que tienen una oferta activa.
//             return $query->whereHas("offer");
//            // Esto implica buscar en la relación 'offer' y comprobar el estado y las fechas.
////             return $query->whereHas('offer', function (Builder $offerQuery) {
////                 $today = Carbon::now()->toDateString();
////                 $now = Carbon::now()->format('H:i:s');
////
////                 // Asumimos que la tabla de ofertas tiene una columna JSON 'offer' con los detalles.
////                 $offerQuery->where('offer->status', Status::ACTIVE)
////                     ->where('offer->start_datetime', '<=', $today)
////                     ->where('offer->end_datetime
///
///  ', '>=', $today)
////                     ->where('offer->start_time', '<=', $now)
////                     ->where('offer->end_time', '>=', $now);
////             });
//        }
//        return $query;
//    }

    /**
     * Get the offer associated with the menu.
     * This defines a one-to-one relationship, assuming the 'offers' table has a 'menu_id' foreign key.
     */
    public function offer(): HasOne
    {
        $today = Carbon::now()->toDateString();
        // A Menu 'has one' Offer. The foreign key 'menu_id' is on the 'offers' table.
        return $this->hasOne(MobileOffer::class, 'menu_id', 'id')
            ->whereRaw("CAST(offer->>'status' AS INTEGER) = ?", [Status::ACTIVE])
            ->whereDate('offer->start_datetime', '<=', $today)
            ->whereDate('offer->end_datetime', '>=', $today)
            ;
    }




    /**
     * Adds a condition to the query to filter by the name of a dish within a menu.
     * This is a private helper method to keep the code DRY.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $dishCategoryRelation The name of the relationship on the Menu model (e.g., 'drinks', 'mains').
     * @param string $name The name of the dish to search for.
     */
    private function addDishNameFilter(Builder $query, string $dishCategoryRelation, string $name): void
    {
        // Filtra los menús que tienen un plato en la categoría especificada (relación)
        // cuyo nombre coincide con el término de búsqueda.
        $query->whereHas($dishCategoryRelation, function (Builder $dishQuery) use ($name) {
            $dishQuery->where('name', 'ILIKE', '%' . $name . '%');
        });
    }

    /**
     * Scope a query to only include branches that have a main dish with a given name.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $dishName
     * @return void
     *
     * @see \App\Models\Mobile\Menu::mains() The 'mains' relationship on the Menu model is unusual.
     * Please verify it's a dish category relationship like 'drinks' or 'desserts' for this filter to work correctly.
     */
    public function scopeByMainDishName(Builder $query, string $dishName): void
    {
        $this->addDishNameFilter($query, 'mains', $dishName);
    }

    /**
     * Scope a query to only include branches that have a drink with a given name.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $name
     * @return void
     */
    public function scopeByDrinkName(Builder $query, string $name): void
    {
        $this->addDishNameFilter($query, 'drinks', $name);
    }

    /**
     * Scope a query to only include branches that have a salad with a given name.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $name
     * @return void
     */
    public function scopeBySaladName(Builder $query, string $name): void
    {
        $this->addDishNameFilter($query, 'salads', $name);
    }

    /**
     * Scope a query to only include branches that have a starter with a given name.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $name
     * @return void
     */
    public function scopeByStarterName(Builder $query, string $name): void
    {
        $this->addDishNameFilter($query, 'starters', $name);
    }

    /**
     * Scope a query to only include branches that have a dessert with a given name.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $name
     * @return void
     */
    public function scopeByDessertName(Builder $query, string $name): void
    {
        $this->addDishNameFilter($query, 'desserts', $name);
    }
}
