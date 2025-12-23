<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;

    protected $table = 'core.countries';
    protected $connection = "core";

    protected $fillable = ['cod_country','name_en', 'name_es', 'iso3',   'iso2',   'latitude',   'longitude',   'name_native', 'enable'];
    protected $casts = [
        'id'          => 'integer',
        'cod_country' => 'integer',
        'name_en'     => 'string',
        'name_es'     => 'string',
        'iso3'        => 'string',
        'iso2'        => 'string',
        'latitude'    => 'integer',
        'longitude'   => 'integer',
        'name_native' => 'string',
        'enable'      => 'boolean',
    ];


    public function states(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(State::class, 'cod_country', 'cod_country');
    }

    public function cities(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(City::class, 'cod_country', 'cod_country');
    }
}
