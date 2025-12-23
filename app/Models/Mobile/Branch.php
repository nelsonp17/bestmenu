<?php

namespace App\Models\Mobile;

use App\Enums\Status;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Branch extends Model
{
    use SoftDeletes, HasUuids;

    protected $connection = 'pgsql';
    protected $table = 'app.branches';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id', // <-- ¡Esta es la línea clave!
        'is_mobile',
        'name',
        'email',
        'phone',
        'latitude',
        'longitude',
        'zip_code',
        'address',
        'status',
        'city_id',
        'cod_country',
        'cod_state',
        'description',
        'option',
        'restaurant_id',
    ];

    protected $appends = ['is_products'];

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    /**
     * Obtiene las asociaciones de productos (menús/ítems) para esta sucursal.
     *
     * @return HasMany
     */
    public function productBranches(): HasMany
    {
        // Asume que la clave foránea en 'mobile_product_branches' es 'branch_id'
        // y la clave local en 'mobile_branches' también es 'branch_id'.
        // Ajusta si los nombres de las claves son diferentes.
        return $this->hasMany(ProductBranch::class);
    }

    /**
     * Obtiene solo las asociaciones de productos que son menús para esta sucursal.
     *
     * @return HasMany
     */
    public function menuProductBranches(): HasMany
    {
        // Reutiliza la relación principal y le añade la condición de que el menú debe existir.
        return $this->productBranches()->whereHas('menu', function (Builder $menuQuery) {
            // 1. El menú debe estar activo.
            $menuQuery->where('status', Status::ACTIVE)
                // 2. Y ADEMÁS, debe tener al menos un elemento en cualquiera de sus categorías.
                //    Usamos un grupo de condiciones `where` para encapsular la lógica `OR`.
                //    Esta vez, usamos `EXISTS` con `json_array_elements` para una comprobación más robusta.
                ->where(function (Builder $q) {
                    $q->orWhereRaw('is_full = true');
                });
        });
    }

    /**
     * Obtiene solo las asociaciones de productos que son menús para esta sucursal.
     *
     * @return HasMany
     */
    public function itemProductBranches(): HasMany
    {
        // Reutiliza la relación principal y le añade la condición de que el menú debe existir.
        return $this->productBranches()->whereHas('item', function (Builder $itemQuery) {
            // 1. El menú debe estar activo.
            $itemQuery->where('status', Status::ACTIVE);
        });
    }

    /**
     * Filtra las sucursales para incluir solo aquellas que tienen un menú
     * cuyo nombre coincide con el término de búsqueda.
     *
     * @param Builder $query
     * @param  string $menuName
     * @return Builder
     */
    public function scopeByMenuName(Builder $query, string $menuName): Builder
    {
        // Usamos whereHas para filtrar las sucursales que tienen al menos
        // una relación 'productBranches' que a su vez tiene un 'menu'
        // con el nombre que buscamos.
        return $query->whereHas('productBranches.menu', function (Builder $menuQuery) use ($menuName) {
            $menuQuery->where('status', Status::ACTIVE)->where('name', 'like', '%' . $menuName . '%');
        });
    }


    /**
     * Filtra la consulta para incluir solo sucursales de restaurantes
     * con los tipos de restaurante especificados.
     *
     * @param Builder $query
     * @param  array  $typeRestaurantIds
     * @return Builder
     */
    public function scopeByTypeRestaurantIds(Builder $query, array $ids): Builder
    {
        if (empty($ids)) {
            return $query;
        }
//
//        return $query->whereHas('restaurant.typeRestaurants', function (Builder $q) use ($ids) {
//            $q->whereIn('type_restaurant_id', $ids);
//        });

        // Filtra las sucursales (Branch)...
        // verificando que su relación 'restaurant' exista y cumpla una condición.
        return $query->whereHas('restaurant', function (Builder $restaurantQuery) use ($ids) {
            // La condición es que el restaurante, a su vez,
            // tenga una relación 'typeRestaurants' que cumpla otra condición.
            $restaurantQuery->whereHas('typeRestaurants', function (Builder $typeQuery) use ($ids) {
                // La condición final es que el 'id' del tipo de restaurante
                // esté en el array de IDs que pasamos.
                // Asumiendo que la PK de la tabla type_restaurants es 'id'.
                $typeQuery->whereIn('type_restaurant_id', $ids);
            });
        });
    }

    /**
      * Scope para filtrar menús por el nombre del restaurante relacionado.
      *
      * @param Builder $query
      * @param  string  $name
      * @return Builder
      */
    public function scopeRestaurantName(Builder $query, string $name): Builder
    {
         // Usa el whereHas de Eloquent para filtrar por la relación
         return $query->whereHas('restaurant', function (Builder $q) use ($name) {
             // Añade comodines para permitir búsquedas parciales (contiene)
             $q->where('name', 'ilike', '%' . $name . '%');
         });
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
            return $query->whereHas('menuProductBranches');
        }

        // Filtra para incluir solo sucursales que NO tienen menús válidos.
        return $query->whereDoesntHave('menuProductBranches');
    }

//    /**
//     * Scope a query to only include branches that have a main dish with a given name.
//     *
//     * @param  \Illuminate\Database\Eloquent\Builder  $query
//     * @param  string  $dishName
//     * @return void
//     */
//    public function scopeByMainDishName(\Illuminate\Database\Eloquent\Builder $query, string $dishName): void
//    {
//        $query->whereHas('productBranches.menu', function (\Illuminate\Database\Eloquent\Builder $menuQuery) use ($dishName) {
//            // Esta consulta busca dentro del array de objetos JSON en la columna 'mains'.
//            // Utiliza JSON_SEARCH de MySQL para encontrar una coincidencia en el valor de la clave 'name'.
//            // Es case-insensitive gracias a la función LOWER().
//            $menuQuery->whereRaw(
//                "JSON_SEARCH(LOWER(mains), 'one', LOWER(?), NULL, '$[*].name') IS NOT NULL",
//                [$dishName]
//            );
//        });
//    }


    /**
     * Adds a condition to the query to filter by the name of a dish within a menu.
     * This is a private helper method to keep the code DRY.
     *
     * @param Builder $query
     * @param string $dishCategoryRelation The name of the relationship on the Menu model (e.g., 'drinks', 'mains').
     * @param string $name The name of the dish to search for.
     */
    private function addDishNameFilter(Builder $query, string $dishCategoryRelation, string $name): void
    {
        $query->whereHas('productBranches.menu', function (Builder $menuQuery) use ($dishCategoryRelation, $name) {
            // First, filter for active menus.
            $menuQuery->where('status', Status::ACTIVE)
                // Then, check if that active menu has a related dish in the specified category
                // whose name matches the search term.
                // This assumes a nested relationship like: Menu -> drinks() -> MenuFoodDrink -> item() -> Item
                ->whereHas($dishCategoryRelation, function (Builder $itemQuery) use ($name) {
                    // Use ILIKE for a case-insensitive search in PostgreSQL.
                    $itemQuery->where('name', 'ILIKE', '%' . $name . '%');
                });
        });
    }

    /**
     * Scope a query to only include branches that have a main dish with a given name.
     *
     * @param Builder $query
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
     * @param Builder $query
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
     * @param Builder $query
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
     * @param Builder $query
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
     * @param Builder $query
     * @param  string  $name
     * @return void
     */
    public function scopeByDessertName(Builder $query, string $name): void
    {
        $this->addDishNameFilter($query, 'desserts', $name);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'cod_country', 'cod_country');
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class, 'cod_state', 'codigo_state');
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id', 'id');
    }

    public function offers(): HasMany
    {
        return $this->hasMany(\App\Models\Mobile\Offer::class, 'branch_id', 'id');
    }

    public function zones(): HasMany
    {
        return $this->hasMany(\App\Models\Mobile\Zone::class, 'branch_id', 'id');
    }

    public function zoneStools(): HasMany
    {
        return $this->hasMany(\App\Models\Mobile\ZoneStool::class, 'branch_id', 'id');
    }


    public function config(): HasOne
    {
        return $this->hasOne(\App\Models\Mobile\Config::class, 'branch_id', 'id');
    }

    public function diningTables(): HasMany
    {
        return $this->hasMany(\App\Models\Mobile\DiningTable::class, 'branch_id', 'id');
    }

    public function stools(): HasMany
    {
        return $this->hasMany(\App\Models\Mobile\Stool::class, 'branch_id', 'id');
    }
//    public function productBranches(): HasMany
//     {
//         return $this->hasMany(ProductBranch::class, 'branch_id', 'id')
//             ->whereColumn('app.products_branch.restaurant_id', 'app.branches.restaurant_id');
//     }

    public function getIsProductsAttribute() :bool
    {
        // Usar exists() es más eficiente que count() > 0 porque detiene la búsqueda al encontrar el primer resultado.
        return $this->menuProductBranches()->exists();
    }
}
