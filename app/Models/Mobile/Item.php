<?php

namespace App\Models\Mobile;

use App\Models\Tax;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Item extends Model
{
    use HasUuids;
    protected $connection = 'pgsql';
    protected $table = 'app.items';

    protected $fillable = [
        'id', // <-- ¡Esta es la línea clave!
        'restaurant_id',
        'item_id',
        'tax_id',
        'name',
        'slug',
        'caution',
        'description',
        'price',
        'status',
        'order',
        'is_featured',
        'food_prep',
        'prepared_by',
        'is_main_image',
        'deleted_at',
        'addons',
        'extras',
        'variations',
        'tax',
        'item',
        'offer',
        'image',
    ];

    protected $casts = [
        // 'tax' => 'array',
        'item' => 'array',
        'offer' => 'array',
        'addons' => 'array',
        'extras' => 'array',
        'variations' => 'array',
    ];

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
        // Corregido: la clave foránea debe ser 'item_id' y la local también 'item_id'.
        return $this->hasMany(ProductBranch::class, 'item_id', 'id');
    }
    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class, 'item_id', 'id');
    }

    /**
     * Get all of the letter section entries for the item.
     */
    public function letterSectionItems(): HasMany
    {
        return $this->hasMany(LetterSectionItem::class, 'item_id', 'id');
    }
}
