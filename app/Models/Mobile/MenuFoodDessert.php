<?php

namespace App\Models\Mobile;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuFoodDessert extends Model
{
    use HasUuids;
    protected $connection = 'pgsql';
    protected $table = 'app.menu_food_desserts';

    protected $fillable = [
        'id', // <-- ¡Esta es la línea clave!
        'restaurant_id',
        'menu_id',
        'menu_food_id',
        'name',
        'price',
        'status',
        'food_prep',
        'prepared_by',
    ];

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }
}
