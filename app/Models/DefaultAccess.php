<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DefaultAccess extends Model
{
    use HasFactory, HasUuids;

    protected $table = "default_access";
    protected $fillable = ['name', 'user_id', 'default_id'];

    protected $casts = [
        'id'         => 'string',
        'name'       => 'string',
        'user_id'    => 'string',
        'default_id' => 'string',
    ];
}
