<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CentralDomain extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'domain',
    ];

    protected $casts = [
        'id' => 'string',
    ];
}
