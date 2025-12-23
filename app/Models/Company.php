<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    use HasFactory, HasUuids;
    protected $connection = 'pgsql';
    protected $table = 'company';
    protected $fillable = [
        'name',
        'email',
        'phone',
        'nif',
        'zip_code',
        'address',
        'website',
        'cod_country',
        'cod_state',
        'city_id',
    ];

    protected $casts = [
        'id' => 'string',
        'city_id' => 'integer',
        'cod_country' => 'integer',
        'cod_state' => 'integer',
    ];

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'cod_country', 'cod_country');
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class, 'cod_state', 'codigo_state');
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id', 'id');
    }
}
