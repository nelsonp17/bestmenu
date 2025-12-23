<?php

namespace App\Models\Mobile;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Offer extends Model
{
    use HasUuids;
    protected $connection = 'pgsql';
    protected $table = 'app.offers';

    protected $fillable = [
        'id', // <-- ¡Esta es la línea clave!
        'restaurant_id',
        'offer_id',
        'offer',
        'item_id',
        'menu_id',
        'branch_id',
        'branch_parent_id',
    ];

    protected $casts = [
        'offer' => 'array',
    ];

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id', 'id');
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'menu_id', 'id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Mobile\Branch::class, 'branch_parent_id', 'id');
    }
}
