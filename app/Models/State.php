<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    use HasFactory;

    protected $table = 'core.states';
    protected $connection = "core";

    protected $fillable = ['name', 'state_code', 'latitude', 'longitude',  'cod_country'];
    protected $casts = [
        'id'            => 'integer',
        'name'          => 'string',
        'state_code'    => 'string',
        'latitude'      => 'integer',
        'longitude'     => 'integer',
        'codigo_state'  => 'integer',
        'cod_country'   => 'integer'
    ];

    public function country(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo (Country::class,'cod_country','cod_country');
    }

    public function cities()
    {
        return $this->hasMany(City::class, 'codigo_state', 'codigo_state');
    }


}
