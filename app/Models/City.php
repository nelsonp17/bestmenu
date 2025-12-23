<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    protected $table = 'core.cities';
    protected $connection = "core";

    protected $fillable = ['name', 'state_code','latitude',  'longitude',  'codigo_state', 'cod_country'];
    protected $casts = [
        'id'          => 'integer',
        'name'        => 'string',
        'latitude'    => 'integer',
        'longitude'   => 'integer',
        'codigo_state'=> 'integer',
        'cod_country' => 'integer'
    ];

    public function country(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo (Country::class,'cod_country','cod_country');
    }

    public function state(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(State::class,'codigo_state','codigo_state');
    }



}
