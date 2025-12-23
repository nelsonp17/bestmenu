<?php

namespace App\Models\Mobile;

use App\Models\City;
use App\Models\Country;
use App\Models\State;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Restaurant extends Model
{
    use HasUuids;
    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = ['type_restaurant_names'];
    protected $connection = 'pgsql';
    protected $table = 'app.restaurants';

    protected $fillable = [
        'id', // <-- ¡Esta es la línea clave!
        'tenant_id',
        'restaurant_id',
        'email',
        'nif',
        'website',
        'phone',
        'address',
        'cod_state',
        'cod_country',
        'city_id',
        'deleted_at',
        'is_active',
        'name',
        'zip_code',
        'logo',
    ];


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
    public function branches(): HasMany
    {
        return $this->hasMany(\App\Models\Mobile\Branch::class);
    }
    public function menus(): HasMany
    {
        return $this->hasMany(\App\Models\Mobile\Menu::class);
    }
    public function items(): HasMany
    {
        return $this->hasMany(\App\Models\Mobile\Item::class);
    }
    public function offers(): HasMany
    {
        return $this->hasMany(\App\Models\Mobile\Offer::class);
    }
    public function typeRestaurants(): HasMany
    {
        return $this->hasMany(\App\Models\Mobile\TypeRestaurant::class);
    }
    public function zones(): HasMany
    {
        return $this->hasMany(\App\Models\Mobile\Zone::class);
    }
    public function zoneStools(): HasMany
    {
        return $this->hasMany(\App\Models\Mobile\ZoneStool::class);
    }
    public function configs(): HasMany
    {
        return $this->hasMany(\App\Models\Mobile\Config::class);
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Tenant::class);
    }

    /**
     * Obtiene un array con los nombres de los tipos de restaurante asociados.
     *
     * @return array
     */
    public function getTypeRestaurantNamesAttribute(): array
    {
        // Carga la relación 'typeRestaurants' y extrae solo el atributo 'name' de cada uno.
        // El atributo 'name' en Mobile\TypeRestaurant es un accesor que a su vez obtiene el nombre real.
        return $this->typeRestaurants->pluck('name')->all();
    }
}
