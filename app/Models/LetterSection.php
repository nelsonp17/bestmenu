<?php

namespace App\Models;

use App\Http\Controllers\Image\StorageController;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class LetterSection extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $fillable = [
        'name',
        'description',
        'status',
        'order',
        'branch_id',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(LetterSectionItem::class, 'letter_section_id', 'id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

//    public function firstImage()
//    {
//        $mediaItems = $this->getMedia('*');
//        if(isset( $mediaItems[0] )){
//            return $mediaItems[0]->getFullUrl();
//        }
//
//        return '';
//    }
    public function firstImage(): string
    {
        $storage = new StorageController();
        return $storage->getThumbAttribute(LetterSection::class, $this->attributes['id']);
    }
}
