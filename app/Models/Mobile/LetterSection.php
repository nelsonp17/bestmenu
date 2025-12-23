<?php

namespace App\Models\Mobile;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LetterSection extends Model
{
    use HasUuids;
    protected $connection = 'pgsql';
    protected $table = 'app.letter_sections';

    protected $fillable = [
        'id', // <-- ¡Esta es la línea clave!
        'restaurant_id',
        'name',
        'description',
        'status',
        'order',
        'deleted_at',
        'branch_id'
    ];

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Mobile\Branch::class, 'branch_id', 'id');
    }

    /**
      * Get all of the items for the letter section.
      */
     public function items(): HasMany
     {
         return $this->hasMany(LetterSectionItem::class, 'letter_section_id', 'id');
     }
}
