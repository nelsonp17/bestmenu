<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class SocialMedia extends Model
{
    use HasUuids;
    protected $table = "core.social_media";
    protected $fillable = [
        'name',
        'url',
        'icon',
        'is_active'
    ];
    protected $hidden = [
        'created_at',
        'updated_at'
    ];
}
