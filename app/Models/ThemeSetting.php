<?php

namespace App\Models;

use App\Http\Controllers\Image\StorageController;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
class ThemeSetting extends Model
{
    use HasUuids;
    protected $table = "settings";

    public function getLogoAttribute(): string
    {
        $storage = new StorageController();
        return $storage->getThumbAttribute(ThemeSetting::class, $this->attributes['id'], 'images/theme/theme-logo.png');
    }

    public function getFaviconLogoAttribute(): string
    {
        $storage = new StorageController();
        return $storage->getThumbAttribute(ThemeSetting::class, $this->attributes['id'], 'images/theme/theme-favicon-logo.png');
    }

    public function getFooterLogoAttribute(): string
    {
        $storage = new StorageController();
        return $storage->getThumbAttribute(ThemeSetting::class, $this->attributes['id'], 'images/theme/theme-footer-logo.png');
    }

//    public function getLogoAttribute() : string
//    {
//        if (!empty($this->getFirstMediaUrl('theme-logo'))) {
//            return asset($this->getFirstMediaUrl('theme-logo'));
//        }
//        return asset('images/theme/theme-logo.png');
//    }
//
//    public function getFaviconLogoAttribute() : string
//    {
//        if (!empty($this->getFirstMediaUrl('theme-favicon-logo'))) {
//            return asset($this->getFirstMediaUrl('theme-favicon-logo'));
//        }
//        return asset('images/theme/theme-favicon-logo.png');
//    }
//
//    public function getFooterLogoAttribute() : string
//    {
//        if (!empty($this->getFirstMediaUrl('theme-footer-logo'))) {
//            return asset($this->getFirstMediaUrl('theme-footer-logo'));
//        }
//        return asset('images/theme/theme-footer-logo.png');
//    }
}
