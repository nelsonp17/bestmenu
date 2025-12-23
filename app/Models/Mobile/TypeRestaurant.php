<?php

namespace App\Models\Mobile;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TypeRestaurant extends Model
{
    use HasUuids;
    protected $connection = 'pgsql';
    protected $table = 'app.type_restaurants';

    protected $fillable = [
        'id', // <-- ¡Esta es la línea clave!
        'restaurant_id',
        'type_restaurant_id',
    ];

    protected $appends = ['name'];

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Mobile\Restaurant::class, 'restaurant_id', 'id');
    }

    public function typeRestaurant(): BelongsTo
    {
        return $this->belongsTo(\App\Models\TypeRestaurant::class, 'type_restaurant_id', 'id');
    }

    /**
     * Obtiene el nombre del tipo de restaurante.
     *
     * @return string|null
     */
    public function getNameAttribute(): ?string
    {
        // El operador "nullsafe" (?->) obtiene el nombre si la relación `typeRestaurant` existe,
        // si no, devuelve null sin causar un error.
        // Esto cargará la relación si aún no se ha cargado (lazy loading).
        return $this->typeRestaurant?->name;
    }
}
