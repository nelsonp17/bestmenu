<?php

namespace App\Models\Mobile;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LetterSectionItem extends Model
{
    use HasUuids;
    /**
     * The connection name for the model.
     *
     * @var string|null
     */
    protected $connection = 'pgsql';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'app.letter_section_items';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id', // <-- ¡Esta es la línea clave!
        'restaurant_id',
        'branch_id',
        'item_id',
        'letter_section_id',
    ];

    /**
     * Get the restaurant that owns the letter section item.
     */
    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class, 'restaurant_id', 'id');
    }

    /**
     * Get the branch that owns the letter section item.
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }

    /**
     * Get the item associated with this entry.
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id', 'id');
    }

    /**
     * Get the letter section that this item belongs to.
     */
    public function letterSection(): BelongsTo
    {
        return $this->belongsTo(LetterSection::class, 'letter_section_id', 'id');
    }
}
