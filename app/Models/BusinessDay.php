<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// CLASE NO USADA
class BusinessDay extends Model
{
    use HasFactory;


    protected $table = "business_days";
    protected $fillable = [
        'code',
        'name',
        'labor',
        'status'
    ];

    protected $casts = [
        'id'     => 'integer',
        'code'   => 'integer',
        'name'   => 'string',
        'labor'  => 'boolean',
        'status' => 'integer'
    ];
}
