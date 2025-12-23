<?php

namespace App\Models;

use App\Http\Controllers\Image\StorageController;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory, HasUuids;

    protected $table = "core.pages";
    protected $fillable = ['title', 'slug', 'description', 'status'];
    protected $casts = [
        'title' => 'string',
        'slug' => 'string',
        'description' => 'string',
        'status' => 'string',
    ];


    public function getImageAttribute(): string
    {
        $storage = new StorageController();
        return $storage->getThumbAttribute(Page::class, $this->attributes['id']);
    }
}
