<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    use HasUuids;
    protected $table = "core.currencies";
    protected $connection = "core";
    protected $fillable = ['name', 'symbol', 'code', 'is_cryptocurrency', 'exchange_rate'];

    protected $casts = [
        'id'                => 'string',
        'name'              => 'string',
        'symbol'            => 'string',
        'code'              => 'string',
        'is_cryptocurrency' => 'boolean',
        'exchange_rate'     => 'float',
    ];
}
