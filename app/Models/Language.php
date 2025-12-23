<?php

namespace App\Models;

use App\Http\Controllers\Image\StorageController;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    use HasUuids;
    //especificamos a que base de datos conectar
    protected $connection = 'core';
    protected $table = "core.languages";
    protected $fillable = ['name', 'code', 'status', 'flag'];
    protected $casts = [
        'id'     => 'string',
        'name'   => 'string',
        'code'   => 'string',
        'status' => 'string',
        'flag'   => 'string',
    ];

    public function getImageAttribute()
    {

        $flag  = $this->attributes['flag'];
        if(empty($flag)){
            $storage = new StorageController();
            return $storage->getThumbAttribute(Language::class, $this->attributes['id'], 'images/language/spanish.png');
        }
        return $flag;
    }

//    public function getImageAttribute(): string
//    {
//        $storage = new StorageController();
//        $url = $storage->hasFirstFile( Language::class, $this->attributes['id']);
//        if(empty($url)){
//            return asset('images/language/spanish.png');
//        }
//        return $url;
//
//    }
}
