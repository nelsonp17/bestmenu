<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LetterSectionItem extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'item_id',
        'letter_section_id',
    ];
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id', 'id');
    }
    public function section(): BelongsTo
    {
        return $this->belongsTo(LetterSection::class, 'letter_section_id', 'id');
    }
}
